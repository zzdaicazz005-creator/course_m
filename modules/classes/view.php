<?php
if (!defined('_TI')) {
    die('Truy cap khong hop le');
}

// Trang xem danh sách học viên trong một lớp (khóa học) dành cho giáo viên
if (!isLogin()) {
    redirect('?module=auth&action=login');
}

$data = [
    'title' => 'Danh sách học viên của lớp'
];
layout('header', $data);
layout('sidebar_teacher');
layout('header-auth', $data);

// Lấy giáo viên hiện tại
$token = getSession('token_login');
$currentUserId = null;
$currentUser = null;
if (!empty($token)) {
    $tokenRow = getOne("SELECT * FROM token_login WHERE token = '$token'");
    if (!empty($tokenRow)) {
        $currentUserId = (int)$tokenRow['user_id'];
        $currentUser = getOne("SELECT id, fullname, group_id FROM user WHERE id = $currentUserId");
    }
}

// Chỉ cho phép giáo viên
if (empty($currentUser) || (int)$currentUser['group_id'] !== 2) {
    setSessionFlash('msg', 'Bạn không có quyền truy cập vào chức năng này.');
    setSessionFlash('msg_type', 'danger');
    redirect('');
}

// Nhận id lớp (course)
$get = filterData('get');
$courseId = isset($get['id']) ? (int)$get['id'] : 0;
if ($courseId <= 0) {
    setSessionFlash('msg', 'Thiếu thông tin lớp học.');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=classes&action=myclasses');
}

// Kiểm tra lớp có thuộc giáo viên hiện tại không
$course = getOne("SELECT c.*, cc.name AS category_name FROM course c LEFT JOIN course_category cc ON cc.id = c.category_id WHERE c.id = $courseId");
if (empty($course)) {
    setSessionFlash('msg', 'Lớp học không tồn tại.');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=classes&action=myclasses');
}
if ((int)($course['teacher_id'] ?? 0) !== $currentUserId) {
    setSessionFlash('msg', 'Bạn không có quyền xem lớp học này.');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=classes&action=myclasses');
}

// Lấy danh sách học viên đăng ký lớp từ bảng enrollments
$students = getAll(
    "SELECT u.id, u.fullname, u.email, u.phone, e.enrolled_at
     FROM enrollments e
     INNER JOIN user u ON u.id = e.student_id
     WHERE e.course_id = $courseId
     ORDER BY e.enrolled_at DESC"
);

// Đếm số học viên
$studentCount = is_array($students) ? count($students) : 0;
?>

<div class="container grid-user">
  <div class="container-fluid">
    <div class="row mb-3">
      <div class="col-md-8">
        <h2>
          <i class="bi bi-people"></i>
          Học viên của lớp: <?php echo htmlspecialchars($course['name']); ?>
        </h2>
        <div class="text-muted">
          Lĩnh vực: <strong><?php echo htmlspecialchars($course['category_name'] ?? ''); ?></strong> ·
          Số học viên: <span class="badge bg-primary"><?php echo $studentCount; ?></span>
        </div>
      </div>
      <div class="col-md-4 text-end">
<a href="?module=classes&action=myclasses" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Quay lại danh sách lớp</a>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Danh sách học viên</h3>
      </div>
      <div class="card-body">
        <?php if (!empty($students)): ?>
          <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle text-center">
              <thead class="table-dark">
                <tr>
                  <th width="6%">STT</th>
                  <th class="text-start">Họ và tên</th>
                  <th width="22%">Email</th>
                  <th width="14%">Số điện thoại</th>
                  <th width="18%">Ngày đăng ký</th>
                </tr>
              </thead>
              <tbody>
                <?php $stt = 0; foreach ($students as $s): $stt++; ?>
                  <tr>
                    <td><?php echo $stt; ?></td>
                    <td class="text-start"><strong><?php echo htmlspecialchars($s['fullname']); ?></strong></td>
                    <td><?php echo htmlspecialchars($s['email']); ?></td>
                    <td><?php echo htmlspecialchars($s['phone'] ?? ''); ?></td>
                    <td><?php echo !empty($s['enrolled_at']) ? date('d/m/Y H:i', strtotime($s['enrolled_at'])) : ''; ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="alert alert-info mb-0"><i class="bi bi-info-circle"></i> Hiện chưa có học viên nào đăng ký lớp này.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php
layout('footer');
?>