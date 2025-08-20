<?php
if (!defined('_TI')) {
    die('Truy cap khong hop le');
}


$data = [
    'title' => 'Thêm mới khóa học'
];

layout('header', $data);
layout('sidebar');
layout('header-auth', $data);

// Lấy flash dữ liệu
$msg = getSessionFlash('msg') ?? '';
$msg_type = getSessionFlash('msg_type') ?? '';
$errorsArr = getSessionFlash('errors') ?? [];
$oldData = getSessionFlash('oldData') ?? [];

if (isPost()) {
    $filter = filterData();
    $errors = [];

    // Validate
    if (empty(trim($filter['name']))) {
        $errors['name']['required'] = 'Tên khóa học bắt buộc phải nhập';
    } elseif (strlen(trim($filter['name'])) < 5) {
        $errors['name']['length'] = 'Tên khóa học phải ít nhất 5 ký tự';
    }

    if (empty(trim($filter['slug']))) {
        $errors['slug']['required'] = 'Slug bắt buộc phải nhập';
    }

    if (empty(trim($filter['description']))) {
        $errors['description']['required'] = 'Mô tả bắt buộc phải nhập';
    }

    if (empty(trim($filter['price']))) {
        $errors['price']['required'] = 'Giá bắt buộc phải nhập';
    }

    if (empty($filter['category_id']) || $filter['category_id'] == '0') {
        $errors['category_id']['required'] = 'Vui lòng chọn lĩnh vực cho khóa học';
    }

    if (empty($errors)) {
        $uploadDir = './templates/uploads/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $thumb = '';
        if (!empty($_FILES['thumbnall']['name'])) {
            $fileName = basename($_FILES['thumbnall']['name']);
            $targetFile = $uploadDir . time() . '-' . $fileName;
            if (move_uploaded_file($_FILES['thumbnall']['tmp_name'], $targetFile)) {
                $thumb = $targetFile;
            }
        }

        $dataInsert = [
            'name' => $filter['name'],
            'slug' => $filter['slug'],
            'description' => $filter['description'],
            'price' => $filter['price'],
            'thumbnall' => $thumb,
            'category_id' => $filter['category_id'],
            'created_at' => date('Y-m-d H:i:s')
        ];

        $insertStatus = insert('course', $dataInsert);
        if ($insertStatus) {
            setSessionFlash('msg', '✅ Thêm khóa học thành công! Khóa học đã được lưu vào hệ thống.');
            setSessionFlash('msg_type', 'success');
            redirect('?module=course&action=list');
        } else {
            setSessionFlash('msg', '❌ Không thể thêm khóa học! Vui lòng kiểm tra lại thông tin và thử lại.');
            setSessionFlash('msg_type', 'danger');
        }
    } else {
        setSessionFlash('msg', 'Vui lòng kiểm tra lại dữ liệu.');
        setSessionFlash('msg_type', 'danger');
        setSessionFlash('oldData', $filter);
        setSessionFlash('errors', $errors);
    }

    // Refresh flash
    $msg = getSessionFlash('msg') ?? '';
    $msg_type = getSessionFlash('msg_type') ?? '';
    $oldData = getSessionFlash('oldData') ?? [];
    $errorsArr = getSessionFlash('errors') ?? [];
}
?>

<div class="container add-user">
    <div class="row">
        <div class="col-md-10 offset-md-1">
            <div class="card">
                <div class="card-header">
                    <h3><i class="bi bi-plus-circle"></i> Thêm khóa học mới</h3>
                </div>
                <div class="card-body">
                    <?php if(!empty($msg)): ?>
                        <div class="alert alert-<?php echo $msg_type; ?> alert-dismissible fade show" role="alert">
                            <?php echo $msg; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
    <form action="" method="post" enctype="multipart/form-data">
        <div class="row">
            <div class="col-6 pb-3">
                <label for="name">Tên khóa học</label>
                <input id="name" name="name" type="text" class="form-control"
                    value="<?php echo oldData($oldData, 'name'); ?>" placeholder="Tên khóa học">
                <?php echo formError($errorsArr, 'name'); ?>
            </div>
            <div class="col-6 pb-3">
                <label for="slug">Slug</label>
                <input id="slug" name="slug" type="text" class="form-control"
                    value="<?php echo oldData($oldData, 'slug'); ?>" placeholder="Slug URL">
                <?php echo formError($errorsArr, 'slug'); ?>
            </div>
            <div class="col-6 pb-3">
                <label for="description">Mô tả</label>
                <input id="description" name="description" type="text" class="form-control"
                    value="<?php echo oldData($oldData, 'description'); ?>" placeholder="Mô tả khóa học">
                <?php echo formError($errorsArr, 'description'); ?>
            </div>
            <div class="col-6 pb-3">
                <label for="price">Giá</label>
                <input id="price" name="price" type="text" class="form-control"
                    value="<?php echo oldData($oldData, 'price'); ?>" placeholder="Giá">
                <?php echo formError($errorsArr, 'price'); ?>
            </div>
            <div class="col-6 pb-3">
                <label for="thumbnall">Ảnh khóa học</label>
                <input id="thumbnall" name="thumbnall" type="file" class="form-control">
                <img id="previewImage" class="preview-Image" src="" style="display:none; max-height: 200px;" alt="Preview">
            </div>
            <div class="col-6 pb-3">
                <label for="category_id">Lĩnh vực</label>
                <select name="category_id" id="category_id" class="form-select form-control">
                    <option value="">-- Chọn lĩnh vực --</option>
                    <?php
                    $getCate = getAll("SELECT * FROM `course_category`");
                    foreach ($getCate as $item):
                    ?>
                        <option value="<?php echo $item['id']; ?>"
                            <?php echo (oldData($oldData, 'category_id') == $item['id']) ? 'selected' : ''; ?>>
                            <?php echo $item['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php echo formError($errorsArr, 'category_id'); ?>
            </div>
            
        </div>
        <div class="row">
            <div class="col-12">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-circle"></i> Thêm khóa học
                </button>
                <a href="?module=course&action=list" class="btn btn-secondary ms-2">
                    <i class="bi bi-arrow-left"></i> Quay lại danh sách
                </a>
            </div>
        </div>
    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Xem trước ảnh
    document.getElementById('thumbnall').addEventListener('change', function (e) {
        const file = e.target.files[0];
        const reader = new FileReader();
        reader.onload = function (e) {
            const preview = document.getElementById('previewImage');
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        if (file) {
            reader.readAsDataURL(file);
        }
    });

    // Tự tạo slug
    function createSlug(string) {
        return string.toLowerCase()
            .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/[^a-z0-9\s-]/g, '')
            .trim().replace(/\s+/g, '-').replace(/-+/g, '-');
    }

    document.getElementById('name').addEventListener('input', function () {
        document.getElementById('slug').value = createSlug(this.value);
    });
</script>

<?php layout('footer'); ?>
