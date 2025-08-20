<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');

}


$data = [
    'title' => 'Chỉnh sửa người dùng'
];
layout('header', $data);
layout('sidebar');

layout('header-auth', $data);
$msg = $msg ?? null;
$msg_type = $msg_type ?? null;
$errorsArr = getSessionFlash('errors'); // ✅ Luôn khởi tạo để tránh lỗi undefined
$oldData = getSessionFlash('oldData');

$getData = filterData('get');

if (!empty($getData['id'])) {
    $user_id = $getData['id'];
    $detailUser = getOne("SELECT * FROM user WHERE id = $user_id");
    if (empty($detailUser)) {
        setSessionFlash('msg', 'Người dùng không tồn tại.');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=users&action=list');
    }
} else {
    setSessionFlash('msg', 'Có lỗi xảy ra, vui lòng thử lại.');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=users&action=list');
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
    'group_id' => $filter['group_id'],
    'status' => $filter['status'],
    'address' => (!empty($filter['address'])? $filter['address']: null),
    'updated_at' => date('Y:m:d H:i:s')
];
 if(!empty($dataUpdate['password'] = password_hash($filter['password'], PASSWORD_DEFAULT)
 ));

$condition ="id=". $user_id;

$updateStatus= update('user', $dataUpdate, $condition);

if($updateStatus){
    setSessionFlash('msg', 'Cập nhật người dùng thành công.');
    setSessionFlash('msg_type', 'success');
    redirect('?module=users&action=list');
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
    <h2>Chỉnh sửa người dùng</h2>
    <hr>
    <?php
      if (!empty($msg) && !empty($msg_type)) {
      getMsg($msg, $msg_type);
     }
     ?>
    <form action="" method="post">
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
            <label for="group">Phân cấp người dùng</label>
            <select name="group_id" id="group" class="form-select form-control">
                <?php
                $getGroup = getAll("SELECT * FROM `groups`");
                foreach($getGroup as $item):
                ?>
                <option value="<?php echo $item['id']; ?>" 
                <?php echo ($oldData['group_id']==$item['id']) ? 'selected' :false;?>>
                <?php echo $item['name'];  ?></option>
                <?php endforeach;?>
               

                
              
            </select>
            

        </div>
         <div class="col-6 pb-3">
            <label for="status">Trạng thái tài khoản</label>
            <select name="status" id="status" class="form-select form-control">

             <option value="0"<?php echo ($oldData['status']== 0) ? 'selected' :false;?>>Chua kich hoat</option>

            <option value="1"<?php echo ($oldData['status']== 1) ? 'selected' :false;?>>Da kich hoat</option>

                
            </select>
            
        </div>
         
    </div>
    
    <button type="submit" class="btn btn-success btn-add">Xác nhận</button>
    <a href="?module=users&action=list" class="btn btn-primary btn-add">Back</a> 


   
    </form>
    
</div>


















<?php
layout('footer');
?>