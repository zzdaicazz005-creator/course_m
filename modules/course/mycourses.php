<?php
if (!defined('_TI')) {
    die('Truy cap khong hop le');
}

// Yêu cầu đăng nhập và là học viên
if (!isLogin()) {
    redirect('?module=auth&action=login');
}

$token = getSession('token_login');
$studentId = 0;
if (!empty($token)) {
    $rowToken = getOne("SELECT * FROM token_login WHERE token = '$token'");
    if (!empty($rowToken)) {
        $studentId = (int)$rowToken['user_id'];
        $user = getOne("SELECT id, group_id FROM user WHERE id = $studentId");
        if (empty($user) || (int)$user['group_id'] !== 3) {
            setSessionFlash('msg', 'Bạn không có quyền truy cập khu vực học viên.');
            setSessionFlash('msg_type', 'danger');
            redirect('');
        }
    }
}

$data = [
    'title' => 'Khóa học của tôi'
];
layout('header', $data);
layout('sidebar_student');
layout('header-auth', $data);

// Chỉ hiển thị các khóa học sinh viên đã đăng ký
$courses = getAll(
    "SELECT c.id, c.name, c.price, c.thumbnall, cc.name AS category_name
     FROM enrollments e
     INNER JOIN course c ON c.id = e.course_id
     LEFT JOIN course_category cc ON cc.id = c.category_id
     WHERE e.student_id = $studentId
     ORDER BY c.created_at DESC"
);

$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');
?>

<div class="container grid-user">
  <div class="container-fluid">
    <div class="row mb-3">
      <div class="col-md-6">
        <h2><i class="bi bi-journal-bookmark"></i> Khóa học của tôi</h2>
      </div>
    </div>

    <?php if(!empty($msg)): ?>
      <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table table-bordered align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th width="6%">STT</th>
            <th class="text-start">Tên khóa học</th>
            <th width="18%">Danh mục</th>
            <th width="12%">Giá</th>
            <th width="16%">Ảnh</th>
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
                  <img src="<?php echo $item['thumbnall']; ?>" style="max-width:120px; max-height:80px; object-fit:cover;" />
                <?php else: ?>
                  <span class="text-muted">Không có ảnh</span>
                <?php endif; ?>
</td>
            </tr>
          <?php endforeach; else: ?>
            <tr>
              <td colspan="5" class="text-center"><div class="alert alert-info mb-0"><i class="bi bi-info-circle"></i> Bạn chưa đăng ký khóa học nào.</div></td>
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