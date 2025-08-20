<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');
}

$data = [
    'title' => 'Chỉnh sửa khóa học'
];
layout('header', $data);
layout('sidebar');
layout('header-auth', $data);

$getData = filterData('get');
$course_id = $getData['id'];
$courseData = getOne("SELECT * FROM course WHERE id = $course_id");

$msg = $msg ?? null;
$msg_type = $msg_type ?? null;
$errorsArr = getSessionFlash('errors');
$oldData = getSessionFlash('oldData');

if(isPost()){
    $filter = filterData();
    $errors = [];

    // Validate tên khóa học
    if (empty(trim($filter['name']))) {
        $errors['name']['required'] = 'Tên khóa học phải nhập họ tên';
    } elseif (strlen(trim($filter['name'])) < 5) {
        $errors['name']['length'] = 'Tên khóa học phải lớn hơn 5 ký tự';
    }

    if (empty(trim($filter['slug']))) {
        $errors['slug']['required'] = 'Slug bắt buộc phải nhập';
    }

    if (empty($filter['price'])) {
        $errors['price']['required'] = 'Giá bắt buộc phải nhập';
    }

    if (empty($filter['description'])) {
        $errors['description']['required'] = 'Mô tả bắt buộc phải nhập';
    }

    if(empty($errors)){
        $uploadDir = './templates/uploads/';
        if(!file_exists($uploadDir)){
            mkdir($uploadDir, 0777, true);
        }

        $thumb = '';
        if (!empty($_FILES['thumbnall']['name'])) {
            $fileName = basename($_FILES['thumbnall']['name']);
            $targetFile = $uploadDir . time() . '-' . $fileName;
            $checkMove = move_uploaded_file($_FILES['thumbnall']['tmp_name'], $targetFile);

            if ($checkMove) {
                $thumb = $targetFile;
            }
            $dataUpdate['thumbnall'] = $thumb;
        }
        

        $dataUpdate = [
            'name' => $filter['name'],
            'slug' => $filter['slug'],
            'price' => $filter['price'],
            'description' => $filter['description'],
            'category_id' => $filter['category_id'],
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Nếu có ảnh mới, mới thêm vào
        if (!empty($thumb)) {
            $dataUpdate['thumbnall'] = $thumb;
        }

        $condition = "id = $course_id";
        $updateStatus = update('course', $dataUpdate, $condition);

        if($updateStatus){
            setSessionFlash('msg', 'Sửa khóa học thành công.');
            setSessionFlash('msg_type', 'success');
            redirect('?module=course&action=list');
        } else {
            setSessionFlash('msg', 'Sửa khóa học không thành công.');
            setSessionFlash('msg_type', 'danger');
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
if(!empty($courseData)){
    $oldData = $courseData;
}
$errorsArr = getSessionFlash('errors');
?>

<div class="container add-user">
    <h2>Chỉnh sửa khóa học</h2>
    <hr>
    <?php getMsg($msg, $msg_type); ?>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-6 pb-3">
                <label for="name">Tên khóa học</label>
                <input id="name" name="name" type="text" class="form-control" value="<?php echo oldData($oldData, 'name'); ?>" placeholder="Tên khóa học">
                <?php echo formError($errorsArr, 'name'); ?>
            </div>
            <div class="col-6 pb-3">
                <label for="slug">Đường dẫn</label>
                <input id="slug" name="slug" type="text" class="form-control" value="<?php echo oldData($oldData, 'slug'); ?>" placeholder="Đường dẫn">
                <?php echo formError($errorsArr, 'slug'); ?>
            </div>
            <div class="col-6 pb-3">
                <label for="description">Mô tả khóa học</label>
                <input id="description" name="description" type="text" class="form-control" value="<?php echo oldData($oldData, 'description'); ?>" placeholder="Mô tả">
                <?php echo formError($errorsArr, 'description'); ?>
            </div>
            <div class="col-6 pb-3">
                <label for="price">Giá</label>
                <input id="price" name="price" type="text" class="form-control" value="<?php echo oldData($oldData, 'price'); ?>" placeholder="Giá">
                <?php echo formError($errorsArr, 'price'); ?>
            </div>
             <div class="col-6 pb-3">
    <label for="thumbnall">Ảnh đại diện</label>
    <input id="thumbnall" name="thumbnall" type="file" class="form-control" placeholder="Địa chỉ">
    <img width="200px" id="previewImage" class="preview-image p-3" 
        src="<?php echo !empty($oldData['thumbnall']) ? $oldData['thumbnall'] : false; ?>" alt="">
    </div>
            <div class="col-6 pb-3">
                <label for="group">Lĩnh vực</label>
                <select name="category_id" id="group" class="form-select form-control">
                    <?php
                    $getGroup = getAll("SELECT * FROM `course_category`");
                    foreach($getGroup as $item):
                    ?>
                        <option value="<?php echo $item['id']; ?>" <?php echo (oldData($oldData, 'category_id') == $item['id']) ? 'selected' : ''; ?>>
                            <?php echo $item['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <button type="submit" class="btn btn-success btn-add">Xác nhận</button>
    </form>
</div>

<script>
    // Tự động tạo slug
    function createSlug(strig) {
        return strig.toLowerCase()
            .normalize('NFD')                         
            .replace(/[\u0300-\u036f]/g, '')          
            .replace(/đ/g, 'd')                       
            .replace(/[^a-z0-9\s-]/g, '')             
            .trim()                                   
            .replace(/\s+/g, '-')                     
            .replace(/-+/g, '-');                     
    }
    document.getElementById('name').addEventListener('input', function(){
        const getValue = this.value;
        document.getElementById('slug').value = createSlug(getValue);
    });
</script>

<?php layout('footer'); ?>
<script>
    const thumbInput = document.getElementById('thumbnall');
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