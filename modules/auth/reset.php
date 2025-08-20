<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');

}
$data = [
  'title' => 'Đặt lại mật khẩu'
];
layout('header-auth', $data);

?>


<section class="vh-100">
  <div class="container-fluid h-100">
    <div class="row w-100 h-100 m-0">
      <!-- Cột ảnh -->
      <div class="col-md-6 d-none d-md-block p-0">
        <img src="<?php echo _HOST_URL_TEMPLATES;?>./assets/img/anhkhac.jpg"
             class="w-100 h-100" style="object-fit: cover;" alt="Sample image">
      </div>

      <!-- Cột form -->
      <div class="col-md-6 col-12 d-flex justify-content-center align-items-center bg-white">
        <form style="width: 100%; max-width: 360px;">
          <h4 class="mb-4 text-center fw-bold">Đặt lại mật khẩu</h4>

          <!-- Mật khẩu mới -->
          <div class="form-outline mb-3">
            <input type="password"  class="form-control"
              placeholder="Mật khẩu mới" />
          </div>

          <!-- Nhập lại Mật khẩu mới -->
          <div class="form-outline mb-3">
            <input type="password"  class="form-control"
              placeholder="Nhập lại mật khẩu mới" />
          </div>


          

          <!-- Nút đăng nhập -->
          <button type="button" class="btn btn-primary w-100 mb-3">Gửi</button>

          
        </form>
      </div>
    </div>
  </div>
</section>


<?php 
layout('footer');