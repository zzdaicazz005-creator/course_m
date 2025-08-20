<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');

}



$data = [
    'title' => 'Phân quyền người dùng'
];
layout('header', $data);
layout('sidebar');

$filterGet = filterData();

if (!empty($filterGet['id'])) {
    $idUser = (int)$filterGet['id'];
    $checkId = getOne("SELECT * FROM user WHERE id = $idUser");

    if (empty($checkId)) {
        setSessionFlash('msg', 'Người dùng không tồn tại.');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=users&action=list');
    }
} else {
    setSessionFlash('msg', 'Thiếu ID người dùng.');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=users&action=list');
}

if(isPost()){
    $filter = filterData();
    $idUser = (int)$filter['id'];
    if(!empty($filter['permission'])){
        $permission = json_encode($filter['permission']);
            
    }else{
        $permission ='';
    }

    // Update vào bảng ussers
$dataUpdate = [
    'permission' => $permission,
    'updated_at' => date('Y:m:d H:i:s')
];

$condition = "id=". $idUser;

$checkUpdate = update('user', $dataUpdate, $condition);

if($checkUpdate){
    setSessionFlash('msg', 'Cập nhật thành công.');
    setSessionFlash('msg_type', 'success');
    redirect("?module=users&action=permission&id=$idUser");
}else{
    setSessionFlash('msg', 'Phân quyền thất bại.');
    setSessionFlash('msg_type', 'danger');
}
   
   
}
$msg = getSessionFlash('msg');
$msg_type = getSessionFlash(('msg_type'));

if (!empty($checkId['permission'])) {
    $permissionOld = json_decode($checkId['permission'], true);
}
?>

<div class="container">
    <?php
        if (!empty($msg) && !empty($msg_type)) {
            getMsg($msg, $msg_type);
        }
    ?>
    <form action="" method="post">
        <input type="hidden" name="id" value="<?php echo $idUser; ?>">
            <table class="table table-borderd">
        <thead>
            <tr>
                <th>STT</th>
                <th>Khóa học</th>
                <th>Phân quyền</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $getDetailCourse = getAll("SELECT id, name FROM course");
                $dem = 1;
                foreach($getDetailCourse as $item):

            ?>

            <tr>
                <td><?php echo $dem; $dem++; ?></td>
                <td><?php echo $item['name']; ?></td>
                <td><input type="checkbox" name="permission[]" <?php echo (!empty($permissionOld) && in_array($item['id'], $permissionOld)) ? 'checked' : ''; ?>
                 value="<?php echo $item['id']; ?>"></td>
            </tr>
            <?php
                endforeach;
            ?>
        </tbody>
    </table>
     
    <button type="submit" class="btn btn-primary">Xác nhận</button>
    <a class="btn btn-success" href="?module=users&action=list">Quay lại</a>
    </form>
</div>


<?php
layout('footer');
?>