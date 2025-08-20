<?php
if (!defined('_TI')) {
    die('Truy cap khong hop le');
}

if (!isLogin()) {
    redirect('?module=auth&action=login');
}

// Lấy student hiện tại
$token = getSession('token_login');
$studentId = 0;
if (!empty($token)) {
    $tk = getOne("SELECT * FROM token_login WHERE token = '$token'");
    if (!empty($tk)) {
        $studentId = (int)$tk['user_id'];
        $user = getOne("SELECT id, group_id FROM user WHERE id = $studentId");
        if (empty($user) || (int)$user['group_id'] !== 3) {
            setSessionFlash('msg', 'Bạn không có quyền đăng ký khóa học.');
            setSessionFlash('msg_type', 'danger');
            redirect('');
        }
    }
}

$data = [
    'title' => 'Đăng ký khóa học'
];
layout('header', $data);
layout('sidebar_student');
layout('header-auth', $data);

// Lọc khóa học chưa đăng ký
$filter = filterData('get');
$keyword = isset($filter['keyword']) ? trim($filter['keyword']) : '';
$cate = isset($filter['cate']) ? (int)$filter['cate'] : 0;

// Build điều kiện WHERE an toàn tránh lặp WHERE
$conditions = [];
$conditions[] = "c.id NOT IN (SELECT course_id FROM enrollments WHERE student_id = $studentId)";
if ($keyword !== '') {
    $kw = addslashes($keyword);
    $conditions[] = "(c.name LIKE '%$kw%' OR c.description LIKE '%$kw%')";
}
if ($cate > 0) {
    $conditions[] = "c.category_id = $cate";
}
$where = '';
if (!empty($conditions)) {
    $where = ' WHERE ' . implode(' AND ', $conditions);
}

$courses = getAll(
    "SELECT c.id, c.name, c.price, c.thumbnall, cc.name AS category_name
     FROM course c
     LEFT JOIN course_category cc ON cc.id = c.category_id
     $where
     ORDER BY c.created_at DESC"
);

// Xử lý đăng ký
if (isPost()) {
    $post = filterData('post');
    $courseId = isset($post['course_id']) ? (int)$post['course_id'] : 0;
    if ($courseId > 0) {
        $isExists = getRows("SELECT id FROM enrollments WHERE student_id = $studentId AND course_id = $courseId");
        if ($isExists == 0) {
            $ok = insert('enrollments', [
                'student_id' => $studentId,
                'course_id' => $courseId,
                'enrolled_at' => date('Y-m-d H:i:s')
            ]);
            if ($ok) {
                setSessionFlash('msg', 'Đăng ký khóa học thành công!');
                setSessionFlash('msg_type', 'success');
                redirect('?module=course&action=mycourses');
            } else {
                setSessionFlash('msg', 'Đăng ký thất bại, vui lòng thử lại.');
                setSessionFlash('msg_type', 'danger');
            }
        } else {
            setSessionFlash('msg', 'Bạn đã đăng ký khóa học này rồi.');
            setSessionFlash('msg_type', 'warning');
        }
    }
}

$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');
?>

<div class="container grid-user">
  <div class="container-fluid">
    <div class="row mb-3">
      <div class="col-md-7">
<h2><i class="bi bi-pencil-square"></i> Đăng ký khóa học</h2>
      </div>
    </div>

    <?php if(!empty($msg)): ?>
      <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Bộ lọc tìm khóa học -->
    <form class="card card-body mb-4" method="get">
      <input type="hidden" name="module" value="course" />
      <input type="hidden" name="action" value="register_student" />
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Từ khóa</label>
          <input type="text" class="form-control" name="keyword" value="<?php echo htmlspecialchars($keyword); ?>" placeholder="Tên hoặc mô tả khóa học" />
        </div>
        <div class="col-md-4">
          <label class="form-label">Danh mục</label>
          <select name="cate" class="form-select">
            <option value="0">-- Tất cả danh mục --</option>
            <?php $cates = getAll("SELECT id, name FROM course_category ORDER BY name ASC"); foreach($cates as $c): ?>
              <option value="<?php echo (int)$c['id']; ?>" <?php echo ($cate===(int)$c['id']?'selected':''); ?>><?php echo htmlspecialchars($c['name']); ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-2 align-self-end">
          <button class="btn btn-primary w-100" type="submit"><i class="bi bi-search"></i></button>
        </div>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th width="6%">STT</th>
            <th class="text-start">Tên khóa học</th>
            <th width="16%">Danh mục</th>
            <th width="12%">Giá</th>
            <th width="16%">Ảnh</th>
            <th width="12%">Đăng ký</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($courses)): $i=0; foreach($courses as $item): $i++; ?>
            <tr>
              <td><?php echo $i; ?></td>
              <td class="text-start"><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
              <td><?php echo htmlspecialchars($item['category_name'] ?? ''); ?></td>
              <td><?php echo number_format((float)($item['price'] ?? 0)); ?> đ</td>
              <td>
                <?php if(!empty($item['thumbnall'])): ?>
                  <img src="<?php echo $item['thumbnall']; ?>" style="max-width:110px; max-height:70px; object-fit:cover;" />
                <?php endif; ?>
              </td>
              <td>
                <form method="post">
                  <input type="hidden" name="course_id" value="<?php echo (int)$item['id']; ?>" />
<button type="submit" class="btn btn-success btn-sm"><i class="bi bi-check-circle"></i> Đăng ký</button>
                </form>
              </td>
            </tr>
          <?php endforeach; else: ?>
            <tr>
              <td colspan="6" class="text-center"><div class="alert alert-info mb-0"><i class="bi bi-info-circle"></i> Không tìm thấy khóa học phù hợp, hoặc bạn đã đăng ký tất cả khóa học.</div></td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<?php
layout('footer');
?>