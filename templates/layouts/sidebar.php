<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');
}
// Chỉ cho phép Admin (role = 1) sử dụng sidebar quản trị này
if (!isLogin()) {
  redirect('?module=auth&action=login');
}

$userLogin = getSession('user_login');
$currentRole = isset($userLogin['role']) ? (int)$userLogin['role'] : null;

if ($currentRole !== 1) {
  setSessionFlash('msg', 'Bạn không có quyền truy cập khu vực quản trị.');
  setSessionFlash('msg_type', 'danger');
  switch ($currentRole) {
    case 2:
      redirect('?module=teacher');
      break;
    case 3:
      redirect('?module=student1');
      break;
    default:
      redirect('?module=auth&action=login');
  }
}
?>     
<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
  <!--begin::Sidebar Brand-->
  <div class="sidebar-brand">
    <a href="<?php echo _HOST_URL?>" class="brand-link">
      <img
        src="https://fap.fpi.edu.vn/logo-Btec.jpg"
        alt="AdminLTE Logo"
        class="brand-image opacity-75 shadow"
      />
      <span class="brand-text fw-light">BTEC FPT </span>
    </a>
  </div>
  <!--end::Sidebar Brand-->

  <!--begin::Sidebar Wrapper-->
  <div class="sidebar-wrapper">
    <nav class="mt-2">
      <ul
        class="nav sidebar-menu flex-column"
        data-lte-toggle="treeview"
        role="navigation"
        aria-label="Main navigation"
        data-accordion="false"
        id="navigation"
      >

        <!-- Dashboard -->
        <li class="nav-item menu-open">
          <a href="<?php echo _HOST_URL?>" class="nav-link active">
            <i class="nav-icon bi bi-speedometer"></i>
            <p> Dashboard </p>
          </a>
        </li>

        <!-- Khóa học -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-box-seam-fill"></i>
            <p> Khóa học <i class="nav-arrow bi bi-chevron-right"></i> </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="?module=course&action=list" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Danh sách</p></a></li>
            <li class="nav-item"><a href="?module=course&action=add" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Thêm khóa học mới</p></a></li>
            <li class="nav-item"><a href="?module=course_category&action=list" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Lĩnh vực</p></a></li>
          </ul>
        </li>

        <!-- Tài khoản -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-clipboard-fill"></i>
            <p> Quản lí tài khoản <i class="nav-arrow bi bi-chevron-right"></i> </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="?module=users&action=list" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Danh sách tài khoản</p></a></li>
            <li class="nav-item"><a href="?module=users&action=add" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Tạo mới tài khoản</p></a></li>
          </ul>
        </li>

        <!-- Học viên -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-people-fill"></i>
            <p> Học viên <i class="nav-arrow bi bi-chevron-right"></i> </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="?module=users&action=list_students" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Danh sách</p></a></li>
            <!-- <li class="nav-item"><a href="?module=students&action=grades" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Quản lý điểm</p></a></li> -->
            <!-- <li class="nav-item"><a href="?module=course&action=register" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Đăng ký khóa học</p></a></li> -->
          </ul>
        </li>

        <!-- Giảng viên -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-person-badge-fill"></i>
            <p> Giảng viên <i class="nav-arrow bi bi-chevron-right"></i> </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="?module=users&action=list_teachers" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Danh sách giảng viên</p></a></li>
            <li class="nav-item"><a href="?module=users&action=add_teacher" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Thêm giảng viên mới</p></a></li>
          </ul>
        </li>

        <!-- Lớp học (quản trị) -->
        <li class="nav-item">
          <a href="#" class="nav-link">
            <i class="nav-icon bi bi-journal-bookmark"></i>
            <p> Lớp học <i class="nav-arrow bi bi-chevron-right"></i> </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item"><a href="?module=classes&action=list" class="nav-link"><i class="nav-icon bi bi-circle"></i><p>Danh sách lớp học</p></a></li>
          </ul>
        </li>

      </ul>
    </nav>
  </div>
  <!--end::Sidebar Wrapper-->
</aside>
<!--end::Sidebar-->
