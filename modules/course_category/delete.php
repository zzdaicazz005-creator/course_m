<?php
if (!defined('_TI')) {
    die('Truy cap khong hop le');
}


$filter = filterData('get');



if (!empty($filter)) {
    $cateId = (int) $filter['id'];

    $checkCate = getOne("SELECT * FROM course_category WHERE id = $cateId");

    if (!empty($checkCate)) {}
        // Kiểm tra trong bảng course
        $checkCourse = getRows("SELECT * FROM course WHERE category_id = $cateId");

       if (!empty($checkCate)) {
    // Kiểm tra trong bảng course
    $checkCourse = getRows("SELECT * FROM course WHERE category_id = $cateId");

    if ($checkCourse > 0) {
        // còn tồn tại khóa học của lĩnh vực
        setSessionFlash('msg', 'Lĩnh vực đang còn khóa học.');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=course_category&action=list');
    } else {
        $deleteStatus = delete('course_category', "id = $cateId");
        if ($deleteStatus) {
            setSessionFlash('msg', 'Xoá thành công.');
            setSessionFlash('msg_type', 'success');
            redirect('?module=course_category&action=list');
        }
    }
} else {
    setSessionFlash('msg', 'Danh mục không tồn tại.');
    setSessionFlash('msg_type', 'danger');
}
}