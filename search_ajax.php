<?php
include 'ketnoi.php';

if(isset($_POST['query'])){
    $input = $_POST['query'];
    // Giới hạn 5 kết quả để khung tìm kiếm gọn gàng
    $sql = "SELECT * FROM comics WHERE title LIKE '%$input%' LIMIT 5";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            // Đã đổi class thành 'search-item-ajax' để khớp với CSS trong index.php
            echo '
            <a href="chitiet.php?id='.$row['id'].'" class="search-item-ajax">
                <img src="'.$row['image'].'" alt="'.$row['title'].'">
                <div class="info">
                    <div class="name">'.$row['title'].'</div>
                    <div class="meta">'.number_format($row['price']).' VNĐ</div>
                </div>
            </a>';
        }
    } else {
        echo '<div class="p-3 text-center text-muted small">Không tìm thấy truyện này...</div>';
    }
}
?>