<?php
if (!defined('_TI')) {
    die('Truy cap khong hop le');
}

function layout($layoutName, $data ='') {
    if (file_exists(_PATH_URL_TEMPLATES . '/layouts/' . $layoutName . '.php')) {
        require_once _PATH_URL_TEMPLATES . '/layouts/' . $layoutName . '.php';
    }
}

 use PHPMailer\PHPMailer\PHPMailer;
 use PHPMailer\PHPMailer\SMTP;
 use PHPMailer\PHPMailer\Exception;
 //hàm gửi mail
 function sendMail($emailTo, $subject, $content){

$mail = new PHPMailer(true);


try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_OFF;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'lntien111203@gmail.com';                     //SMTP username
    $mail->Password   = 'brls vcdp kpnl abco
';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('lntien111203@gmail.com','Tien');
    $mail->addAddress($emailTo);     //Add a recipient
   

    
    //Content
    $mail ->CharSet = 'UTF-8';
    $mail->isHTML(true);                                
    $mail->Body    = $content;

    $mail->SMTPOptions = array(
    'ssl' => [
        'verify_peer' => true,
        'verify_depth' => 3,
        'allow_self_signed' => true,
        
    ],
);

return $mail->send();
   
} catch (Exception $e) {
    echo "Gửi thất bại. Mailer Error: {$mail->ErrorInfo}";
}

}

// kiểm tra phương thưc post
function isPost(){
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        return true;
    }
    return false;
}

//phương thưc GEt
function isGet(){
    if($_SERVER['REQUEST_METHOD'] == 'GET'){
        return true;
    }
    return false;
}

//LỌc dữ liệu
function filterData($method = ''){
    $filterArr = [];
    if(empty($method)){
        if(isGet()){
            if(!empty($_GET)){
                foreach ($_GET as $key => $value){
                    $key = strip_tags($key);
                    if(is_array($value)){
                        $filterArr[$key] = filter_var($_GET[$key], FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);


                    }else{
                        $filterArr[$key] = filter_var($_GET[$key], FILTER_SANITIZE_SPECIAL_CHARS);

                    }

                }
            }

        }
        if(isPost()){
             if(!empty($_POST)){
                foreach ($_POST as $key => $value){
                    $key = strip_tags($key);
                    if(is_array($value)){
                        $filterArr[$key] = filter_input (INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);


                    }else{
                        $filterArr[$key] =  filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS);
                        
                    }

                }
            }

        }

    }else{
        if($method == 'get'){
            if(!empty($_GET)){
                foreach ($_GET as $key => $value){
                    $key = strip_tags($key);
                    if(is_array($value)){
                        $filterArr[$key] = filter_var($_GET[$key], FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);


                    }else{
                        $filterArr[$key] = filter_var($_GET[$key], FILTER_SANITIZE_SPECIAL_CHARS);

                    }

                }
            }



        }else if($method == 'post'){
            if(!empty($_POST)){
                foreach ($_POST as $key => $value){
                    $key = strip_tags($key);
                    if(is_array($value)){
                        $filterArr[$key] = filter_input (INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS, FILTER_REQUIRE_ARRAY);


                    }else{
                        $filterArr[$key] =  filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS);
                        
                    }

                }
            }


        }
    }
    return $filterArr;

}

// validate email
function validateEmail($email){
    if(!empty($email)){
        $checkEmail = filter_var($email, FILTER_VALIDATE_EMAIL);
    }
    return $checkEmail;
}

// validate int
function validateInt($number){
     if(!empty($number)){
        $checkNumber = filter_var($number, FILTER_VALIDATE_INT);
    }
    return $checkNumber;

}

// validate phone 0123456789

function isPhone($phone){
    $phoneFirst = false;
    if($phone[0] == '0'){
        $phoneFirst = true;
        $phone = substr($phone, 1);
      

    }
    $checkPhone = false;
    if(validateInt($phone)){
        $checkPhone = true;

    }

    if($phoneFirst & $checkPhone){
        return true;
    }

    return false;

}

// thông báo lỗi
function getMsg($msg, $type = 'success'){
    echo '<div class="announce-message alert alert-' . $type . '"> ';
    echo $msg;
    echo '</div>';
    
}

// hieenr thi loi

function formError($errors, $fielName){
    return (!empty($errors[$fielName])) ? '<div class = "errors">'. reset($errors[$fielName]).'</div>' : false;
}

// Hàm hiển thị lại giá trị cũ sau khi submit lỗi
function oldData($oldData, $fieldName){
    return (!empty($oldData) && !empty($oldData[$fieldName])) ? $oldData[$fieldName] : '';
}


// Hàm chuyển hướng
function redirect($path, $pathFul = false){
    if($pathFul){
        header("Location: $path");
        exit();
    }else{
        $url = _HOST_URL . $path;
        header("Location: $url");
        exit();

    }
}

// checklogin
function isLogin(){
    $checkLogin = false;
    $tokenLogin  = getSession('token_login');
    $checkToken = getOne("SELECT * FROM token_login WHERE token = '$tokenLogin'");
    if(!empty($checkToken)){
        $checkLogin = true;
    }else{
      removeSession('token_login');

    }
    return $checkLogin;
}


function firstRaw($sql, $params = []) {
    global $conn; // dùng kết nối PDO có sẵn
    $stmt = $conn->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Hàm lấy danh sách dữ liệu thuần (raw SQL)
function getRaw($sql)
{
    global $conn;

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    return false;
}

function setFlashData($key, $value) {
    $_SESSION[$key] = $value;
}
function getFlashData($key) {
    if (isset($_SESSION[$key])) {
        $value = $_SESSION[$key];
        unset($_SESSION[$key]);
        return $value;
    }
    return null;
}

if (!function_exists('base_path')) {
    function base_path($path = '') {
        return __DIR__ . '/../' . ltrim($path, '/');
    }
}

