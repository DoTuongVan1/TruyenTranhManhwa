<?php
session_start();
include 'ketnoi.php';

// 1. Kiểm tra đăng nhập thông qua biến id_user đã tạo ở file dangnhap.php
if (!isset($_SESSION['id_user'])) { 
    echo "<script>
        alert('Bạn cần đăng nhập để có thể thêm truyện vào giỏ hàng!');
        window.location.href = 'dangnhap.php';
    </script>";
    exit();
}

// 2. Xử lý thêm vào giỏ hàng
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    // Lấy số lượng từ trang chitiet (nếu có), mặc định là 1
    $qty = isset($_GET['qty']) ? intval($_GET['qty']) : 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    // Nếu truyện đã có trong giỏ thì cộng thêm số lượng, chưa có thì tạo mới
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
}

// 3. Chuyển hướng người dùng
if (isset($_GET['redirect']) && $_GET['redirect'] == 'giohang') {
    // Nếu là nút "Mua ngay"
    header("Location: giohang.php");
} elseif (isset($_SERVER['HTTP_REFERER'])) {
    // Nếu là nút "Thêm vào giỏ", quay lại trang cũ (chitiet.php)
    echo "<script>
        alert('Đã thêm sản phẩm vào giỏ hàng!');
        window.location.href = '" . $_SERVER['HTTP_REFERER'] . "';
    </script>";
} else {
    header("Location: index.php");
}
exit();
?>