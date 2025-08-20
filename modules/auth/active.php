<?php
//Kiểm tra xem active token ở url có gióng activetoken trong csdl(user)
// update trường status trong bảng user-> 1( đã kích hoạt) + xóa active_token đi06a137e746ca212dc163f7a89c921e306bcbc83e
if (!defined('_TI')) {
    die('Truy cap khong hop le');
}
$data = [
  'title' => 'kích hoạt tài khoản'
];
layout('header-auth', $data);
$filter = filterData('get');
// echo '<pre>';
// print_r($filter);
// echo '</pre>';


// Xử lí đường link hợp lệ
if(!empty($filter['token'])):
  
  $token = $filter['token'];
  $checkToken = getOne("SELECT * FROM user WHERE active_token = '$token'");

?>
<section class="vh-100">
  <div class="container-fluid h-100">
    <div class="row w-100 h-100 m-0">
      <!-- Cột ảnh -->
      <div class="col-md-6 d-none d-md-block p-0">
        <img src="<?php echo _HOST_URL_TEMPLATES; ?>./assets/img/anhkhac.jpg"
             class="w-100 h-100" style="object-fit: cover;" alt="Sample image">
      </div>

      <?php
      if(!empty($checkToken)):
        //thực hiện up date dữ liệu

        $data = [
          'status' => 1,
          'active_token' => null,
          'updated_at' => date('Y:m:d H:i:s')

        ];
        $condition = "id = ". $checkToken['id'];
        update('user',$data, $condition );
        ?>
         <div class="col-md-6 col-12 d-flex flex-column justify-content-center align-items-center bg-white">
        
        <!-- Dòng tiêu đề -->
        <h4 class="mb-4 text-center fw-bold text-primary">Kích hoạt tài khoản thành công</h4>

        <!-- Dòng liên kết -->
        <p class="text-center small">
          <a href="<?php echo _HOST_URL; ?>?module=auth&action=login" class="link-danger fw-semibold">
            Đăng nhập ngay
          </a>
        </p>

      </div>

        <?php

      else:
        ?>
        <div class="col-md-6 col-12 d-flex flex-column justify-content-center align-items-center bg-white">
        
        <!-- Dòng tiêu đề -->
        <h4 class="mb-4 text-center fw-bold text-primary">Đường link kích hoạt đã hết hạn hoặc không tồn tại</h4>

        <!-- Dòng liên kết -->
       

      </div>
        <?php
      endif;

      ?>

      <!-- Cột thông báo -->
      
    </div>
  </div>
</section>
<?php
  
//Đường link sai , không kợp lệ
else:
  ?>
  <section class="vh-100">
  <div class="container-fluid h-100">
    <div class="row w-100 h-100 m-0">
      <!-- Cột ảnh -->
      <div class="col-md-6 d-none d-md-block p-0">
        <img src="<?php echo _HOST_URL_TEMPLATES; ?>./assets/img/anhkhac.jpg"
             class="w-100 h-100" style="object-fit: cover;" alt="Sample image">
      </div>

      <!-- Cột thông báo -->
      
    </div>
  </div>
</section>
  <?php


endif;


layout('footer');?>

