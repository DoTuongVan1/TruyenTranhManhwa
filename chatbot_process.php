<?php
session_start(); // Cần có session để lấy id_user
include 'ketnoi.php';

// Lấy id_user từ session (nếu có), nếu chưa đăng nhập thì để 0 (khách vãng lai)
$id_user = isset($_SESSION['id_user']) ? $_SESSION['id_user'] : 0;

$message = isset($_POST['message']) ? mysqli_real_escape_string($conn, $_POST['message']) : '';
$response = "Cảm ơn bạn! Hiện tại mình chưa tìm thấy truyện này trong kho. Bạn có thể kiểm tra lại tên truyện hoặc hỏi bộ khác nhé!";

if ($message != "") {
    // --- 1. LƯU TIN NHẮN CỦA KHÁCH VÀO DATABASE ---
    $sql_save_user = "INSERT INTO chat_history (id_user, message_text, sender) VALUES ('$id_user', '$message', 'user')";
    mysqli_query($conn, $sql_save_user);

    // Chuyển câu hỏi về chữ thường để dễ so khớp
    $cau_hoi = mb_strtolower($message, 'UTF-8');

    // Loại bỏ các từ thừa
    $tu_thua = array("truyện", "có không", "bán không", "còn không", "cho mình hỏi", "bộ", "cuốn", "sách");
    $ten_sach_loc = str_replace($tu_thua, "", $cau_hoi);
    $ten_sach_loc = trim($ten_sach_loc);

    $sql = "SELECT title, price, status FROM comics"; 
    $result = $conn->query($sql);
    $found = false;

    if ($result && $result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $ten_trong_db = mb_strtolower($row['title'], 'UTF-8');

            if (strpos($cau_hoi, $ten_trong_db) !== false || ( $ten_sach_loc != "" && strpos($ten_trong_db, $ten_sach_loc) !== false)) {
                if ($row['status'] == 1) {
                    $response = "Dạ còn ạ! Bộ truyện **" . $row['title'] . "** đang sẵn hàng với giá **" . number_format($row['price']) . " VNĐ**. Bạn muốn chốt đơn luôn không?";
                } else {
                    $response = "Dạ bộ **" . $row['title'] . "** hiện tại trong kho đang hết mất rồi ạ, bạn xem thử bộ khác nhé!";
                }
                $found = true;
                break;
            }
        }
    }

    if (!$found) {
        if (strpos($cau_hoi, 'giá') !== false || strpos($cau_hoi, 'nhiêu') !== false) {
            $response = "Giá truyện bên mình dao động từ 150.000đ đến 350.000đ tùy độ hiếm và độ dày bạn nhé!";
        } elseif (strpos($cau_hoi, 'chào') !== false || strpos($cau_hoi, 'hi') !== false || strpos($cau_hoi, 'hello') !== false) {
            $response = "Chào bạn! Mình là AI quản lý kho của Team Manhwa. Bạn cần kiểm tra truyện nào cứ nhắn tên cho mình nhé!";
        }
    }

    // --- 2. LƯU CÂU TRẢ LỜI CỦA BOT VÀO DATABASE ---
    $response_db = mysqli_real_escape_string($conn, $response);
    $sql_save_bot = "INSERT INTO chat_history (id_user, message_text, sender) VALUES ('$id_user', '$response_db', 'bot')";
    mysqli_query($conn, $sql_save_bot);
}

echo $response;
?>