<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');
}

// Thiết lập dữ liệu trang
$data = [
    'title' => 'Danh sách học viên'
];
layout('header', $data);
layout('sidebar');
layout('header-auth', $data);
$msg = $msg ?? null;
$msg_type = $msg_type ?? null;

// Xử lý filter và tìm kiếm
$filter = filterData();
$chuoiWhere = '';
$keyword = '';

if(isGet()){
    if(isset($filter['keyword'])){
        $keyword = $filter['keyword'];
    }

    if(!empty($keyword)){
        if(strpos($chuoiWhere, 'WHERE') == false) {
            $chuoiWhere .= ' WHERE ';
        }else{
            $chuoiWhere .= ' AND ';
        }
        $chuoiWhere .= " (a.fullname LIKE '%$keyword%' OR a.email LIKE '%$keyword%') ";
    }
}

// Thêm điều kiện lọc sinh viên (giả sử group_id = 3 là học viên)
// Bạn có thể thay đổi giá trị này tùy theo cấu trúc database của bạn
if(strpos($chuoiWhere, 'WHERE') == false) {
    $chuoiWhere .= ' WHERE ';
}else{
    $chuoiWhere .= ' AND ';
}
$chuoiWhere .= " a.group_id = 3 "; // Giả sử group_id = 3 là học viên

// Xử lý phân trang
$maxData = getRows("SELECT id FROM user a $chuoiWhere"); // tổng dữ liệu sinh viên
$perPage = 10; // số dòng dữ liệu 1 trang
$maxPage = ceil($maxData/$perPage); // tính max page
$offset = 0;
$page = 1;

// Get Page
if(isset($filter['page'])){
    $page = $filter['page'];
}
if($page > $maxPage || $page < 1){
    $page = 1;
}

$offset = ($page - 1) * $perPage;

// Lấy dữ liệu sinh viên
$getDetailStudent = getAll("
    SELECT 
        a.id,
        a.fullname, 
        a.email, 
        a.phone,
        a.address,
        a.created_at, 
        a.status,
        b.name as group_name
    FROM user a 
    INNER JOIN `groups` b 
    ON a.group_id = b.id $chuoiWhere
    ORDER BY a.created_at DESC
    LIMIT $offset, $perPage
");

// Xử lý query string cho phân trang
if (!empty($_SERVER['QUERY_STRING'])) {
    $queryString = $_SERVER['QUERY_STRING'];
    $queryString = preg_replace('/(&|\?)?page=\d+/', '', $queryString);
    $queryString = trim($queryString, '&');
}

if(!empty($keyword)) {
    $maxData2 = getRows("SELECT id FROM user a $chuoiWhere");
    $maxPage = ceil($maxData2/$perPage); 
}

$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');

?>
<div class="container grid-user">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-6">
                <h2><i class="bi bi-people-fill"></i> Danh sách học viên</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="?module=users&action=add_student" class="btn btn-success">
                    <i class="bi bi-person-plus"></i> Thêm học viên mới
                </a>
            </div>
        </div>
        <?php getMsg($msg, $msg_type); ?>
        
        <!-- Form tìm kiếm -->
        <form class="mb-3" action="" method="get">
            <input type="hidden" name="module" value="users">
            <input type="hidden" name="action" value="list_students">
           <div class="row">
                <div class="col-8">
                    <input type="text" class="form-control" name="keyword" value="<?php echo (!empty($keyword)) ? $keyword : ''; ?>" placeholder="Tìm kiếm theo tên hoặc email học viên...">
                </div>
                <div class="col-2">
                    <button class="btn btn-primary" type="submit">
                        <i class="bi bi-search"></i> Tìm kiếm
                    </button>
                </div>
                <div class="col-2">
                    <a href="?module=users&action=list_students" class="btn btn-secondary">
                        <i class="bi bi-arrow-clockwise"></i> Làm mới
                    </a>
                </div>
          </div>
        </form>

        <!-- Bảng danh sách học viên -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">STT</th>
                        <th width="20%">Họ và tên</th>
                        <th width="20%">Email</th>
                        <th width="15%">Số điện thoại</th>
                        <th width="20%">Địa chỉ</th>
                        <th width="10%">Trạng thái</th>
                        <th width="10%">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    if(!empty($getDetailStudent)):
                        $count = $offset;
                        foreach($getDetailStudent as $item): 
                            $count++;
                    ?>
                    <tr>
                        <td><?php echo $count; ?></td>
                        <td>
                            <strong><?php echo $item['fullname']; ?></strong>
                        </td>
                        <td><?php echo $item['email']; ?></td>
                        <td><?php echo !empty($item['phone']) ? $item['phone'] : 'Chưa cập nhật'; ?></td>
                        <td><?php echo !empty($item['address']) ? $item['address'] : 'Chưa cập nhật'; ?></td>
                        <td>
                            <?php if($item['status'] == 1): ?>
                                <span class="badge bg-success">Đã kích hoạt</span>
                            <?php else: ?>
                                <span class="badge bg-warning">Chưa kích hoạt</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="?module=users&action=edit_student&id=<?php echo $item['id']; ?>" 
                                   class="btn btn-warning btn-sm" title="Chỉnh sửa">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <a href="?module=users&action=delete_student&id=<?php echo $item['id']; ?>" 
                                   class="btn btn-danger btn-sm" 
                                   onclick="return confirm('Bạn có chắc chắn muốn xóa học viên này?')"
                                   title="Xóa">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endforeach; 
                    else:
                    ?>
                    <tr>
                        <td colspan="7" class="text-center">
                            <div class="alert alert-info">
                                <i class="bi bi-info-circle"></i> Không tìm thấy học viên nào.
                            </div>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Phân trang -->
        <?php if($maxPage > 1): ?>
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php if($page > 1): ?>
                <li class="page-item">
                    <a class="page-link" href="?module=users&action=list_students&page=<?php echo $page-1; ?><?php echo !empty($queryString) ? '&'.$queryString : ''; ?>">
                        <i class="bi bi-chevron-left"></i> Trước
                    </a>
                </li>
                <?php endif; ?>

                <?php for($i = 1; $i <= $maxPage; $i++): ?>
                <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                    <a class="page-link" href="?module=users&action=list_students&page=<?php echo $i; ?><?php echo !empty($queryString) ? '&'.$queryString : ''; ?>">
                        <?php echo $i; ?>
                    </a>
                </li>
                <?php endfor; ?>

                <?php if($page < $maxPage): ?>
                <li class="page-item">
                    <a class="page-link" href="?module=users&action=list_students&page=<?php echo $page+1; ?><?php echo !empty($queryString) ? '&'.$queryString : ''; ?>">
                        Sau <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </nav>
        <?php endif; ?>

        <!-- Thông tin phân trang -->
        <div class="row mt-3">
            <div class="col-md-6">
                <p class="text-muted">
                    Hiển thị <?php echo $count ?? 0; ?> trong tổng số <?php echo $maxData; ?> học viên
                </p>
            </div>
            <div class="col-md-6 text-end">
                <p class="text-muted">
                    Trang <?php echo $page; ?> / <?php echo $maxPage; ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php
layout('footer');
?>
