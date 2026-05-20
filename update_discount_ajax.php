<?php
include 'ketnoi.php';

if (isset($_POST['id']) && isset($_POST['discount'])) {
    $id = intval($_POST['id']);
    $discount = intval($_POST['discount']);

    // Khống chế từ 0 đến 100%
    if ($discount < 0) $discount = 0;
    if ($discount > 100) $discount = 100;

    $sql = "UPDATE comics SET discount = $discount WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Thiếu dữ liệu']);
}
?>