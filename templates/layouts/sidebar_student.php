<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');
}
?>     
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <div class="sidebar-brand">
    <a href="<?php echo _HOST_URL?>" class="brand-link">
      <img src="https://fap.fpi.edu.vn/logo-Btec.jpg" alt="Logo" class="brand-image opacity-75 shadow" />
      <span class="brand-text fw-light">BTEC FPT</span>
    </a>
  </div>

  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation" aria-label="Main navigation" data-accordion="false" id="navigation">
        
        <!-- Dashboard -->
        <li class="nav-item menu-open">
          <a href="<?php echo _HOST_URL?>" class="nav-link active">
            <i class="nav-icon bi bi-speedometer"></i>
            <p> Dashboard </p>
          </a>
        </li>

        <!-- Khóa học -->
        <li class="nav-item">
          <a href="?module=course&action=mycourses" class="nav-link">
            <i class="nav-icon bi bi-journal-bookmark-fill"></i>
            <p> Khóa học của tôi </p>
          </a>
        </li>

        <!-- Đăng ký khóa học -->
        <li class="nav-item">
          <a href="?module=course&action=register_student" class="nav-link">
            <i class="nav-icon bi bi-pencil-square"></i>
            <p> Đăng ký khóa học </p>
          </a>
        </li>
        <!-- Hồ sơ cá nhân -->
        <li class="nav-item">
          <a href="?module=users&action=profile_student" class="nav-link">
            <i class="nav-icon bi bi-person"></i>
            <p> Hồ sơ cá nhân </p>
          </a>
        </li>

       

      </ul>
    </nav>
  </div>
</aside>
