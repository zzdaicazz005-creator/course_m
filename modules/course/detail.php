<?php
if (!defined('_TI')) {
    die('Truy cap khong hop le');
}

if (!isLogin()) {
    redirect('?module=auth&action=login');
}

$data = [
    'title' => 'Chi tiết khóa học'
];
layout('header', $data);
layout('sidebar_student');
layout('header-auth', $data);

$get = filterData('get');
$courseId = isset($get['id']) ? (int)$get['id'] : 0;
if ($courseId <= 0) {
    setSessionFlash('msg', 'Thiếu thông tin khóa học.');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=course&action=mycourses');
}

$course = getOne(
    "SELECT c.*, cc.name AS category_name, u.fullname AS teacher_name
     FROM course c
     LEFT JOIN course_category cc ON cc.id = c.category_id
     LEFT JOIN user u ON u.id = c.teacher_id
     WHERE c.id = $courseId"
);

if (empty($course)) {
    setSessionFlash('msg', 'Khóa học không tồn tại.');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=course&action=mycourses');
}
?>

<div class="container grid-user">
  <div class="container-fluid">
    <div class="row mb-3">
      <div class="col-md-8">
        <h2><i class="bi bi-book"></i> <?php echo htmlspecialchars($course['name']); ?></h2>
      </div>
      <div class="col-md-4 text-end">
        <a href="?module=course&action=mycourses" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Quay lại</a>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-md-5">
        <?php if(!empty($course['thumbnall'])): ?>
          <img src="<?php echo $course['thumbnall']; ?>" class="img-fluid rounded border" alt="thumb" />
        <?php else: ?>
          <div class="border rounded p-5 text-center text-muted">Không có ảnh</div>
        <?php endif; ?>
      </div>
      <div class="col-md-7">
        <div class="card">
          <div class="card-body">
            <p><strong>Danh mục:</strong> <?php echo htmlspecialchars($course['category_name'] ?? ''); ?></p>
            <p><strong>Giảng viên:</strong> <?php echo htmlspecialchars($course['teacher_name'] ?? 'Chưa gán'); ?></p>
            <p><strong>Giá:</strong> <?php echo number_format((float)($course['price'] ?? 0)); ?> đ</p>
            <p><strong>Mô tả:</strong></p>
            <div class="border rounded p-3 bg-light" style="min-height: 120px;">
              <?php echo nl2br(htmlspecialchars($course['description'] ?? '')); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
layout('footer');
?>