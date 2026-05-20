<?php
session_start();
include 'ketnoi.php';

// Sử dụng LEFT JOIN để nếu lỡ xóa truyện/user thì đơn hàng vẫn hiện ra, không bị lỗi Fatal
$query = "SELECT orders.id, orders.order_date, orders.status, 
                 users.email, comics.title, comics.price 
          FROM orders 
          LEFT JOIN users ON orders.user_id = users.id 
          LEFT JOIN comics ON orders.comic_id = comics.id 
          ORDER BY orders.id DESC";

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý đơn hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container bg-white shadow-sm p-4 rounded">
        <h3 class="text-primary mb-4">🛒 DANH SÁCH ĐƠN HÀNG MỚI</h3>
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Mã ĐH</th>
                    <th>Khách hàng (Email)</th>
                    <th>Tên truyện</th>
                    <th>Tổng tiền</th>
                    <th>Ngày đặt</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($result && mysqli_num_rows($result) > 0): 
                    while($order = mysqli_fetch_assoc($result)): 
                ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo $order['email'] ?? 'Ẩn danh'; ?></td>
                    <td><?php echo $order['title'] ?? 'Truyện đã bị xóa'; ?></td>
                    <td class="text-danger fw-bold"><?php echo number_format($order['price'] ?? 0); ?>đ</td>
                    <td><?php echo $order['order_date']; ?></td>
                </tr>
                <?php 
                    endwhile; 
                else:
                ?>
                <tr><td colspan="5" class="text-center">Chưa có đơn hàng nào.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="quanly_truyen.php" class="btn btn-secondary">Quay lại</a>
    </div>
</body>
</html>