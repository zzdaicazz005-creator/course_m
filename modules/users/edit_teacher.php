<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');
}

$data = [
    'title' => 'Chỉnh sửa thông tin giảng viên'
];
layout('header', $data);
layout('sidebar');
layout('header-auth', $data);

$msg = $msg ?? null;
$msg_type = $msg_type ?? null;
$errorsArr = getSessionFlash('errors') ?? [];
$oldData = getSessionFlash('oldData') ?? [];

$getData = filterData('get');

if (!empty($getData['id'])) {
    $user_id = $getData['id'];
    $detailUser = getOne("SELECT * FROM user WHERE id = $user_id AND group_id = 2");
    if (empty($detailUser)) {
        setSessionFlash('msg', 'Giảng viên không tồn tại.');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=users&action=list_teachers');
    }
} else {
    setSessionFlash('msg', 'Có lỗi xảy ra, vui lòng thử lại.');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=users&action=list_teachers');
}

if(isPost()){
    $filter = filterData();
    $errors = [];
    
    // Validate họ tên
    if (empty(trim($filter['fullname']))) {
        $errors['fullname']['required'] = 'Họ và tên không được để trống';
    } elseif (strlen(trim($filter['fullname'])) < 5) {
        $errors['fullname']['length'] = 'Họ và tên phải có ít nhất 5 ký tự';
    }
    
    // Validate email
    if($filter['email'] != $detailUser['email']){
        if (empty(trim($filter['email']))) {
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
    }
    
    // Validate phone
    if (empty(trim($filter['phone']))) {
        $errors['phone']['required'] = 'Số điện thoại không được để trống';
    } else {
        if(!isPhone($filter['phone'])){
            $errors['phone']['format'] = 'Số điện thoại không đúng định dạng';
        }
    }
    
    // Validate password (chỉ khi có nhập mật khẩu mới)
    if(!empty($filter['password'])){
        if(strlen($filter['password']) < 8){
            $errors['password']['length'] = 'Mật khẩu phải có ít nhất 8 ký tự';
        } else {
            if(empty($filter['password_confirm'])){
                $errors['password_confirm']['required'] = 'Vui lòng xác nhận mật khẩu';
            } else {
                if($filter['password'] != $filter['password_confirm']){
                    $errors['password_confirm']['match'] = 'Mật khẩu xác nhận không khớp';
                }
            }
        }
    }

    if(empty($errors)){
        $dataUpdate = [
            'fullname' => $filter['fullname'],
            'email' => $filter['email'],
            'phone' => $filter['phone'],
            'address' => (!empty($filter['address']) ? $filter['address'] : null),
            'status' => $filter['status']
        ];
        
        // Chỉ cập nhật password nếu có nhập mật khẩu mới
        if(!empty($filter['password'])){
            $dataUpdate['password'] = password_hash($filter['password'], PASSWORD_DEFAULT);
        }

        $updateStatus = update('user', $dataUpdate, "id = $user_id");

        if($updateStatus){
            setSessionFlash('msg', 'Cập nhật thông tin giảng viên thành công!');
            setSessionFlash('msg_type', 'success');
            redirect('?module=users&action=list_teachers');
        } else {
            setSessionFlash('msg', 'Cập nhật thông tin giảng viên không thành công!');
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
    $oldData = getSessionFlash('oldData');
    $errorsArr = getSessionFlash('errors');
}

// Sử dụng dữ liệu cũ nếu có, nếu không thì dùng dữ liệu từ database
if(empty($oldData)){
    $oldData = $detailUser;
}

?>
<div class="container add-user">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header">
                    <h3><i class="bi bi-pencil-square"></i> Chỉnh sửa thông tin giảng viên</h3>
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
                            <!-- Trạng thái -->
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Trạng thái tài khoản</label>
                                <select name="status" id="status" class="form-select form-control">
                                    <option value="0" <?php echo (oldData($oldData, 'status') == 0) ? 'selected' : ''; ?>>
                                        Chưa kích hoạt
                                    </option>
                                    <option value="1" <?php echo (oldData($oldData, 'status') == 1) ? 'selected' : ''; ?>>
                                        Đã kích hoạt
                                    </option>
                                </select>
                            </div>
                        </div>

                        <hr>
                        <h5>Thay đổi mật khẩu</h5>
                        <p class="text-muted">Để trống nếu không muốn thay đổi mật khẩu</p>

                        <div class="row">
                            <!-- Mật khẩu mới -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Mật khẩu mới</label>
                                <input id="password" name="password" type="password" class="form-control"
                                       placeholder="Nhập mật khẩu mới (tối thiểu 8 ký tự)">
                                <?php echo formError($errorsArr, 'password'); ?>
                            </div>

                            <!-- Xác nhận mật khẩu -->
                            <div class="col-md-6 mb-3">
                                <label for="password_confirm" class="form-label">Xác nhận mật khẩu mới</label>
                                <input id="password_confirm" name="password_confirm" type="password" class="form-control"
                                       placeholder="Nhập lại mật khẩu mới">
                                <?php echo formError($errorsArr, 'password_confirm'); ?>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-check-circle"></i> Cập nhật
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
