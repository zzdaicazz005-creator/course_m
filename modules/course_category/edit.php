<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');

}


$filter = filterData('get');
if(!empty($filter['id'])){
    $cateId =$filter['id'];
    $checkCate = getOne("SELECT * FROM course_category WHERE id = $cateId");

    if(empty($checkCate)){
        redirect('?module=course_category&action=list');
    }
}else{
     setSessionFlash('msg', 'Đã có lỗi sảy ra.');
     setSessionFlash('msg_type', 'danger');

}
layout('header', $data);
layout('header-auth', $data);
$msg = $msg ?? null;
$msg_type = $msg_type ?? null;
$errorsArr = getSessionFlash('errors');
$oldData = getSessionFlash('oldData');

if(isPost()){
    $filter = filterData();
    $errors = [];

    // Validate tên khóa học
    if (empty(trim($filter['name']))) {
        $errors['name']['required'] = 'Phải nhập tên lĩnh vực';
    } 
    // validate slug
    if (empty(trim($filter['slug']))) {
        $errors['slug']['required'] = 'Slug bắt buộc phải nhập';
    }
    if(empty($errors)){
        //insert data vao bangr cousre-categoy
        $dataCate = [
        'name' => $filter['name'],
        'slug' => $filter['slug'],
        'updated_at' => date('Y:m:d H:i:s')
    ];

    $condition = "id=".$cateId;
    $insertStatus = update('course_category', $dataCate, $condition);

    if ($insertStatus) {
    setSessionFlash('msg', 'Thêm thành công.');
    setSessionFlash('msg_type', 'success');
    redirect('?module=course_category&action=list');
    } else {
    setSessionFlash('msg', 'Thêm  thất bại.');
    setSessionFlash('msg_type', 'danger');
    //redirect('?module=course_category&action=list');
    }

    }else{
        setSessionFlash('msg', 'Vui lòng kiểm tra lại dữ liệu nhập vào.');
        setSessionFlash('msg_type', 'danger');
        setSessionFlash('oldData', $filter);
        setSessionFlash('errors', $errors);
    }
}

$msg = getSessionFlash('msg');
    $msg_type = getSessionFlash('msg_type');
    $oldData = getSessionFlash('oldData');
    if(!empty($checkCate)){
        $oldData =$checkCate;
    }
    $errorsArr = getSessionFlash('errors');
?>
<h2>Chỉnh sửa lĩnh vực</h2>
<form action=""method="post">
    <div class="form-group">
        <label for="name">Tên lĩnh vực</label>
        <input id="name" name="name" type="text" class="form-control"
        value="<?php echo oldData($oldData, 'name'); ?>"
         placeholder="Tên lĩnh vực"/>
    </div>
    <div class="form-group">
        <label for="slug">Slug</label>
        <input id="slug" name="slug" type="text" class="form-control" 
        value="<?php echo oldData($oldData, 'slug'); ?>"     
        placeholder="slug"/>
    </div>
    <button type="submit" class=" btn btn-success m-3">Sửa</button>
   
</form>


<script>
    // ham giup chuyen text thanh slug
    function createSlug(string) {
    return string.toLowerCase()
        .normalize('NFD')                         // chuyển ký tự có dấu thành tổ hợp: é → e + ´
        .replace(/[\u0300-\u036f]/g, '')          // xoá dấu
        .replace(/đ/g, 'd')                       // thay đ → d
        .replace(/[^a-z0-9\s-]/g, '')             // xoá ký tự đặc biệt
        .trim()                                   // bỏ khoảng trắng đầu/cuối
        .replace(/\s+/g, '-')                     // thay khoảng trắng → -
        .replace(/-+/g, '-');                     // bỏ trùng dấu -
    }
    document.getElementById('name').addEventListener('input', function(){
        const getValue = this.value;
        document.getElementById('slug').value = createSlug(getValue);
    });

</script>


