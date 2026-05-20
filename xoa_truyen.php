<?php
include 'ketnoi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    // Xóa truyện khỏi DB
    $sql = "DELETE FROM comics WHERE id = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: quanly_truyen.php");
    } else {
        echo "Lỗi khi xóa: " . mysqli_error($conn);
    }
}
?>