<?php
if(!defined('_TI')){
    die('Truy cập không hợp lệ');
}

$data = [
    'title' => 'Đăng ký khóa học'
];
layout('header', $data);
layout('sidebar');
layout('header-auth', $data);

// Lấy thông báo từ session flash
$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');

// Kiểm tra đăng nhập
if(!isLogin()){
    redirect('?module=auth&action=login');
}

$userId = getSession('user_id');
$userRole = getSession('role');
$groupId = getSession('group_id'); // Lấy group_id từ session

// Lấy danh sách người dùng theo group_id (teacher hoặc student)
$teachers = getAll("SELECT id, fullname FROM user WHERE group_id = 2");
$students = getAll("SELECT id, fullname FROM user WHERE group_id = 3");

// Lấy danh sách khóa học chưa đăng ký cho user được chọn
$selectedUserId = $userId; // Mặc định là user đăng nhập

if(isPost()){
    if(!empty($_POST['selected_user_id'])){
        $selectedUserId = $_POST['selected_user_id'];
    }
}

$availableCourses = getAll("
    SELECT c.*, cc.name as category_name 
    FROM course c 
    INNER JOIN course_category cc ON c.category_id = cc.id 
    WHERE c.id NOT IN (
        SELECT course_id FROM course_registrations WHERE user_id = $selectedUserId
    )
    ORDER BY c.created_at DESC
");

// Xử lý đăng ký
if(isPost()){
    $courseId = $_POST['course_id'];
    $selectedUserId = $_POST['selected_user_id'];
    
    // Kiểm tra xem đã đăng ký chưa
    $check = getRows("SELECT id FROM course_registrations WHERE user_id = $selectedUserId AND course_id = $courseId");
    
    if($check == 0){
        $dataInsert = [
            'user_id' => $selectedUserId,
            'course_id' => $courseId,
            'registration_date' => date('Y-m-d H:i:s'),
            'status' => 'pending'
        ];
        
        $insertStatus = insert('course_registrations', $dataInsert);
        
        if($insertStatus){
            setSessionFlash('msg', 'Đăng ký khóa học thành công! Chờ xác nhận từ admin.');
            setSessionFlash('msg_type', 'success');
            redirect('?module=course&action=register');
        } else {
            setSessionFlash('msg', 'Đăng ký thất bại. Vui lòng thử lại!');
            setSessionFlash('msg_type', 'danger');
        }
    } else {
        setSessionFlash('msg', 'Người dùng đã đăng ký khóa học này rồi!');
        setSessionFlash('msg_type', 'warning');
    }
}

// Lấy danh sách khóa học đã đăng ký cho user được chọn
$registeredCourses = getAll("
    SELECT c.*, cc.name as category_name, cr.status, cr.registration_date
    FROM course_registrations cr
    INNER JOIN course c ON cr.course_id = c.id
    INNER JOIN course_category cc ON c.category_id = cc.id
    WHERE cr.user_id = $selectedUserId
    ORDER BY cr.registration_date DESC
");
?>

<div class="container">
    <div class="container-fluid">
        <div class="row mb-3">
            <div class="col-md-6">
                <h2><i class="bi bi-book"></i> Đăng ký khóa học</h2>
            </div>
        </div>

        <!-- Hiển thị thông báo -->
        <?php if(!empty($msg)): ?>
            <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show" role="alert">
                <?php echo $msg; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Form đăng ký khóa học -->
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">Chọn người dùng</h3>
            </div>
            <div class="card-body">
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="user_type" class="form-label">Loại người dùng</label>
                        <select class="form-select" id="user_type" name="user_type" required onchange="filterUsers()">
                            <option value="">-- Chọn loại người dùng --</option>
                            <option value="teacher">Giáo viên</option>
                            <option value="student">Học viên</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="selected_user_id" class="form-label">Người dùng</label>
                        <select class="form-select" id="selected_user_id" name="selected_user_id" required>
                            <option value="">-- Chọn người dùng --</option>
                            <optgroup label="Giáo viên" id="teacher_group">
                                <?php foreach($teachers as $teacher): ?>
                                    <option value="<?php echo $teacher['id']; ?>"><?php echo $teacher['fullname']; ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                            <optgroup label="Học viên" id="student_group" style="display:none;">
                                <?php foreach($students as $student): ?>
                                    <option value="<?php echo $student['id']; ?>"><?php echo $student['fullname']; ?></option>
                                <?php endforeach; ?>
                            </optgroup>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="course_id" class="form-label">Khóa học</label>
                        <select class="form-select" name="course_id" required>
                            <option value="">-- Chọn khóa học --</option>
                            <?php foreach($availableCourses as $course): ?>
                                <option value="<?php echo $course['id']; ?>">
                                    <?php echo $course['name']; ?> - <?php echo number_format($course['price']); ?>đ
                                    (<?php echo $course['category_name']; ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle"></i> Đăng ký
                    </button>
                </form>
            </div>
        </div>

        <!-- Danh sách khóa học đã đăng ký -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Khóa học đã đăng ký</h3>
            </div>
            <div class="card-body">
                <?php if(!empty($registeredCourses)): ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>STT</th>
                                <th>Tên khóa học</th>
                                <th>Lĩnh vực</th>
                                <th>Ngày đăng ký</th>
                                <th>Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($registeredCourses as $key => $course): ?>
                                <tr>
                                    <td><?php echo $key + 1; ?></td>
                                    <td><?php echo $course['name']; ?></td>
                                    <td><?php echo $course['category_name']; ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($course['registration_date'])); ?></td>
                                    <td>
                                        <?php 
                                        $statusText = [
                                            'pending' => 'Chờ xác nhận',
                                            'approved' => 'Đã duyệt',
                                            'rejected' => 'Từ chối'
                                        ];
                                        $statusClass = [
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'rejected' => 'danger'
                                        ];
                                        ?>
                                        <span class="badge bg-<?php echo $statusClass[$course['status']]; ?>">
                                            <?php echo $statusText[$course['status']]; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p class="text-center">Bạn chưa đăng ký khóa học nào.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function filterUsers() {
    var userType = document.getElementById('user_type').value;
    var teacherGroup = document.getElementById('teacher_group');
    var studentGroup = document.getElementById('student_group');

    if(userType === 'teacher') {
        teacherGroup.style.display = '';
        studentGroup.style.display = 'none';
    } else if(userType === 'student') {
        teacherGroup.style.display = 'none';
        studentGroup.style.display = '';
    } else {
        teacherGroup.style.display = '';
        studentGroup.style.display = '';
    }
}
</script>

<?php
layout('footer');
?>
