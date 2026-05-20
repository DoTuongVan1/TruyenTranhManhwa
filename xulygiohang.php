<?php
session_start();
include 'ketnoi.php';

// 1. Kiểm tra đăng nhập: Phải đăng nhập mới được thanh toán
if (!isset($_SESSION['id_user'])) {
    echo "<script>
        alert('Vui lòng đăng nhập để thực hiện thanh toán!');
        window.location.href='dangnhap.php';
    </script>";
    exit();
}

// 2. Kiểm tra giỏ hàng: Nếu trống thì không xử lý
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>
        alert('Giỏ hàng của bạn đang trống!');
        window.location.href='index.php';
    </script>";
    exit();
}

// 3. Thiết lập thông tin đơn hàng
$id_user = $_SESSION['id_user'];
$ngay_dat = date('Y-m-d H:i:s');
$status = 'Chờ xác nhận';

// Bắt đầu giao dịch (Transaction) để đảm bảo dữ liệu đồng nhất
mysqli_begin_transaction($conn);

try {
    // 4. Lưu thông tin vào bảng 'orders'
    // Giả định bảng orders của bạn có cột: id_user, order_date, status
    $sql_order = "INSERT INTO orders (id_user, order_date, status) VALUES ('$id_user', '$ngay_dat', '$status')";
    
    if (!mysqli_query($conn, $sql_order)) {
        throw new Exception("Lỗi khi tạo đơn hàng: " . mysqli_error($conn));
    }
    
    $order_id = mysqli_insert_id($conn); // Lấy ID của đơn hàng vừa tạo

    // 5. Duyệt qua từng sản phẩm trong giỏ hàng để kiểm tra kho và trừ số lượng
    foreach ($_SESSION['cart'] as $id_truyen => $so_luong_mua) {
        $id_truyen = intval($id_truyen);
        $so_luong_mua = intval($so_luong_mua);

        // Kiểm tra số lượng tồn kho hiện tại
        $sql_check_stock = "SELECT quantity, title FROM comics WHERE id = '$id_truyen'";
        $result_stock = mysqli_query($conn, $sql_check_stock);
        $comic = mysqli_fetch_assoc($result_stock);

        if ($comic['quantity'] < $so_luong_mua) {
            throw new Exception("Truyện '" . $comic['title'] . "' không đủ số lượng trong kho!");
        }

        // Cập nhật giảm số lượng trong bảng 'comics'
        $sql_update_stock = "UPDATE comics SET quantity = quantity - $so_luong_mua WHERE id = '$id_truyen'";
        if (!mysqli_query($conn, $sql_update_stock)) {
            throw new Exception("Lỗi khi cập nhật kho: " . mysqli_error($conn));
        }

        // (Tùy chọn) Lưu vào bảng chi tiết đơn hàng nếu bạn có bảng 'order_details'
        // $sql_detail = "INSERT INTO order_details (order_id, comic_id, quantity) VALUES ('$order_id', '$id_truyen', '$so_luong_mua')";
        // mysqli_query($conn, $sql_detail);
    }

    // Nếu mọi thứ ổn thỏa, xác nhận lưu thay đổi vào DB
    mysqli_commit($conn);

    // 6. Xóa giỏ hàng sau khi đặt thành công
    unset($_SESSION['cart']);

    echo "<script>
        alert('Đặt hàng thành công! Đơn hàng của bạn đang được xử lý.');
        window.location.href='index.php';
    </script>";

} catch (Exception $e) {
    // Nếu có lỗi, hoàn tác mọi thay đổi trong database
    mysqli_rollback($conn);
    
    $error_msg = $e->getMessage();
    echo "<script>
        alert('$error_msg');
        window.history.back();
    </script>";
}

mysqli_close($conn);
?>