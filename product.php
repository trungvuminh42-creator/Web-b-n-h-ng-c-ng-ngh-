<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản Lý Sản Phẩm</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }

        img {
            width: 100px;
            height: 100px;
        }

        .btnadd {
            display: inline-block;
            margin: 20px 0;
            padding: 10px 20px;
            background-color: #57412B;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            text-align: center;
        }

        .btnadd:hover {
            background-color: #7A5A40;
        }

        h2 {
            text-align: center;
        }
    </style>
</head>
<body>
    <h2>Quản Lý Sản Phẩm</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Tên</th>
                <th>Giá</th>
                <th>Hình Ảnh</th>
                <th>Xoá sản phẩm</th>
                <th>Sửa sản phẩm</th>
            </tr>
        </thead>

        <tbody>
            <?php
                include "db_connect.php";

                $sql = "SELECT * FROM sanpham";
                $result = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_array($result)) {
            ?>
                <tr>
                    <td><?php echo $row['id'] ?></td>
                    <td><?php echo $row['name'] ?></td>
                    <td><?php echo $row['price'] ?></td>
                    <td><img src="images/<?php echo $row['image'] ?>" alt="<?php echo $row['name'];?>"></td>
                    <td><span><a href="xoasanpham.php?tid=<?php echo $row['id']; ?>">Xoá</a></span>
                    <td><span><a href="suasanpham.php?tid=<?php echo $row['id']; ?>">Sửa</a></span></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    <div><a class="btnadd" href="themsanpham.php">Thêm</a></div>
</body>
</html>