<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');
}

$getData = filterData('get');
if(!empty($getData['id'])){
    $user_id = $getData['id'];
    
    // Kiểm tra xem user có tồn tại và có phải là học viên không (group_id = 3)
    $checkStudent = getOne("SELECT * FROM user WHERE id = $user_id AND group_id = 3");
    
    if(!empty($checkStudent)){
        // Xóa các token login liên quan
        $checkToken = getRows("SELECT * FROM token_login WHERE user_id = $user_id");
        if($checkToken > 0){
            delete('token_login', "user_id = $user_id");
        }
        
        // Xóa học viên
        $checkDelete = delete('user', "id = $user_id");
        
        if($checkDelete){
            setSessionFlash('msg', 'Xóa học viên thành công.');
            setSessionFlash('msg_type', 'success');
        } else {
            setSessionFlash('msg', 'Xóa học viên không thành công.');
            setSessionFlash('msg_type', 'danger');
        }
        
    } else {
        setSessionFlash('msg', 'Học viên không tồn tại hoặc bạn không có quyền xóa.');
        setSessionFlash('msg_type', 'danger');
    }
    
} else {
    setSessionFlash('msg', 'Thiếu thông tin học viên cần xóa.');
    setSessionFlash('msg_type', 'danger');
}

// Redirect về trang danh sách học viên
redirect('?module=users&action=list_students');
?>
