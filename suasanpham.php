<?php 
    include "db_connect.php";

    if (isset($_GET['tid'])) {
        $tid = $_GET['tid'];
    }

    $sql = "SELECT * FROM sanpham WHERE id = '$tid'";

    $query = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($query);

    if (isset($_POST['update'])) {
        $name = mysqli_real_escape_string($conn, $_POST['name']);
        $price = mysqli_real_escape_string($conn, $_POST['price']);
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $image = $_FILES['image']['name'];
            $image_tmp = $_FILES['image']['tmp_name'];
            move_uploaded_file($image_tmp, 'image/' . $image);
        } else {
            $image = $row['image'];
        }

        $sql = "UPDATE sanpham SET name = '$name', image = '$image', price = '$price' WHERE id = '$tid' ";

        mysqli_query($conn, $sql);

        header('location: product.php');
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sửa Sản Phẩm</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            margin-right: 20px;
        }

        form {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 30px;
            max-width: 600px;
            width: 100%;
        }

        label {
            font-size: 16px;
            color: #333;
            margin-bottom: 8px;
            display: block;
        }
        
        .img {
            border-radius: 5px;
            margin-bottom: 10px;
        }

        button {
            padding: 12px 20px;
            background-color: #57412B;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #7A5A40;
        }
    </style>
</head>
<body>
    <h1>Sửa Sản Phẩm</h1>
    <form method="post" enctype="multipart/form-data">
        <label for="name">Name: &nbsp;</label>
        <input type="text" name="name" id="name" value="<?php echo $row['name'] ?>"> <br> <br>

        <label for="image">Image: &nbsp;</label>
        <span><img src="./images/<?php echo $row['image'] ?>" alt="" width="100px" height="100px"></span>
        <input type="file" name="image" id="image" value="<?php echo $row['image'] ?>"> <br> <br>

        <label for="price">Price: &nbsp;</label>
        <input type="text" name="price" id="price" value="<?php echo $row['price'] ?>"> <br> <br>

        <button type="submit" name="update">Cập Nhật Sản Phẩm</button>
    </form>
</body>
</html>