<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');
}

$data = [
    'title' => 'Thêm giảng viên mới'
];

layout('header', $data);
layout('sidebar');
layout('header-auth', $data);

$msg = '';
$msg_type = '';
$errors = [];
$oldData = [];
$errorsArr = [];

if(isPost()){
    $filter = filterData();
    
    // Validate các trường dữ liệu
    if(empty($filter['fullname'])){
        $errors['fullname']['required'] = 'Họ và tên không được để trống';
    } else {
        if(strlen($filter['fullname']) < 5){
            $errors['fullname']['length'] = 'Họ và tên phải có ít nhất 5 ký tự';
        }
    }

    if(empty($filter['email'])){
        $errors['email']['required'] = 'Email không được để trống';
    } else {
        $email = $filter['email'];
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
            $errors['email']['format'] = 'Email không đúng định dạng';
        } else {
            $checkEmail = getRows("SELECT id FROM user WHERE email = '$email'");
            if($checkEmail > 0){
                $errors['email']['exists'] = 'Email đã tồn tại';
            }
        }
    }

    if(empty($filter['phone'])){
        $errors['phone']['required'] = 'Số điện thoại không được để trống';
    } else {
        if(!isPhone($filter['phone'])){
            $errors['phone']['format'] = 'Số điện thoại không đúng định dạng';
        }
    }

    if(empty($filter['password'])){
        $errors['password']['required'] = 'Mật khẩu không được để trống';
    } else {
        if(strlen($filter['password']) < 8){
            $errors['password']['length'] = 'Mật khẩu phải có ít nhất 8 ký tự';
        }
    }

    if(empty($filter['password_confirm'])){
        $errors['password_confirm']['required'] = 'Vui lòng xác nhận mật khẩu';
    } else {
        if($filter['password'] != $filter['password_confirm']){
            $errors['password_confirm']['match'] = 'Mật khẩu xác nhận không khớp';
        }
    }

    if(empty($errors)){
        $dataInsert = [
            'fullname' => $filter['fullname'],
            'email' => $filter['email'],
            'phone' => $filter['phone'],
            'group_id' => 2, // Group ID cho giảng viên
            'password' => password_hash($filter['password'], PASSWORD_DEFAULT),
            'status' => 1, // Mặc định đã kích hoạt
            'avartar' => '/templates/assets/img/avatar.jpg',
            'address' => (!empty($filter['address']) ? $filter['address'] : null),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $insertStatus = insert('user', $dataInsert);

        if($insertStatus){
            setSessionFlash('msg', 'Thêm giảng viên thành công!');
            setSessionFlash('msg_type', 'success');
            redirect('?module=users&action=list_teachers');
        } else {
            setSessionFlash('msg', 'Thêm giảng viên không thành công!');
            setSessionFlash('msg_type', 'danger');
        }
    } else {
        setSessionFlash('msg', 'Vui lòng kiểm tra lại dữ liệu nhập vào.');
        setSessionFlash('msg_type', 'danger');
        setSessionFlash('oldData', $filter);
        setSessionFlash('errors', $errors);
    }

    $msg = getSessionFlash('msg');
    $msg_type = getSessionFlash('msg_type');
    $oldData = getSessionFlash('oldData') ?? [];
    $errorsArr = getSessionFlash('errors') ?? [];
} else {
    // Khởi tạo các biến khi không có POST request
    $msg = getSessionFlash('msg') ?? '';
    $msg_type = getSessionFlash('msg_type') ?? '';
    $oldData = [];
    $errorsArr = [];
}

?>
<div class="container add-user">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h3><i class="bi bi-person-plus"></i> Thêm giảng viên mới</h3>
                </div>
                <div class="card-body">
                    <?php getMsg($msg, $msg_type); ?>
                    
                    <form action="" method="post">
                        <div class="row">
                            <!-- Họ và tên -->
                            <div class="col-md-6 mb-3">
                                <label for="fullname" class="form-label">
                                    Họ và tên <span class="text-danger">*</span>
                                </label>
                                <input id="fullname" name="fullname" type="text" class="form-control"
                                       value="<?php echo oldData($oldData, 'fullname'); ?>"
                                       placeholder="Nhập họ và tên giảng viên">
                                <?php echo formError($errorsArr, 'fullname'); ?>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input id="email" name="email" type="email" class="form-control"
                                       value="<?php echo oldData($oldData, 'email'); ?>"
                                       placeholder="Nhập email giảng viên">
                                <?php echo formError($errorsArr, 'email'); ?>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Số điện thoại -->
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    Số điện thoại <span class="text-danger">*</span>
                                </label>
                                <input id="phone" name="phone" type="tel" class="form-control"
                                       value="<?php echo oldData($oldData, 'phone'); ?>"
                                       placeholder="Nhập số điện thoại">
                                <?php echo formError($errorsArr, 'phone'); ?>
                            </div>

                            <!-- Địa chỉ -->
                            <div class="col-md-6 mb-3">
                                <label for="address" class="form-label">Địa chỉ</label>
                                <input id="address" name="address" type="text" class="form-control"
                                       value="<?php echo oldData($oldData, 'address'); ?>"
                                       placeholder="Nhập địa chỉ">
                            </div>
                        </div>

                        <div class="row">
                            <!-- Mật khẩu -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">
                                    Mật khẩu <span class="text-danger">*</span>
                                </label>
                                <input id="password" name="password" type="password" class="form-control"
                                       placeholder="Nhập mật khẩu (tối thiểu 8 ký tự)">
                                <?php echo formError($errorsArr, 'password'); ?>
                            </div>

                            <!-- Xác nhận mật khẩu -->
                            <div class="col-md-6 mb-3">
                                <label for="password_confirm" class="form-label">
                                    Xác nhận mật khẩu <span class="text-danger">*</span>
                                </label>
                                <input id="password_confirm" name="password_confirm" type="password" class="form-control"
                                       placeholder="Nhập lại mật khẩu">
                                <?php echo formError($errorsArr, 'password_confirm'); ?>
                            </div>
                        </div>

                        <!-- Thông tin bổ sung -->
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i>
                            <strong>Lưu ý:</strong> Giảng viên sẽ được tự động gán vào nhóm "Giảng viên" và trạng thái "Đã kích hoạt".
                        </div>

                        <!-- Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Thêm giảng viên
                                </button>
                                <a href="?module=users&action=list_teachers" class="btn btn-secondary ms-2">
                                    <i class="bi bi-arrow-left"></i> Quay lại
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
layout('footer');
?>
