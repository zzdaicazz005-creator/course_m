<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');
}

$getData = filterData('get');
if(!empty($getData['id'])){
    $user_id = $getData['id'];
    
    // Kiểm tra xem user có tồn tại và có phải là giảng viên không (group_id = 2)
    $checkTeacher = getOne("SELECT * FROM user WHERE id = $user_id AND group_id = 2");
    
    if(!empty($checkTeacher)){
        // Xóa các token login liên quan
        $checkToken = getRows("SELECT * FROM token_login WHERE user_id = $user_id");
        if($checkToken > 0){
            delete('token_login', "user_id = $user_id");
        }
        
        // Xóa giảng viên
        $checkDelete = delete('user', "id = $user_id");
        
        if($checkDelete){
            setSessionFlash('msg', 'Xóa giảng viên thành công.');
            setSessionFlash('msg_type', 'success');
        } else {
            setSessionFlash('msg', 'Xóa giảng viên không thành công.');
            setSessionFlash('msg_type', 'danger');
        }
        
    } else {
        setSessionFlash('msg', 'Giảng viên không tồn tại hoặc bạn không có quyền xóa.');
        setSessionFlash('msg_type', 'danger');
    }
    
} else {
    setSessionFlash('msg', 'Thiếu thông tin giảng viên cần xóa.');
    setSessionFlash('msg_type', 'danger');
}

// Redirect về trang danh sách giảng viên
redirect('?module=users&action=list_teachers');
?>
