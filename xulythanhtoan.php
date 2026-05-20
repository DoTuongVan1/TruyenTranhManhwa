<?php
session_start();
include 'ketnoi.php';

// Kiểm tra giỏ hàng
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: giohang.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Nhận dữ liệu từ form ẩn của thanhtoan.php gửi qua
    $name    = mysqli_real_escape_string($conn, $_POST['name']);
    $phone   = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $total   = $_POST['total'];
    $order_date = date("Y-m-d H:i:s");
    
    // Nếu chưa đăng nhập thì để user_id là NULL hoặc giá trị hợp lệ
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : "NULL";

    $success = true;

    // Lưu từng món hàng trong giỏ vào bảng orders
    foreach ($_SESSION['cart'] as $comic_id => $quantity) {
        $sql = "INSERT INTO orders (user_id, customer_name, phone, address, comic_id, quantity, total_amount, order_date, status) 
                VALUES ($user_id, '$name', '$phone', '$address', '$comic_id', '$quantity', '$total', '$order_date', 'Chờ xử lý')";
        
        if (!$conn->query($sql)) {
            $success = false;
            echo "Lỗi SQL: " . $conn->error;
            break;
        }
    }

    if ($success) {
        unset($_SESSION['cart']); // Xóa giỏ hàng
        echo "<script>
            alert('Đặt hàng thành công! Cảm ơn Vân đã ủng hộ Team Manhwa.');
            window.location.href = 'index.php';
        </script>";
    }
}
?>