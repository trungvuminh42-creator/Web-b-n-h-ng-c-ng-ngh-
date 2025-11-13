<?php 
    include 'db_connect.php';

    $tid = $_GET['tid'];
    echo $tid;

    $sql = "DELETE FROM sanpham WHERE id='$tid' ";

    $image_sql = "SELECT * FROM sanpham WHERE id='$tid'";

    $image_result = mysqli_query($conn, $image_sql);

    $image_row = mysqli_fetch_assoc($image_result);

    unlink('image/'. $image_row['image']);

    mysqli_query($conn, $sql);

    header('location: product.php');
?>