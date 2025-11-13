<?php
    include "db_connect.php";

    if (isset($_POST['add'])) {
        $name = $_POST['name'];
        $price = $_POST['price'];
        $image = $_FILES['image']['name'];
        $image_tmp = $_FILES['image']['tmp_name'];

        $sql = "INSERT INTO sanpham(name, price, image) VALUES ('$name', '$price', '$image')";
        mysqli_query($conn, $sql);

        move_uploaded_file($image_tmp, 'image/' . $image);

        header('location: product.php');
    }    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Thêm sản phẩm</title>
    <style>
        h2 {
            text-align: center;
            font-family: Arial, Helvetica, sans-serif;
            color: #333;
            margin-bottom: 20px;
        }

        form {
            width: 400px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background-color: #f9f9f9;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            font-family: Arial, sans-serif;
        }

        label {
            display: inline-block;
            width: 100px;
            margin-bottom: 10px;
            font-weight: bold;
            color: #555;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #57412B;
            color: #D5C8A0;
            cursor: pointer;
            border: none;
            font-size: 16px;
            font-weight: bold;
            border-radius: 5px;
        }

        button:hover {
            background-color: #7A5A40;
        }
    </style>
</head>
<body>
    <h2>Thêm Sản Phẩm Vào Cơ Sở Dữ Liệu</h2>
    <form action="themsanpham.php" method="post" enctype="multipart/form-data">
        <label for="name">Name: &nbsp;</label>
        <input type="text" name="name" id="name"> <br> <br>

        <label for="image">Image: &nbsp;</label>
        <input type="file" name="image" id="image"> <br> <br>

        <label for="price">Price: &nbsp;</label>
        <input type="text" name="price" id="price"> <br> <br>

        <button type="submit" name="add">Thêm Sản Phẩm</button>
    </form>
</body>
</html>