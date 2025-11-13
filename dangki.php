<?php
    include "db_connect.php";
    
    if ($conn -> connect_error) {
        die("Kết nối thất bai: " . $conn -> connect_error);
    }

    $user = $_POST['username'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $birthday = $_POST['birthday'];
    $email = $_POST['Email'];
    $pass = $_POST['MatKhau'];
    $sdt = $_POST['SoDienThoai'];

    $mahoa = password_hash($pass, PASSWORD_DEFAULT);

    $sql = "INSERT INTO nguoidung(username, firstname, lastname, birthday, Email, password, SoDienThoai) VALUES ('$user', '$firstname', '$lastname', '$birthday', '$email', '$mahoa', '$sdt')";

    if ($conn -> query($sql) === TRUE) {
        echo "Đăng ký thành công!";
    } else {
        echo "Lỗi " . $sql . "<br>" . $conn -> error;
    }
?>