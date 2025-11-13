<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        header {
            background-color: #007bff;
            color: white;
            padding: 15px;
            text-align: center;
        }
        header nav a {
            margin: 0 15px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        header nav a:hover {
            text-decoration: underline;
        }
        .container {
            width: 90%;
            margin: 20px auto;
            padding: 20px;
        }
        footer {
            background-color: #f8f9fa;
            color: #6c757d;
            text-align: center;
            padding: 10px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
<?php 
    session_start();
    require_once 'db_connect.php';  
    // Kiểm tra nếu giỏ hàng rỗng
    if (empty($_SESSION['cart'])) {
        header('Location: index.php'); // Nếu giỏ hàng trống, chuyển hướng
        exit();
    }
    // Xử lý thanh toán
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $address = $_POST['address'];
        $phone = $_POST['phone'];
        $total = 0;
        foreach ($_SESSION['cart'] as $item) {
            $total += $item['Gia'] * $item['quantity'];
        }
        // Chèn hoá đơn vào bảng hoá đơn
        $sql = "INSERT INTO hoadon (name, email, address, phone, total) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssssi", $name, $email, $address, $phone, $total);
        $stmt->execute();
        $orderId = $stmt->insert_id; // Lấy Id hoá đơn vừa tạo
        $stmt->close();
        // Chèn chi tiết hóa đơn vào bảng chitiet_hoadon
        foreach ($_SESSION['cart'] as $masp => $item) {
            $sql = "INSERT INTO chitiet_hoadon (order_id, masp, quantity, price) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("iiid", $orderId, $masp, $item['quantity'], $item['Gia']);
            $stmt->execute();
            $stmt->close();
        }
        // Xoá giỏ hàng sau khi thanh toán thành công
        unset($_SESSION['cart']);
        // Hiển thị thông tin xác nhận
        echo "<div class='container'>";
        echo "<h2>Thanh toán thành công!</h2>";
        echo "<p>Cảm ơn bạn, $name, vì đã mua sắm tại cửa hàng của chúng tôi.</p>";
        echo "<p>Mã đơn hàng của bạn là: <strong>$orderId</strong></p>";
        echo "<p>Tổng số tiền: <strong>" . number_format($total, 0, ',', '.') . " VND</strong></p>";
        echo "<div class='continue-button'><a href='index.php'>Tiếp tục mua sắm</a></div>";
        echo "</div>";
    } else {
?>
    <header>
        <h1>Cửa hàng online</h1>
        <nav>
            <a href='index.php'>Trang chủ</a>
            <a href="sanpham.php">Sản phẩm</a>
            <a href="loaisanpham.php">Loại sản phẩm</a>
            <a href="lienhe.php">Liên hệ</a>
        </nav>
    </header>
    <div class="container">
        <h2>Thông tin thanh toán</h2>
        <form action="" method="post">
            <label for="name">Họ và tên:</label><br>
            <input type="text" id="name" name="name" required><br><br>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" required><br><br>
            <label for="address">Địa chỉ:</label><br>
            <input type="text" id="address" name="address" required><br><br>
            <label for="phone">Số điện thoại:</label><br>
            <input type="text" id="phone" name="phone" required><br><br>
            <input type="submit" value="Thanh toán">
        </form>
    </div>
<?php } ?>
<footer>
    <p>&copy; 2024 VLU. ALL rights reserved.</p>
</footer>
</body>
</html>
