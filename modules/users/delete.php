<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');

}


$getData = filterData('get');
if(!empty($getData['id'])){
    $user_id = $getData['id'];
    $checkUser = getRows("SELECT * FROM user WHERE id = $user_id");
    if($checkUser > 0){
        // xóa tài khoản
        $checkToken = getRows("SELECT * FROM token_login WHERE user_id = $user_id");
        if($checkToken > 0){
            delete('token_login', "user_id = $user_id");
        }
        $checkDelete = delete('user', "id = $user_id");
        if($checkDelete){
    setSessionFlash('msg', 'Xóa người dùng thành công.');
    setSessionFlash('msg_type', 'success');
    redirect('?module=users&action=list');
}else{
    setSessionFlash('msg', 'Xóa người dùng không thành công.');
    setSessionFlash('msg_type', 'danger');
}


    }else{
       setSessionFlash('msg', 'Người dùng không tồn tại.');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=users&action=list');
    }
}

