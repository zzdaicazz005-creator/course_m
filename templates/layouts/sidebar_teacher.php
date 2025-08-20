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

        <!-- Quản lý lớp dạy -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-book"></i>
            <p> Lớp học của tôi <i class="nav-arrow bi bi-chevron-right"></i> </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="?module=classes&action=myclasses" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Danh sách lớp</p></a></li>
            <li class="nav-item"><a href="?module=grades&action=input" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Nhập điểm</p></a></li>
          </ul>
        </li>

       

      </ul>
    </nav>
  </div>
</aside>
