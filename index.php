<?php
    session_start();
    include "db_connect.php";

    $sql = "SELECT * FROM sanpham";
    $result = mysqli_query($conn, $sql);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $stmt = $conn->prepare("SELECT * FROM nguoidung WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
    
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            if ($user['role'] == 1) {
                header('location: admin.php');
            } else {
                header('location: user.php');
            }
            exit();
        } else {
            echo "Tên đăng nhập không chính xác";
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/8b4a88279c.js" crossorigin="anonymous"></script>
    <title>Dự Án</title>
    <link rel="stylesheet" href="test.css">
</head>
<body>
    <header>
        <img src="./images/banner.png" alt="">
    </header>
    <nav>
        <!-- Select address form -->
        <div class="container">
            <ul>
                <li><a href="#"><img src="./images/lgonay.png" alt=""></a></li>
                <li id="addressform"><a href="#">Hồ Chí Minh <i class="fa-sharp-duotone fa-solid fa-caret-down"></i></a>
                <div class="addressform">
                    <div class="addressformcreat">
                        <h2>Chọn địa chỉ nhận hàng <span id="addressclose">X</span></h2>
                        <form action="">
                            <p>Địa chỉ đang chọn: <strong>Hồ Chí Minh</strong></p>
                            <p>Vui lòng chọn chính xác địa điểm nhận hàng</p>
                            <select name="">
                                <option value="#">--Chọn Tỉnh/TP</option>
                                <option value="">Hồ Chí Minh</option>
                                <option value="">Hà Nội</option>
                                <option value="">Đà Nẵng</option>
                                <option value="">An Giang</option>
                                <option value="">Bà Rịa - Vũng Tàu</option>
                                <option value="">Bắc Giang</option>

                            </select>

                            <select name="">
                                <option value="#">--Chọn Quận/Huyện</option>
                                <option value="#">Hồ Chí Minh</option>
                            </select>

                            <select name="">
                                <option value="#">--Chọn Phường/Xã</option>
                                <option value="">Hồ CHí Minh</option>
                            </select>

                            <input type="text" placeholder="Số nhà, tên đường">
                            <button>Xác nhận</button>
                        </form>
                    </div>
                </div>
                </li>
                <li><input type="text" placeholder="Bạn tìm gì..."><i class="fa-solid fa-magnifying-glass" style="cursor: pointer;"></i></li>
                <li><a href="#" id="buttonlogin"><button><i class="fa-regular fa-user"></i> Đăng nhập</button></a></li>
                <li><a href="#" onclick="openCart()"><button id="cart"><i class="fa-solid fa-cart-shopping"></i> Giỏ hàng</button></a></li>
                <li><a href="#" onclick="openSP()"><button id="support"><i class="fa-solid fa-circle-info"></i> Hỗ trợ</button></a></li>
            </ul>
        </div>
    </nav>

    <!-- sign in box -->
    <nav class="loginbox" style="display: none;">
        <div class="container">
            <form action="index.php" method="post" id="loginform">
                <div class="loginboxcreate">
                    <h2 style="text-align: center;">Thông tin đăng nhập<span id="loginclose">X</span></h2>
                        <div class="logincreatecenter"  style="text-align: center; justify-content: center; align-items: center;;">
                                <div class="inputbox">
                                    <h3>Đăng Nhập</h3>
                                    <label for="">Tài Khoản:</label>
                                    <input name="username" type="text" required="required" placeholder="Nhập tài khoản">
                                </div>

                                <div class="inputbox">
                                    <label for="">Mật Khẩu:</label>
                                    <input name="password" type="password" required="required" placeholder="Nhập mật khẩu">
                                </div>

                                <div class="links">
                                    <a href="#" id="forgotpasswordclick">Quên Mật Khẩu</a>
                                    <a href="#" id="signupclick">Đăng Kí</a>
                                </div>

                                <button id="buttonconfirm">Đăng nhập</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </nav>

    <!-- Sign up box -->
    <section class="signup" style="display: none;">
        <div class="container">
            <form action="dangki.php" method="post" id="signupform">
                <div class="signupformcrate">
                    <h2><span id="turnbacksignupform">&#60;</span>Thông tin đăng kí <span id="signupclose">X</span></h2>
                    <div class="signupformbox">
                        <div class="signupboxcenter">
                            <table>
                                <tr>
                                    <td><label for="username">Tài Khoản:</label></td>
                                    <td><input type="text" required="required" name="username" class="inputsignupbox" placeholder="Nhập tài khoản để đăng kí"></td>
                                </tr>
                                
                                <tr>
                                    <td><label for="firstname">Họ:</label></td>
                                    <td><input type="text" required="required" name="firstname" class="inputsignupbox" placeholder="Nhập họ"></td>
                                </tr>

                                <tr>
                                    <td><label for="lastname">Tên:</label></td>
                                    <td><input type="text" required="required" name="lastname" class="inputsignupbox" placeholder="Nhập tên"></td>
                                </tr>

                                <tr>
                                    <td><label for="email">Email:</label></td>
                                    <td><input type="email" required="required" name="Email" placeholder="Nhập email" class="inputsignupbox" style="text-overflow: ellipsis;"></td>
                                </tr>

                                <tr>
                                    <td><label for="Number">Số điện thoại:</label></td>
                                    <td><input type="number" name="SoDienThoai" required="required" placeholder="Nhập số điện thoại" class="inputsignupbox"></td>
                                </tr>
                                
                                <tr>
                                    <td><label for="birthday">Sinh Nhật:</label></td>
                                    <td><input type="date" class="inputsignupbox" name="birthday" style="width: 173px; height: 19px;"></td>
                                </tr>
                                
                                <tr>
                                    <td><label for="password">Mật Khẩu:</label></td>
                                    <td><input type="password" required="required" name="MatKhau" class="inputsignupbox" placeholder="Nhập mật khẩu"></td>
                                </tr>
    
                                <tr>
                                    <td><label for="confirm_password">Xác Nhận Mật Khẩu:</label></td>
                                    <td><input type="password" required="required" class="inputsignupbox" placeholder="Xác nhận mật khẩu" style="text-overflow: ellipsis;"></td>
                                </tr>
                            </table>
    
                            <div class="buttonsignup">
                                <button type="submit">Xác nhận</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>

    <!-- Forgot Password Form -->
    <section class="forgotpassword" style="display: none;">
        <div class="container">
            <form action="" id="forgotpasswordform">
                <div class="forgotpasswordbox">
                    <h2><span id="turnbackforgogtpasswordform">&#60;</span> Quên mật khẩu <span id="closeforgotpassword">X</span></h2>
                    <div class="forgotpasswordcenter">
                        <p>Vui lòng nhập email đã đăng ký</p>
                        <input type="email";type="Number" readonly="required" placeholder="Nhập email của bạn" class="inputsignupbox"> <!-- class ở dòng này lấy margin của input sign up box -->
                        <button id="resetpasswordbtn">Đặt lại mật khẩu</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
    
    <!-- "Hỗ trợ" button -->
    <section class="supportbutton">
        <div class="container">
            <div class="supportcreate" id="mysupport">
                <a href="#" class="closesp" onclick="closeSP()">&times;</a>
                <a href="#">CSKH</a>
                <a href="#">Góp ý - Hỗ trợ</a>
                <a href="#">About us</a>
            </div>
        </div>
    </section>

    <!-- Shopping Cart -->
    <section class="shoppingcart" id="shoppingcart">
        <div class="container">
            <div class="shoppingcartcreate" id="mycart">
                <h2>Giỏ hàng <span onclick="closeCart()">&times;</span></h2>
                <table id="cart-inside">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Giá</th>
                            <th>SL</th>
                            <th>Tổng</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody id="tbody">
                        <!-- Nội dung here -->
                    </tbody>
                </table>
                <div class="cart-total">
                    <p>Tổng cộng: <span id="total-amount">0đ</span></p>
                    <button>Thanh Toán</button>
                </div>
            </div>
        </div>
    </section>
    <!-- MenuBar -->
    <section class="menubar">
        <div class="container">
            <div class="menubarcreat">
                <ul>
                    <li><a href=""><i class="fas fa-mobile-alt"></i> Điện thoại</a></li>
                    <li><a href=""><i class="fa-solid fa-laptop"></i> Laptop</a></li>
                    <li><a href=""><i class="fa-solid fa-headphones"></i> Phụ kiện <i style="font-size: 12px;" class="fa-solid fa-chevron-down"></i></a>
                    <div class="shopmenu">
                        <ul>
                            <li><a href="#">Sạc dự phòng</a></li>
                            <li><a href="#">Ốp điện thoại</a></li>
                            <li><a href="#">Dây sạc, cáp sạc</a></li>
                            <li><a href="#">Phụ kiện máy tính</a></li>
                            <li><a href="#">Loa</a></li>
                            <li><a href="#">Micro</a></li>
                            <li><a href="#">Tai nghe</a></li>
                            <li><a href="#">Camera</a></li>
                            <li><a href="#">Miếng dán</a></li>
                        </ul>
                    </div>
                    </li>
                    <li><a href=""><i class="fa-brands fa-watchman-monitoring"></i> Smartwatch</a></li>
                    <li><a href=""><i class="fa-regular fa-clock"></i> Đồng hồ</a></li>
                    <li><a href=""><i class="fa-solid fa-tablet-screen-button"></i> Tablet</a></li>
                    <li><a href=""><i class="fa-solid fa-recycle"></i> Máy cũ, Thu cũ <i style="font-size: 12px;" class="fa-solid fa-chevron-down"></i></a>
                    <div class="shopmenu">
                        <ul>
                            <li><a href="#">Máy cũ giá rẻ</a></li>
                            <li><a href="#">Thu cũ đổi mới</a></li>
                        </ul>
                    </div>
                    </li>
                    <li><a href=""><i class="fa-solid fa-desktop"></i> PC, Máy in <i style="font-size: 12px;" class="fa-solid fa-chevron-down"></i></a>
                    <div class="shopmenu">
                        <ul>
                            <li><a href="#">Máy tính để bàn</a></li>
                            <li><a href="#">Màn hình máy tính</a></li>
                            <li><a href="#">Máy chơi game</a></li>
                            <li><a href="#">Phần mềm</a></li>
                            <li><a href="#">Mực in</a></li>
                            <li><a href="#">Máy in</a></li>
                        </ul>
                    </div>
                    </li>
                    <li><a href=""><i class="fa-solid fa-sim-card"></i> Sim, thẻ cào</a></li>
                    <li><a href=""><i class="fa-regular fa-file"></i> Dịch vụ tiện ích <i style="font-size: 12px;" class="fa-solid fa-chevron-down"></i></a>
                    <div class="shopmenu">
                        <ul>
                            <h4>Thanh toán hoá đơn</h4>
                            <li><a href="#">Đóng tiền điện</a></li>
                            <li><a href="#">Đóng tiền nước</a></li>
                            <li><a href="#">Đóng tiền Internet</a></li>
                            <li><a href="#">Vé tàu, vé xe</a></li>
                        </ul>

                        <ul>
                            <h4>Tài chính, bảo hiểm</h4>
                            <li><a href="#">Đóng tiền bảo hiểm</a></li>
                            <li><a href="#">Mua bảo hiểm xe</a></li>
                        </ul>

                        <ul>
                            <h4>Dịch vụ viễn thông</h4>
                            <li><a href="#">Mua gói  data 4G</a></li>
                            <li><a href="#">Thẻ cào game</a></li>
                            <li><a href="#">Thẻ cào điện thoại</a></li>
                            <li><a href="#">Nạp tiền trả sau</a></li>
                        </ul>
                    </div>
                    </li>
                </ul>
            </div>
        </div> 
    </section>
        <div class="silder">
            <div class="container">
                <div class="slider-content">
                    <div class="slider-content-left">
                        <div class="slider-content-left-top-container">
                            <div class="slider-content-left-top">
                                <a href="#"><img src="./images/oppoa3x.jpg" alt=""></a>
                                <a href="#"><img src="./images/ip12.png" alt=""></a>
                                <a href="#"><img src="./images/tainghe.jpg" alt=""></a>
                                <a href="#"><img src="./images/Laptop.jpg" alt=""></a>
                                <a href="#"><img src="./images/dogho.jpg" alt=""></a>
                            </div>
        
                            <div class="slider-content-left-top-btn">
                                <i class="fas fa-chevron-left"></i>
                                <i class="fas fa-chevron-right"></i>
                            </div>  
                        </div>

                        <div class="slider-content-left-bottom">
                            <li class="active">Đồng hồ EYKI</li>
                            <li>Laptop HP Pavilion</li>
                            <li>Tai nghe Havit</li>
                            <li>Iphone 12</li>
                            <li>Oppo A3X</li>
                        </div>
                    </div>
                    <div class="slider-content-right">
                        <div class="smallimg"><li><a href="#"><img src="./images/new1.png" alt=""></a></li></div>
                        <div class="smallimg"><li><a href="#"><img src="./images/new2.png" alt=""></a></li></div>
                        <div class="smallimg"><li><a href="#"><img src="./images/new3.png" alt=""></a></li></div>
                        <div class="smallimg"><li><a href="#"><img src="./images/new4.png" alt=""></a></li></div>
                    </div>
                </div>
            </div>
        </div>

    <section class="banner-1">
        <div class="container">
            <img src="./images/sale.png" alt="" style="width: 1170px;">
        </div>
    </section>

<!-- product sale -->
    <section class="slider-product-sale">
        <div class="container">
            <div class="slider-product-sale-content">
                <div class="slider-product-sale-content-title">
                    <h2>Săn sale mỗi ngày nha các tình iu</h2>
                </div>
                <div class="slider-product-sale-content-container">
                    <div class="slider-product-sale-content-items-out">
                        <!-- items1 (5 sản phẩm trên) -->
                        <div class="slider-product-sale-content-items">

                                <!-- product1 -->
                                <div class="slider-product-sale-content-item">
                                    <img src="./images/product1.jpeg" alt="">
                                    <div class="silder-product-sale-content-item-text">
                                        <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                        <li>Chuột không dây Rapoo M20 Plus</li>
                                        <li>160.000<sup><u>đ</u></sup></li>
                                        <li><a href="#">200.000<sup><u>đ</u></sup></a> <span>-20%</span></li>
                                        <li>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </li>
                                        <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                        <li><a href="#">Mua hàng</a></li>
                                    </div>
                                </div>
                                <!-- product2 -->
                                <div class="slider-product-sale-content-item">
                                    <img src="./images/product2.jpg" alt="">
                                    <div class="silder-product-sale-content-item-text">
                                        <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                        <li>Vivo V30e 5G 8GB/256GB</li>
                                        <li>8.490.000<sup><u>đ</u></sup></li>
                                        <li><a href="#">9.490.000<sup><u>đ</u></sup></a> <span>-10%</span></li>
                                        <li>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </li>
                                        <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                        <li><a href="#">Mua hàng</a></li>
                                    </div>
                                </div>
                                <!-- product3 -->
                                <div class="slider-product-sale-content-item">
                                    <img src="./images/product3.jpg" alt="">
                                    <div class="silder-product-sale-content-item-text">
                                        <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                        <li>ELIO Nắng Xuân 28 mm Nữ EL041-01</li>
                                        <li>290.000<sup><u>đ</u></sup></li>
                                        <li><a href="#">890.000<sup><u>đ</u></sup></a> <span>-67%</span></li>
                                        <li>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </li>
                                        <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                        <li><a href="#">Mua hàng</a></li>
                                    </div>
                                </div>
                                <!-- product4 -->
                                <div class="slider-product-sale-content-item">
                                    <img src="./images/product4.jpg" alt="">
                                    <div class="silder-product-sale-content-item-text">
                                        <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                        <li>Camera IP 360 Độ 2MP TP-Link Tapo C200C</li>
                                        <li>390.000<sup><u>đ</u></sup></li>
                                        <li><a href="#">490.000<sup><u>đ</u></sup></a> <span>-20%</span></li>
                                        <li>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </li>
                                        <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                        <li><a href="#">Mua hàng</a></li>
                                    </div>
                                </div>
                                <!-- product5 -->
                                <div class="slider-product-sale-content-item">
                                    <img src="./images/product5.jpg" alt="">
                                    <div class="silder-product-sale-content-item-text">
                                        <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                        <li>Loa Bluetooth AVA+ Go Z09</li>
                                        <li>90.000<sup><u>đ</u></sup></li>
                                        <li><a href="#">190.000<sup><u>đ</u></sup></a> <span>-52%</span></li>
                                        <li>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </li>
                                        <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                        <li><a href="#">Mua hàng</a></li>
                                    </div>
                                </div>
                        </div>

                        <!-- items2 (5 sản phẩm dưới)-->
                        <div class="slider-product-sale-content-items">
                                <div class="slider-product-sale-content-item">
                                    <img src="./images/iphone-16.jpg" alt="">
                                    <div class="silder-product-sale-content-item-text">
                                        <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                        <li>Iphone 16 Pro Max 256GB/1TB</li>
                                        <li>33.300.000<sup><u>đ</u></sup></li>
                                        <li><a href="#">37 .000.000<sup><u>đ</u></sup></a> <span>-10%</span></li>
                                        <li>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </li>
                                        <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                        <li><a href="#">Mua hàng</a></li>
                                    </div>
                                </div>
                                <div class="slider-product-sale-content-item">
                                    <img src="./images/product7.jpg" alt="">
                                    <div class="silder-product-sale-content-item-text">
                                        <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                        <li>Camera IP Ngoài Trời 360 Độ 5MP 365 Selection OC2</li>
                                        <li>990.000<sup><u>đ</u></sup></li>
                                        <li><a href="#">1.300.000<sup><u>đ</u></sup></a> <span>-23%</span></li>
                                        <li>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </li>
                                        <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                        <li><a href="#">Mua hàng</a></li>
                                    </div>
                                </div>
                                <div class="slider-product-sale-content-item">
                                    <img src="./images/product8.jpg" alt="">
                                    <div class="silder-product-sale-content-item-text">
                                        <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                        <li>Xiaomi 14T 5G 128GB/256GB</li>
                                        <li>11.990.000<sup><u>đ</u></sup></li>
                                        <li><a href="#">12.990.000<sup><u>đ</u></sup></a> <span>-7%</span></li>
                                        <li>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </li>
                                        <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                        <li><a href="#">Mua hàng</a></li>
                                    </div>
                                </div>
                                <div class="slider-product-sale-content-item">
                                    <img src="./images/product9.jpg" alt="">
                                    <div class="silder-product-sale-content-item-text">
                                        <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                        <li>Samsung Galaxy M35 5G 8Gb/256GB</li>
                                        <li>8.790.000<sup><u>đ</u></sup></li>
                                        <li><a href="#">10.987.500<sup><u>đ</u></sup></a> <span>-20%</span></li>
                                        <li>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </li>
                                        <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                        <li><a href="#">Mua hàng</a></li>
                                    </div>
                                </div>
                                <div class="slider-product-sale-content-item">
                                    <img src="./images/product10.jpg" alt="">
                                    <div class="silder-product-sale-content-item-text">
                                        <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                        <li>Đồng hồ thông minh BeFit B3s 44mm</li>
                                        <li>790.000<sup><u>đ</u></sup></li>
                                        <li><a href="#">990.000<sup><u>đ</u></sup></a> <span>-20%</span></li>
                                        <li>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                        </li>
                                        <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                        <li><a href="#">Mua hàng</a></li>
                                    </div>
                                </div>
                        </div>
                        
                        <!-- items3 -->
                        <div class="slider-product-sale-content-items">
                            <div class="slider-product-sale-content-item">
                                <img src="./images/product11.jpg" alt="">
                                <div class="silder-product-sale-content-item-text">
                                    <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                    <li>Chuột Bluetooth Silent Ugreen MU006</li>
                                    <li>280.000<sup><u>đ</u></sup></li>
                                    <li><a href="#">350.000<sup><u>đ</u></sup></a> <span>-20%</span></li>
                                    <li>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </li>
                                    <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                    <li><a href="#">Mua hàng</a></li>
                                </div>
                            </div>
                            <div class="slider-product-sale-content-item">
                                <img src="./images/product12.jpg" alt="">
                                <div class="silder-product-sale-content-item-text">
                                    <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                    <li>Router Wifi Chuẩn N Linksys E1700</li>
                                    <li>595.000<sup><u>đ</u></sup></li>
                                    <li><a href="#">1.190.000<sup><u>đ</u></sup></a> <span>-50%</span></li>
                                    <li>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </li>
                                    <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                    <li><a href="#">Mua hàng</a></li>
                                </div>
                            </div>
                            <div class="slider-product-sale-content-item">
                                <img src="./images/product13.jpg" alt="">
                                <div class="silder-product-sale-content-item-text">
                                    <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                    <li>Máy in phun màu Canon PIXMA G1020</li>
                                    <li>2.790.000<sup><u>đ</u></sup></li>
                                    <li><a href="#">3.590.000<sup><u>đ</u></sup></a> <span>-22%</span></li>
                                    <li>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </li>
                                    <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                    <li><a href="#">Mua hàng</a></li>
                                </div>
                            </div>
                            <div class="slider-product-sale-content-item">
                                <img src="./images/product14.jpg" alt="">
                                <div class="silder-product-sale-content-item-text">
                                    <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                    <li>Acer Gaming 23.8 inch Full HD KG240Y M5</li>
                                    <li>2.990.000<sup><u>đ</u></sup></li>
                                    <li><a href="#">3.290.500<sup><u>đ</u></sup></a> <span>-9%</span></li>
                                    <li>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </li>
                                    <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                    <li><a href="#">Mua hàng</a></li>
                                </div>
                            </div>
                            <div class="slider-product-sale-content-item">
                                <img src="./images/product15.jpg" alt="">
                                <div class="silder-product-sale-content-item-text">
                                    <li><img src="./images/saletag.png" alt=""><p>Đặt trước ưu đãi</p></li>
                                    <li>Camera trông trẻ 3MP 365 Selection PB1</li>
                                    <li>1.190.000<sup><u>đ</u></sup></li>
                                    <li><a href="#">1.390.000<sup><u>đ</u></sup></a> <span>-14%</span></li>
                                    <li>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </li>
                                    <li><a href="#"><img src="./images/flash-sale.png" alt=""></a> <a href="#"><span>Còn 5/5 suất</span></a></li>
                                    <li><a href="#">Mua hàng</a></li>
                                </div>
                            </div>
                        </div>

                        <!-- mũi tên -->
                        <div class="slider-product-one-content-btn">
                            <i class="fa fa-chevron-left fa-chevron-left-end"></i>
                            <i class="fa fa-chevron-right fa-chevron-right-end"></i>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Banner sale discount-->
    <section class="banner-sale-discount">
        <div class="container">
            <div class="banner-sale-discount-title">
                <h3 style="font-size: 24px; margin-top: 30px; padding: 20px;">Gian hàng ưu đãi</h3>
            </div>
            <div class="banner-sale-discount-code">
                <a href="#"><img src="./images/ds1.jpg" alt=""></a>
                <a href="#"><img src="./images/ds2.png" alt=""></a>
                <a href="#"><img src="./images/ds3.jpg" alt=""></a>
                <a href="#"><img src="./images/ds4.png" alt=""></a>
            </div>
        </div>
    </section>

    <!-- Phone Gallery -->
    <section class="productgallery-one">
        <div class="container">
            <div class="productgallery-one-content">
                <div class="productgallery-one-content-title">
                    <h2>ĐIỆN THOẠI NỔI BẬT TRONG NĂM</h2>
                    <ul>
                        <li><a href="#">Iphone 16 Pro Max</a></li>
                        <li><a href="#">Samsung Galaxy Z Fold6 5G</a></li>
                        <li><a href="#">Xem tất cả</a></li>
                    </ul>
                </div>
                <div class="productgallery-one-content-phone">
                    <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                $itemImage = $row['image'];
                                $itemID = $row['id'];
                                $itemPrice = $row['price'];
                                $itemName = $row['name'];

                                echo "<div class='productgallery-one-content-phone-item'>";
                                echo "<img src='images/" . htmlspecialchars($itemImage) . "' alt='" . htmlspecialchars($itemName) . "'>";
                                echo "<div class='productgallery-one-content-phone-item-text'>";
                                echo "<ul>";
                                echo "<li><strong>" . htmlspecialchars($itemName) . "</strong></li>";
                                echo "<li>Giá: " . number_format($itemPrice, 0, ',', '.') . " VND</li>";
                                echo "<li><a href='#'>Xem chi tiết</a></li>";
                                echo "<li><button class = 'btnadd'  onclick='addtocart(\"" . $itemID . "\", \"" . addslashes($itemName) . "\", ".$itemPrice . ", \"images/" . htmlspecialchars($itemImage) . "\")'>Thêm vào giỏ hàng</button></li>";
                                echo "</ul>";
                                echo "</div>";
                                echo "</div>"; 
                            }
                        } else {
                            echo "<p>Không có sản phẩm nào trong danh mục này.</p>";
                        }
                    ?>
                </div>
            </div>
        </div>
    </section>
    <div class="footer">
        <div class="childaa">
            <h3>Tổng đài hỗ trợ</h3>
            <p>Gọi mua: <a href="#" style="font-weight: bold; color: #2F80ED;">1900 232 460</a> (8:00 - 21:30)</p>
            <p>Khiếu nại: <a href="#" style="font-weight: bold; color: #2F80ED">1800.1062</a> (8:00 - 21:30)</p>
            <p>Bảo hành: <a href="#" style="font-weight: bold; color: #2F80ED"> 1900 232 464</a>(8:00 - 21:30)</p>
        </div>
        <div class="childaa">
            <h3>Về công ty</h3>
            <p><a href="https://mwg.vn" target="_blank" class="title">Giới thiêu công ty (MWG.vn)</a></p>
            <p><a href="https://vieclam.thegioididong.com/" target="_blank" class="title">Tuyển dụng</a></p>
            <p><a href="https://www.thegioididong.com/lien-he" target="_blank" class="title">Gửi góp ý, khiếu nại</a></p>
            <p><a href="https://www.thegioididong.com/he-thong-sieu-thi-the-gioi-di-dong" target="_blank" class="title">Tìm siêu thị(2.965 shop)</a></p>
        </div>
        <div class="childaa">
            <h3>Thông tin khác</h3>
            <p><a href="#" class="title">Tích điểm Quả tặng VIP</a></p>
            <p><a href="#" class="title">Lịch sử mua hàng</a></p>
            <p><a href="#" class="title">DV vệ sinh máy lạnh</a></p>
            <p><a href="#" class="title">Tìm hiểu về mua trả góp</a></p>
            <p><a href="#" class="title">Chính sách bảo hành</a></p>
            <div class="xemthem">
                <a href="#" id="btnlist">Xem thêm <i class="fa-solid fa-angle-down"></i></a>
                <ul class="xemthemlist" style="display: none;">
                    <li class="item"><a href="#">Chính sách đổi trả</a></li>
                    <li class="item"><a href="#">Giao hàng & Thanh toán</a></li>
                    <li class="item"><a href="#">Hướng dẩn mua online</a></li>
                    <li class="item"><a href="#">Bán hàng doanh nghiệp</a></li>
                    <li class="item"><a href="#">Phiếu mua hàng</a></li>
                    <li class="item"><a href="#">In hoá đơn điện tử</a></li>
                    <li class="item"><a href="#">Quy chế hoạt động</a></li>
                    <li class="item"><a href="#">Chính sách xử lý dữ liệu cá nhân</a></li>
                    <li class="item"><a href="#">Nội quy cửa hàng</a></li>
                    <li class="item"><a href="#">Chất lượng phục vụ</a></li>
                    <li class="item"><a href="#">Cảnh báo giả mạo</a></li>
                    <li class="item"><a href="#">Chính sách khui hộp sản phẩm Apple</a></li>
                    <li class="item"><a href="#">Hợp tác bán hàng</a></li>
                    <li class="item"><a href="#">Tư vấn chọn mua</a></li>
                    <li class="item"><a href="#">24h công nghệ</a></li>
                    <li class="item"><a href="#">Hỏi đáp</a></li>
                </ul>
            </div>
        </div>
    </div>
    <script src="test.js"></script>
<footer>
    <p>&copy; 2024 VLU. ALL rights reserved.</p>
</footer>
</body>
</html>