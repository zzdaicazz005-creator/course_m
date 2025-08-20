<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
session_start();
ob_start();// tranh th loi: header. cookie


require_once 'config.php';

require_once './includes/connect.php';

require_once './includes/database.php';
require_once './includes/session.php';

//EMAIL
require_once './includes/mailer/Exception.php';
require_once './includes/mailer/PHPMailer.php';
require_once './includes/mailer/SMTP.php';


require_once './includes/functions.php';

// $pass = 'Tien123456';
// $rel = password_hash($pass, PASSWORD_DEFAULT);


// $pass_user_input = 'Tien123456';
// $rel_2 = password_verify($pass_user_input, $rel);
// if($rel_2){
//     echo 'Mat khau khop';
// }else{
//     echo 'Mat khau khong dung';
// }



// setSessionFlash('Ti2', 'khoa hoc php');
//$rel = getSessionFlash('Ti2');
// echo $rel;
// echo '<pre>';
// print_r($_SESSION);
// echo '<pre>';


$module = _MODULES;
$action = _ACTION;

if(!empty($_GET['module'])){
    $module = $_GET['module'];
}

if(!empty($_GET['action'])){
    $action = $_GET['action'];
}

$path = 'modules/' . $module . '/' . $action . '.php';

if(!empty($path)){
    if(file_exists($path)){
    
        require_once $path;

    }else {
       require_once './modules/errors/404.php';
    }

}else {
    require_once './modules/errors/500.php';
}



