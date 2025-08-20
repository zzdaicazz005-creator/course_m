<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');

}


// phân trang: 
$data = [
    'title' => 'Danh sách Khóa học'
];
layout('header', $data);
layout('sidebar');
layout('header-auth', $data);

// Lấy thông báo từ session flash
$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');


$filter = filterData();
$chuoiWhere = '';
$cate = '0';
$keyword = '';

if(isGet()){
    if(isset($filter['keyword'])){
        $keyword = $filter['keyword'];
    }
    if(isset($filter['cate'])){
        $cate = $filter['cate'];
    }

    if(!empty($keyword)){
        if(strpos($chuoiWhere, 'WHERE') == false) {
            $chuoiWhere .= ' WHERE ';
        }else{
            $chuoiWhere .= ' AND ';
        }
        $chuoiWhere .= " a.name LIKE '%$keyword%' OR a.description LIKE '%$keyword%' ";
    }

    if(!empty($cate)){
        if(strpos($chuoiWhere, 'WHERE') == false) {
            $chuoiWhere.= ' WHERE ';
        }else{
            $chuoiWhere.= ' AND ';
        }

        $chuoiWhere .= " a.category_id = $cate ";

    }

}

// xử lí phân trang
$maxData = getRows("SELECT id FROM course"); // tổng dữ liệu
$perPage = 3; // số dòng dữ liệu 1 trang
$maxPage = ceil($maxData/$perPage); // tính max page
$offset = 0;
$page = 1;

//get Page
if(isset($filter['page'])){
    $page = $filter['page'];
}
if($page > $maxPage || $page < 1){
    $page = 1;
}

$offset = ($page - 1) * $perPage;



// echo $Page;




$getDetailUser = getAll("
    SELECT 
        a.id,
        a.name, 
        a.price, 
        a.created_at, 
        a.thumbnall, 
        b.name as name_cate
    FROM course a 
    INNER JOIN `course_category` b 
    ON a.category_id = b.id  $chuoiWhere
    ORDER BY a.created_at DESC
    LIMIT $offset, $perPage
    
");

//xử lí query

if (!empty($_SERVER['QUERY_STRING'])) {
    $queryString = $_SERVER['QUERY_STRING'];
    $queryString = preg_replace('/(&|\?)?page=\d+/', '', $queryString);
    $queryString = trim($queryString, '&'); // Loại bỏ & dư thừa ở đầu/cuối
}




$msg = getSessionFlash('msg');
$msg_type = getSessionFlash(('msg_type'));



?>
<div class="container grid-user">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-6">
                <h2><i class="bi bi-book"></i> Danh sách khóa học</h2>
            </div>
            <div class="col-md-6 text-end">
                <a href="?module=course&action=add" class="btn btn-success">
                    <i class="bi bi-plus-circle"></i> Thêm khóa học mới
                </a>
            </div>
        </div>
        
        <!-- Hiển thị thông báo -->
        <?php if(!empty($msg)): ?>
            <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <form class="mb-3" action="" method="get">
            <input type="hidden" name="module" value="course">
            <input type="hidden" name="action" value="list">
           <div class="row">
              <div class="col-3">
                <select class="form-select form-control" name="group" id="">
                  <option value="">Lĩnh vực khóa học</option>
                  <?php
                  $getCate = getAll("SELECT * FROM course_category");
                  foreach($getCate as $item):

                  ?>
                  
                  <option value="<?php echo $item['id'];?>" <?php echo ($cate == $item['id']) ? 'selected' : false; ?>><?php echo $item['name']; ?></option>

                  <?php endforeach; ?>
                </select>
              </div>
        <div class="col-7">
            <input type="text" class="form-control" name = "keyword" value = "<?php echo (!empty($keyword)) ? $keyword : false; ?>" placeholder="Nhập thông tin tìm kiếm...">
        </div>
        <div class="col-2">
            <button class="btn btn-primary" type="submit">Tìm kiếm</button>
        </div>
          </div>
        </form>
        <table class="table table-bordered text-center">
  <thead>
    <tr>
      <th scope="col">Stt</th>
      <th scope="col">Tên khóa học</th>
      <th scope="col">Thumbnall</th>
      <th scope="col">Giá</th>
      <th scope="col">Lĩnh vực </th>
      <th scope="col">Sửa</th>
      <th scope="col">Xóa</th>

    </tr>
  </thead>
  <tbody>
    <?php
foreach ($getDetailUser as $key => $item):
?>
    <tr>
        <th scope="row"><?php echo $key + 1; ?></th>
        <td><?php echo $item['name']; ?></td>
        <td><img width ="100px" src="<?php echo $item['thumbnall']; ?>" alt=""></td>
        <td><?php echo $item['price']; ?></td>
        <td><?php echo $item['name_cate']; ?></td>
        
        <td>
            <a href="?module=course&action=edit&id=<?php echo $item['id']; ?>" class="btn btn-warning">
                <i class="fa-solid fa-pencil"></i>
            </a>
        </td>
        <td>
            <a href="?module=course&action=delete&id=<?php echo $item['id']; ?>" onclick="return confirm('Bạn có chắc chắn muốn xoá không?')"
 class="btn btn-danger">
                <i class="fa-solid fa-trash"></i>
            </a>
        </td>
    </tr>
<?php
endforeach;
?>

    
  </tbody>
</table>
<nav aria-label="Page navigation example">
  <ul class="pagination">
    <!-- Xử lí nút "trước" -->
    <?php
    if($page > 1):


    ?>
    <li class="page-item"><a class="page-link" href="?<?php echo $queryString; ?>&page=<?php echo $page - 1; ?>">Trước</a></li>

    <?php endif ;?>

    <!-- Tính vị trí bắt đầu  -->
     <?php 
     $start = $page - 1;
     if($start < 1){
        $start = 1;
     }
    ?>

    <?php
    if($start > 1):
    ?>
    <li class = "page-item"><a class="page-link" href="?<?php echo $queryString; ?>&page=<?php echo $page - 1; ?>">...</a></li>

    <?php endif;
    $end = $page + 1;
    if($end > $maxPage){
        $end = $maxPage;
    }
    ?>


    <?php for($i = $start; $i <= $end; $i++):
    ?>
    

    <li class="page-item <?php echo ($page == $i) ? 'active' : false; ?> "><a class="page-link"
     href="?<?php echo $queryString; ?>&page=<?php echo $i;?>"><?php echo $i;?></a></li>
    
    <?php endfor; ?>
    <?php
    if($end < $maxPage):
    ?>
    <li class = "page-item"><a class="page-link" href="?<?php echo $queryString; ?>&page=<?php echo $page + 1; ?>">...</a></li>

    <?php endif; ?>
    

    <!-- Xử lí nút "sau " -->
    <?php
    if($page < $maxPage):
    ?>
    <li class="page-item"><a class="page-link" href="?<?php echo $queryString; ?>&page=<?php echo $page + 1; ?>">Sau</a></li>

    <?php endif ;?>
  </ul>
</nav>
    </div>
</div>

<?php
layout('footer');
?>