<?php
session_start();
include 'ketnoi.php';

$sql = "SELECT * FROM users ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý người dùng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-4">
    <div class="container bg-white shadow-sm p-4 rounded">
        <h3 class="mb-4">👥 QUẢN LÝ NGƯỜI DÙNG</h3>
        <table class="table table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Quyền</th>
                </tr>
            </thead>
            <tbody>
                <?php while($user = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>#<?php echo $user['id']; ?></td>
                    <td>
                        <?php 
                        // Sửa lỗi: ưu tiên lấy fullname, nếu không có thì lấy email làm tên
                        echo htmlspecialchars($user['fullname'] ?? $user['name'] ?? $user['email']); 
                        ?>
                    </td>
                    <td><?php echo $user['email']; ?></td>
                    <td><span class="badge bg-info text-dark">Thành viên</span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <a href="quanly_truyen.php" class="btn btn-secondary">Quay lại</a>
    </div>
</body>
</html>