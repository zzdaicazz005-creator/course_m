<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');

}


$data = [
    'title' => 'Profile'
];
layout('header', $data);
layout('sidebar');

layout('header-auth', $data);
$msg = $msg ?? null;
$msg_type = $msg_type ?? null;
$errorsArr = getSessionFlash('errors'); // ✅ Luôn khởi tạo để tránh lỗi undefined
$oldData = getSessionFlash('oldData');


$getData = filterData('get');


// Lấy thông tin user
$token = getSession('token_login');


if (!empty($token)) {
    $checkTokenLogin = getOne("SELECT * FROM token_login WHERE token ='$token'");
   
    if (!empty($checkTokenLogin)) {
        $user_id = $checkTokenLogin['user_id'];
        $detailUser = getOne("SELECT * FROM user WHERE id=$user_id");
       
    }
}




if(isPost()){
      $filter = filterData();
    $errors = [];
     // Validate họ tên
    if (empty(trim($filter['fullname']))) {
        $errors['fullname']['required'] = 'Bắt buộc phải nhập họ tên';
    } elseif (strlen(trim($filter['fullname'])) < 5) {
        $errors['fullname']['length'] = 'Họ tên phải lớn hơn 5 ký tự';
    }
    if($filter['email'] != $detailUser['email']){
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
    if (!empty(trim($filter['password']))) {
        if (strlen(trim($filter['password'])) < 6) {
            $errors['password']['length'] = 'Mật khẩu phải dài hơn 6 ký tự';
        }
    } 
   


    if(empty($errors)){
        $dataUpdate = [
    'fullname' => $filter['fullname'],
    'email' => $filter['email'],
    'phone' => $filter['phone'],
    'address' => (!empty($filter['address'])? $filter['address']: null),
    'updated_at' => date('Y:m:d H:i:s')
];
if (!empty($_FILES['avartar']['name'])) {
    // Xử lý thumbnail upload lên
    $uploadDir = './templates/uploads/';

    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true); // tạo mới thư mục upload nếu chưa có
    }

    $fileName = basename($_FILES['avartar']['name']);

    $targetFile = $uploadDir . time() . '-' . $fileName;

    $thumb = '';
    $checkMove = move_uploaded_file($_FILES['avartar']['tmp_name'], $targetFile);

    if ($checkMove) {
        $thumb = $targetFile;
    }

    $dataUpdate['avartar'] = $thumb;
}
 if(!empty($dataUpdate['password'] = password_hash($filter['password'], PASSWORD_DEFAULT)
 ));

$condition ="id=". $user_id;


$updateStatus= update('user', $dataUpdate, $condition);

if($updateStatus){
    setSessionFlash('msg', 'Cập nhật người dùng thành công.');
    setSessionFlash('msg_type', 'success');
    redirect('?module=users&action=profile');
}else{
    setSessionFlash('msg', 'Cập nhật người dùng không thành công.');
    setSessionFlash('msg_type', 'danger');
}
     
        
    }else {
       
        setSessionFlash('msg', 'Vui lòng kiểm tra lại dữ liệu nhập vào.');
        setSessionFlash('msg_type', 'danger');
        setSessionFlash('oldData', $filter);
        setSessionFlash('errors', $errors);  
       
    }
   
}
 $msg = getSessionFlash('msg');
    $msg_type = getSessionFlash(('msg_type'));
    $oldData = getSessionFlash('oldData');
    if(!empty($detailUser)){
        $oldData = $detailUser;
    }
    $errorsArr = getSessionFlash('errors');

?>
<div class="container add-user">
    <h2>Thông tin tài khoản</h2>
    <hr>
    <?php getMsg($msg, $msg_type); ?>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="row">
        <div class="col-6 pb-3">
            <label for="fullname">Họ và tên</label>
            <input id="fullname" name="fullname" type="text" class="form-control" 
            value="<?php echo oldData($oldData, 'fullname'); ?>"
            placeholder="Họ tên">
            <?php echo formError($errorsArr, 'fullname'); ?>
        </div>
         <div class="col-6 pb-3">
            <label for="email">Email</label>
            <input id="email" name="email" type="text" class="form-control"
            value="<?php echo oldData($oldData, 'email'); ?>"
             placeholder="Email">
            <?php echo formError($errorsArr, 'email'); ?>

        </div>
         <div class="col-6 pb-3">
            <label for="phone">Số điện thoại</label>
            <input id="phone" name="phone" type="text" class="form-control"
            value="<?php echo oldData($oldData, 'phone'); ?>"
             placeholder="Số điện thoại">
            <?php echo formError($errorsArr, 'phone'); ?>

        </div>
         <div class="col-6 pb-3">
            <label for="password">Mật khẩu</label>
            <input id="password" name="password" type="text" class="form-control"
            value="<?php echo oldData($oldData, 'password'); ?>"
             placeholder="Mật khẩu">
            <?php echo formError($errorsArr, 'password'); ?>

        </div>
         <div class="col-6 pb-3">
            <label for="address">Địa chỉ</label>
            <input id="address" name= "address" type="text" class="form-control"
            value="<?php echo oldData($oldData, 'address'); ?>"

             placeholder="Địa chỉ">
        </div>
        <div class="col-6 pb-3">
    <label for="avartar">Ảnh đại diện</label>
    <input id="avartar" name="avartar" type="file" class="form-control" placeholder="Thay ảnh đại diện">
    <img width="200px" id="previewImage" class="preview-image p-3" 
        src="<?php echo !empty($oldData['avartar']) ? $oldData['avartar'] : false; ?>" alt="">
    </div>
        
         
    </div>
    
    <button type="submit" class="btn btn-success btn-add">Xác nhận</button>


   
    </form>
    
</div>


















<?php
layout('footer');
?>

<script>
    const thumbInput = document.getElementById('avartar');
    const previewImg = document.getElementById('previewImage');

    thumbInput.addEventListener('change', function () {
        const file = this.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                previewImg.setAttribute('src', e.target.result);
                previewImg.style.display = 'block';
            };
            reader.readAsDataURL(file);
        } else {
            previewImg.style.display = 'none';
        }
    });
</script>