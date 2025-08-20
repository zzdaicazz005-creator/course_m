<?php
if(!defined('_TI')){
    die('Truy cap khong hop le');

}
// truy vấn nhieu dong dữ liệu
function getAll($sql){
    global $conn;
    $stm = $conn->prepare($sql);
    $stm->execute();
    $result = $stm->fetchAll(PDO::FETCH_ASSOC); // key chính là tên cột // Lấy ra 1 dòng dữ liệu
    return $result;
}


// Dem so dong tra ve
function getRows($sql){
    global $conn;
    $stm = $conn->prepare($sql);
    $stm->execute();
    return  $stm -> rowCount();
}


// Truy vấn 1 dòng dữ liệu
function getOne($sql){
    global $conn;
    $stm = $conn -> prepare($sql);
    $stm -> execute();
    $result = $stm -> fetch(PDO::FETCH_ASSOC); // key chính là tên cột // Lấy ra 1 dòng dữ liệu
    return $result;

}

// Insert dữ liệu
function insert($table, $data) {
    global $conn;

    $keys = array_keys($data);
    $cot = implode(',', $keys);
    $place = ':' . implode(', :', $keys);

    $sql = "INSERT INTO $table ($cot) VALUES($place)"; // :name -> placeholder

    $stm = $conn->prepare($sql); // SQL Injection

    // Thực thi câu lệnh
    $rel = $stm->execute($data);

    return $rel;
}


// update dữ liệu 
function update($table, $data, $condition = '') {
    global $conn;

    $update = '';

    foreach($data as $key => $value){
        // dùng placeholder :key
        $update .= "$key = :$key,";
    }

    $update = rtrim($update, ',');

    // tạo câu SQL
    if (!empty($condition)) {
        $sql = "UPDATE $table SET $update WHERE $condition";
    } else {
        $sql = "UPDATE $table SET $update";
    }
    // chuẩn bị và thực thi câu lệnh
    $tmp = $conn->prepare($sql);
    $rel = $tmp->execute($data);
    return $rel;

}

// hàm xóa dữ liệu
function delete($table, $condition = ''){
    global $conn;
    if(!empty($condition)){
        $sql = "DELETE FROM $table WHERE $condition";

    }else {
        "DELETE FROM $table";
    }

    $stm = $conn->prepare($sql);

    $rel = $stm->execute();
    return $rel;
}

// ham lay ID du lieu moi insert
function lastID(){
    global $conn;
    return $conn -> lastInsertID();
}


// tao session flash (dung 1 lan)

function setSessionFlash($key, $value){
    $key = $key . 'Flash';

   $rel = setSession($key, $value);
   return $rel;

}

