<?php
include 'ketnoi.php';

// Trả về định dạng JSON cho trình duyệt hiểu
header('Content-Type: application/json');

if (isset($_POST['id']) && isset($_POST['action'])) {
    $id = intval($_POST['id']);
    $action = $_POST['action'];
    $step = ($action === 'increase') ? 1 : -1;

    // 1. Kiểm tra xem cột 'quantity' đã có trong bảng chưa
    $check_col = mysqli_query($conn, "SHOW COLUMNS FROM comics LIKE 'quantity'");
    if (mysqli_num_rows($check_col) == 0) {
        echo json_encode(['success' => false, 'message' => 'Bạn chưa thêm cột quantity vào database!']);
        exit;
    }

    // 2. Cập nhật số lượng (đảm bảo không nhỏ hơn 0 bằng GREATEST)
    $sql = "UPDATE comics SET quantity = GREATEST(0, quantity + $step) WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        // Lấy lại giá trị mới để gửi về giao diện
        $res = mysqli_query($conn, "SELECT quantity FROM comics WHERE id = $id");
        $row = mysqli_fetch_assoc($res);
        echo json_encode([
            'success' => true, 
            'new_qty' => $row['quantity']
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Lỗi truy vấn: ' . mysqli_error($conn)
        ]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Dữ liệu đầu vào sai!']);
}
?>