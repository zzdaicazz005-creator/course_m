<?php
if (!defined('_TI')) {
    die('Truy cap khong hop le');
}

// Trang danh sách lớp giáo viên đang dạy
$data = [
    'title' => 'Danh sách lớp của tôi'
];

layout('header', $data);
layout('sidebar_teacher');
layout('header-auth', $data);

if (!isLogin()) {
    redirect('?module=auth&action=login');
}

// Lấy user hiện tại từ token_login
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

if (empty($currentUserId) || empty($currentUser)) {
    setSessionFlash('msg', 'Không lấy được thông tin người dùng.');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=auth&action=login');
}

// Chỉ cho phép giảng viên (group_id = 2)
if ((int)$currentUser['group_id'] !== 2) {
    setSessionFlash('msg', 'Bạn không có quyền truy cập vào chức năng này.');
    setSessionFlash('msg_type', 'danger');
    redirect('');
}

// Lấy các lớp (khóa học) mà giáo viên đang dạy: dựa vào course.teacher_id
$classes = getAll("
    SELECT 
        c.id,
        c.name,
        c.thumbnall,
        c.price,
        cc.name AS category_name,
        (
            SELECT COUNT(*) FROM enrollments e WHERE e.course_id = c.id
        ) AS student_count
    FROM course c
    LEFT JOIN course_category cc ON cc.id = c.category_id
    WHERE c.teacher_id = $currentUserId
    ORDER BY c.created_at DESC
");

$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');
?>

<div class="container grid-user">
  <div class="container-fluid">
    <div class="row mb-3">
      <div class="col-md-6">
        <h2><i class="bi bi-journal-bookmark"></i> Lớp học của tôi</h2>
      </div>
    </div>

    <?php if(!empty($msg)): ?>
      <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show" role="alert">
        <?php echo $msg; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle text-center">
        <thead class="table-dark">
          <tr>
            <th width="6%">STT</th>
            <th width="30%">Tên lớp (khóa học)</th>
            <th width="18%">Lĩnh vực</th>
            <th width="14%">Học phí</th>
            <th width="12%">Số học viên</th>
            <th width="12%">Ảnh</th>
            <th width="8%">Xem</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($classes)): ?>
            <?php $stt = 0; foreach($classes as $row): $stt++; ?>
              <tr>
                <td><?php echo $stt; ?></td>
<td class="text-start"><strong><?php echo htmlspecialchars($row['name']); ?></strong></td>
                <td><?php echo htmlspecialchars($row['category_name'] ?? ''); ?></td>
                <td><?php echo number_format((float)($row['price'] ?? 0)); ?> đ</td>
                <td><span class="badge bg-primary"><?php echo (int)($row['student_count'] ?? 0); ?></span></td>
                <td>
                  <?php if(!empty($row['thumbnall'])): ?>
                    <img src="<?php echo $row['thumbnall']; ?>" alt="thumb" style="max-width:90px; max-height:60px; object-fit:cover;">
                  <?php endif; ?>
                </td>
                <td>
                  <a class="btn btn-sm btn-info" href="?module=classes&action=view&id=<?php echo (int)$row['id']; ?>">
                    <i class="bi bi-eye"></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="7">
                <div class="alert alert-info mb-0"><i class="bi bi-info-circle"></i> Bạn chưa được gán lớp nào.</div>
              </td>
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