<?php
if (!defined('_TI')) {
    die('Truy cập không hợp lệ');
}

$data = [
    'title' => 'Đăng ký tài khoản'
];

layout('header-auth', $data);

$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');
$errorsArr = getSessionFlash('errors');
$oldData = getSessionFlash('oldData');

if (isPost()) {
    $filter = filterData();
    $errors = [];

    // Validate họ tên
    if (empty(trim($filter['fullname']))) {
        $errors['fullname']['required'] = 'Bắt buộc phải nhập họ tên';
    } elseif (strlen(trim($filter['fullname'])) < 5) {
        $errors['fullname']['length'] = 'Họ tên phải lớn hơn 5 ký tự';
    }

    // Validate email
    if (empty(trim($filter['email']))) {
        $errors['email']['required'] = 'Email bắt buộc phải nhập';
    } elseif (!validateEmail(trim($filter['email']))) {
        $errors['email']['isEmail'] = 'Email không đúng định dạng';
    } else {
        $email = $filter['email'];
        $checkEmail = getRows("SELECT * FROM user WHERE email = '$email'");
        if ($checkEmail > 0) {
            $errors['email']['check'] = 'Email đã tồn tại';
        }
    }

    // Validate phone
    if (empty($filter['phone'])) {
        $errors['phone']['required'] = 'Số điện thoại bắt buộc phải nhập';
    } else {
        $phone = trim($filter['phone']);
        if (!preg_match('/^0\d{9}$/', $phone)) {
            $errors['phone']['isPhone'] = 'Số điện thoại không đúng định dạng';
        }
    }

    // Validate password
    if (empty(trim($filter['password']))) {
        $errors['password']['required'] = 'Bắt buộc phải nhập mật khẩu';
    } elseif (strlen(trim($filter['password'])) < 6) {
        $errors['password']['length'] = 'Mật khẩu phải dài hơn 6 ký tự';
    }

    // Validate confirm password
    if (empty(trim($filter['confirm_pass']))) {
        $errors['confirm_pass']['required'] = 'Vui lòng xác nhận lại mật khẩu';
    } elseif (trim($filter['confirm_pass']) !== trim($filter['password'])) {
        $errors['confirm_pass']['like'] = 'Mật khẩu xác nhận không khớp';
    }

    // Validate group_id (vai trò)
    if (empty($filter['group_id'])) {
        $errors['group_id']['required'] = 'Vui lòng chọn vai trò';
    } elseif (!in_array($filter['group_id'], ['1', '2', '3'])) {
        $errors['group_id']['invalid'] = 'Vai trò không hợp lệ';
    }

    if (empty($errors)) {
        $activeToken = sha1(uniqid() . time());

        $dataInsert = [
            'fullname' => $filter['fullname'],
            'phone' => $filter['phone'],
            'password' => password_hash($filter['password'], PASSWORD_DEFAULT),
            'email' => $filter['email'],
            'active_token' => $activeToken,
            'group_id' => $filter['group_id'],
            'status' => 0,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        $insertStatus = insert('user', $dataInsert);

        if ($insertStatus) {
            $emailTo = $filter['email'];
            $subject = 'Kích hoạt tài khoản hệ thống';
            $content = 'Chúc mừng bạn đã đăng kí thành công tài khoản tại hệ thống. <br>';
            $content .= 'Để kích hoạt tài khoản, bạn hãy kích hoạt vào đường link bên dưới: <br>';
            $content .= _HOST_URL . '/?module=auth&action=active&token=' . $activeToken . '<br>';
            $content .= 'Cảm ơn các bạn đã ủng hộ!!!';

            sendMail($emailTo, $subject, $content);

            setSessionFlash('msg', 'Đăng ký thành công, vui lòng kiểm tra email để kích hoạt tài khoản.');
            setSessionFlash('msg_type', 'success');
            redirect('?module=auth&action=register');
        } else {
            setSessionFlash('msg', 'Lỗi hệ thống! Không thể đăng ký.');
            setSessionFlash('msg_type', 'danger');
        }
    } else {
        setSessionFlash('msg', 'Vui lòng kiểm tra lại dữ liệu nhập vào.');
        setSessionFlash('msg_type', 'danger');
        setSessionFlash('oldData', $filter);
        setSessionFlash('errors', $errors);
    }

    redirect('?module=auth&action=register');
}
?>

<?php getMsg($msg, $msg_type); ?>

<section class="vh-100">
  <div class="container-fluid h-100">
    <div class="row w-100 h-100 m-0">
      <!-- Cột ảnh -->
      <div class="col-md-6 d-none d-md-block p-0">
        <img src="<?php echo _HOST_URL_TEMPLATES; ?>./assets/img/anhkhac.jpg"
             class="w-100 h-100" style="object-fit: cover;" alt="Sample image">
      </div>

      <!-- Cột form -->
      <div class="col-md-6 col-12 d-flex justify-content-center align-items-center bg-white">
        <form method="POST" action="" enctype="multipart/form-data" style="width: 100%; max-width: 360px;">
          <h4 class="mb-4 text-center fw-bold">Đăng ký tài khoản</h4>

          <!-- Họ tên -->
          <div class="form-outline mb-3">
            <input name="fullname" type="text" value="<?php echo oldData($oldData, 'fullname'); ?>" class="form-control" placeholder="Nhập họ tên" />
            <div class="errors"><?php echo formError($errorsArr, 'fullname'); ?></div>
          </div>

          <!-- Email -->
          <div class="form-outline mb-3">
            <input name="email" type="text" value="<?php echo oldData($oldData, 'email'); ?>"  class="form-control" placeholder="Nhập email" />
            <div class="errors"><?php echo formError($errorsArr, 'email'); ?></div>
          </div>

          <!-- Số điện thoại -->
          <div class="form-outline mb-3">
            <input name="phone" type="text" value="<?php echo oldData($oldData, 'phone'); ?>"  class="form-control" placeholder="Nhập số điện thoại" />
            <div class="errors"><?php echo formError($errorsArr, 'phone'); ?></div>
          </div>

          <!-- Vai trò -->
          <div class="form-outline mb-3">
            <select name="group_id" class="form-select">
              <option value="">Chọn vai trò</option>
              <option value="1" <?php echo (oldData($oldData, 'group_id') == 1) ? 'selected' : ''; ?>>Admin</option>
              <option value="2" <?php echo (oldData($oldData, 'group_id') == 2) ? 'selected' : ''; ?>>Giảng viên</option>
              <option value="3" <?php echo (oldData($oldData, 'group_id') == 3) ? 'selected' : ''; ?>>Sinh viên</option>
            </select>
            <div class="errors"><?php echo formError($errorsArr, 'group_id'); ?></div>
          </div>

          <!-- Mật khẩu -->
          <div class="form-outline mb-3">
            <input name="password" type="password" class="form-control" placeholder="Nhập mật khẩu" />
            <div class="errors"><?php echo formError($errorsArr, 'password'); ?></div>
          </div>

          <!-- Nhập lại mật khẩu -->
          <div class="form-outline mb-3">
            <input name="confirm_pass" type="password" class="form-control" placeholder="Nhập lại mật khẩu" />
            <div class="errors"><?php echo formError($errorsArr, 'confirm_pass'); ?></div>
          </div>

          <!-- Nút đăng ký -->
          <button type="submit" class="btn btn-primary w-100 mb-3">Đăng ký</button>

          <p class="text-center small">
            Bạn đã có tài khoản?
            <a href="<?php echo _HOST_URL; ?>?module=auth&action=login" class="link-danger">Đăng nhập ngay</a>
          </p>
        </form>
      </div>
    </div>
  </div>
</section>

<?php layout('footer'); ?>
