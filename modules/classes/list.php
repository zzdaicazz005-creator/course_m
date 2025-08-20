<?php
if (!defined('_TI')) {
    die('Truy cap khong hop le');
}

// Chỉ admin mới được vào trang này
if (!isLogin()) {
    redirect('?module=auth&action=login');
}
$userLogin = getSession('user_login');
$currentRole = isset($userLogin['role']) ? (int)$userLogin['role'] : null;
if ($currentRole !== 1) {
    setSessionFlash('msg', 'Bạn không có quyền truy cập trang quản trị lớp.');
    setSessionFlash('msg_type', 'danger');
    if ($currentRole === 2) redirect('?module=teacher');
    if ($currentRole === 3) redirect('?module=student1');
    redirect('/');
}

$data = [
    'title' => 'Danh sách lớp học'
];
layout('header', $data);
layout('sidebar');
layout('header-auth', $data);

// Xử lý gán giáo viên cho lớp
if (isPost()) {
    $filter = filterData('post');
    $courseId = isset($filter['course_id']) ? (int)$filter['course_id'] : 0;
    $teacherId = isset($filter['teacher_id']) ? (int)$filter['teacher_id'] : 0;

    if ($courseId > 0 && $teacherId > 0) {
        // kiểm tra teacher_id có thực sự là giáo viên
        $teacher = getOne("SELECT id FROM user WHERE id = $teacherId AND group_id = 2");
        if (!empty($teacher)) {
            $ok = update('course', ['teacher_id' => $teacherId, 'updated_at' => date('Y-m-d H:i:s')], "id = $courseId");
            if ($ok) {
                setSessionFlash('msg', 'Gán giáo viên cho lớp thành công.');
                setSessionFlash('msg_type', 'success');
            } else {
                setSessionFlash('msg', 'Không thể gán giáo viên.');
                setSessionFlash('msg_type', 'danger');
            }
        } else {
            setSessionFlash('msg', 'Giáo viên không hợp lệ.');
            setSessionFlash('msg_type', 'warning');
        }
        redirect('?module=classes&action=list');
    }
}

// Danh sách khóa học + giáo viên hiện tại
$courses = getAll(
    "SELECT c.id, c.name, c.price, c.thumbnall, cc.name AS category_name,
            u.fullname AS teacher_name, u.id AS teacher_id
     FROM course c
     LEFT JOIN course_category cc ON cc.id = c.category_id
     LEFT JOIN user u ON u.id = c.teacher_id"
);

// Danh sách giáo viên để chọn
$teachers = getAll("SELECT id, fullname FROM user WHERE group_id = 2 ORDER BY fullname ASC");

$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');
?>

<div class="container grid-user">
  <div class="container-fluid">
    <div class="row mb-3">
      <div class="col-md-6">
        <h2><i class="bi bi-journal-bookmark"></i> Danh sách lớp học</h2>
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
            <th class="text-start">Tên lớp (khóa học)</th>
            <th width="16%">Lĩnh vực</th>
            <th width="12%">Học phí</th>
            <th width="20%">Giáo viên hiện tại</th>
            <th width="28%">Gán giáo viên</th>
          </tr>
        </thead>
        <tbody>
          <?php if(!empty($courses)): ?>
            <?php $stt = 0; foreach($courses as $c): $stt++; ?>
              <tr>
                <td><?php echo $stt; ?></td>
                <td class="text-start">
                  <strong><?php echo htmlspecialchars($c['name']); ?></strong>
                </td>
                <td><?php echo htmlspecialchars($c['category_name'] ?? ''); ?></td>
                <td><?php echo number_format((float)($c['price'] ?? 0)); ?> đ</td>
                <td><?php echo !empty($c['teacher_name']) ? $c['teacher_name'] : '<em>Chưa gán</em>'; ?></td>
                <td>
                  <form method="post" action="" class="d-flex gap-2 align-items-center justify-content-center">
                    <input type="hidden" name="course_id" value="<?php echo (int)$c['id']; ?>">
                    <select class="form-select" name="teacher_id" style="max-width: 260px;">
                      <option value="">-- Chọn giáo viên --</option>
                      <?php foreach($teachers as $t): ?>
                        <option value="<?php echo (int)$t['id']; ?>" <?php echo ((int)($c['teacher_id'] ?? 0) === (int)$t['id']) ? 'selected' : ''; ?>>
                          <?php echo htmlspecialchars($t['fullname']); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary">Gán</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" class="text-center">
                <div class="alert alert-info mb-0"><i class="bi bi-info-circle"></i> Chưa có khóa học nào.</div>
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