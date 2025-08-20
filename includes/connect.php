<?php

if(!defined('_TI')){
    die('Truy cap khong hop le');

}

try {
    if (class_exists('PDO')) {
        $options = array(
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8", // hỗ trợ về Tiếng Việt
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // Đẩy lỗi vào ngoại lệ
        );

        $dsn = _DRIVER . ':host='._HOST."; dbname="._DB;
        $conn = new PDO($dsn,_USER,_PASS,$options);
    }
} catch (Exception $ex) {
    echo 'Lỗi kết nối: ' . $ex->getMessage();
}

