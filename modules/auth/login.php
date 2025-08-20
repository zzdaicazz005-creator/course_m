<?php
if (!defined('_TI')) {
    die('Truy cập không hợp lệ');
}

$data = ['title' => 'Đăng nhập hệ thống'];
layout('header-auth', $data);

if (isPost()) {
    $filter = filterData();
    $errors = [];

    // Validate email
    if (empty(trim($filter['email']))) {
        $errors['email']['required'] = 'Email bắt buộc phải nhập';
    } elseif (!validateEmail(trim($filter['email']))) {
        $errors['email']['isEmail'] = 'Email không đúng định dạng';
    }

    // Validate password
    if (empty(trim($filter['password']))) {
        $errors['password']['required'] = 'Bắt buộc phải nhập mật khẩu';
    } elseif (strlen(trim($filter['password'])) < 6) {
        $errors['password']['length'] = 'Mật khẩu phải dài hơn 6 ký tự';
    }

    // Validate role
    if (empty($filter['role'])) {
        $errors['role']['required'] = 'Vui lòng chọn vai trò đăng nhập';
    }

    if (empty($errors)) {
        $email = trim($filter['email']);
        $password = trim($filter['password']);
        $role = (int)$filter['role'];

        $checkEmail = getOne("SELECT * FROM user WHERE email = '$email'");
        if (!empty($checkEmail)) {
            if (password_verify($password, $checkEmail['password'])) {
                // Kiểm tra role chọn có khớp với group_id của user
                if ((int)$checkEmail['group_id'] !== $role) {
                    setSessionFlash('msg', 'Vai trò không khớp với tài khoản.');
                    setSessionFlash('msg_type', 'danger');
                    setSessionFlash('oldData', $filter); // Giữ lại dữ liệu đã nhập
                    redirect('?module=auth&action=login');
                }

                // GÁN SESSION login đầy đủ
                $_SESSION['user_login'] = [
                    'id'       => $checkEmail['id'],
                    'email'    => $checkEmail['email'],
                    'fullname' => $checkEmail['fullname'],
                    'role'     => $role // LƯU role đã chọn
                ];

                // Ghi token login
                $token = sha1(uniqid() . time());
                setSession('token_login', $token);
                $data = [
                    'token' => $token,
                    'created_at' => date('Y-m-d H:i:s'),
                    'user_id' => $checkEmail['id']
                ];
                $insertToken = insert('token_login', $data);

                if ($insertToken) {
                    // Redirect theo role
                    switch ($role) {
                        case 1: redirect('/'); break;                     // Admin
                        case 2: redirect('?module=teacher'); break;       // Giảng viên
                        case 3: redirect('?module=student1'); break;      // Sinh viên
                        default: redirect('/');                           // Fallback
                    }
                } else {
                    setSessionFlash('msg', 'Đăng nhập không thành công.');
                    setSessionFlash('msg_type', 'danger');
                }
            } else {
                setSessionFlash('msg', 'Mật khẩu không chính xác.');
                setSessionFlash('msg_type', 'danger');
                setSessionFlash('oldData', $filter);
            }
        } else {
            setSessionFlash('msg', 'Tài khoản không tồn tại.');
            setSessionFlash('msg_type', 'danger');
            setSessionFlash('oldData', $filter);
        }
    } else {
        setSessionFlash('msg', 'Vui lòng kiểm tra lại dữ liệu nhập vào.');
        setSessionFlash('msg_type', 'danger');
        setSessionFlash('oldData', $filter);
        setSessionFlash('errors', $errors);
    }
}

$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');
$oldData = getSessionFlash('oldData');
$errorsArr = getSessionFlash('errors');
?>

<?php getMsg($msg, $msg_type); ?>

<!-- Giao diện form đăng nhập -->
<section class="vh-100">
  <div class="container-fluid h-100">
    <div class="row w-100 h-100 m-0">
      <div class="col-md-6 d-none d-md-block p-0">
        <img src="<?php echo _HOST_URL_TEMPLATES; ?>./assets/img/anhkhac.jpg"
             class="w-100 h-100" style="object-fit: cover;" alt="Sample image">
      </div>
      <div class="col-md-6 col-12 d-flex justify-content-center align-items-center bg-white">
        <form method="POST" action="" style="width: 100%; max-width: 360px;">
          <h4 class="mb-4 text-center fw-bold">Đăng nhập hệ thống</h4>

          <div class="form-outline mb-3">
            <input name="email" type="text" value="<?php echo oldData($oldData, 'email'); ?>" class="form-control" placeholder="Nhập email" />
            <div class="errors"><?php echo formError($errorsArr, 'email'); ?></div>
          </div>

          <div class="form-outline mb-3">
            <input name="password" type="password" class="form-control" placeholder="Nhập mật khẩu" />
            <div class="errors"><?php echo formError($errorsArr, 'password'); ?></div>
          </div>

          <div class="form-outline mb-3">
            <select name="role" class="form-select">
              <option value="">-- Chọn vai trò --</option>
              <option value="1" <?php echo oldData($oldData, 'role') == 1 ? 'selected' : ''; ?>>Admin</option>
              <option value="2" <?php echo oldData($oldData, 'role') == 2 ? 'selected' : ''; ?>>Giảng viên</option>
              <option value="3" <?php echo oldData($oldData, 'role') == 3 ? 'selected' : ''; ?>>Sinh viên</option>
            </select>
            <div class="errors"><?php echo formError($errorsArr, 'role'); ?></div>
          </div>

          <div class="mb-3 text-end">
            <a href="<?php echo _HOST_URL; ?>?module=auth&action=forgot" class="small text-muted">Quên mật khẩu?</a>
          </div>

          <button type="submit" class="btn btn-primary w-100 mb-3">Đăng nhập</button>

          <p class="text-center small">Chưa có tài khoản? <a href="<?php echo _HOST_URL; ?>?module=auth&action=register" class="link-danger">Đăng ký ngay</a></p>
        </form>
        
      </div>
    </div>
  </div>
</section>

<?php layout('footer'); ?>
