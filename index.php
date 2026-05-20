<?php
session_start();
include 'ketnoi.php';

$category = isset($_GET['category']) ? $_GET['category'] : '';
$search = isset($_GET['search']) ? $_GET['search'] : '';

if (!empty($search)) {
    $sql = "SELECT * FROM comics WHERE title LIKE '%$search%' ORDER BY id DESC";
    $title_display = "Kết quả tìm kiếm cho: '" . htmlspecialchars($search) . "'";
} elseif (!empty($category)) {
    $sql = "SELECT * FROM comics WHERE category LIKE '%$category%' ORDER BY id DESC";
    $title_display = "Thể loại: " . htmlspecialchars($category);
} else {
    $sql = "SELECT * FROM comics WHERE status = 1 ORDER BY id DESC LIMIT 8";
    $title_display = "Truyện tranh mới nhất";
}

$result = $conn->query($sql);

$banners = [
    ['src' => 'hinh/hinh1.jpg', 'title' => 'Solo Leveling'],
    ['src' => 'hinh/hinh2.jpg', 'title' => 'Người Chơi Trở Lại'],
    ['src' => 'hinh/hinh3.jpg', 'title' => 'Hôn nhân giả'],
    ['src' => 'hinh/hinh4.jpg', 'title' => 'Passion'],
    ['src' => 'hinh/hinh5.jpg', 'title' => 'Ánh sao ban mai'],
    ['src' => 'hinh/hinh6.jpg', 'title' => 'Sóc nhỏ tài năng'],
];

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) { $cart_count += $qty; }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Manhwa | Premium Interface</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <style>
        :root { --primary-color: #0d6efd; --bg-main: #f8f9fa; }
        
        body { margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; min-height: 100vh; }
        body::before {
            content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('hinh/mau2.jpg'); background-size: cover; background-repeat: no-repeat; 
            background-position: center; filter: blur(3px); z-index: -1; 
        }

        .navbar { background: #fff !important; box-shadow: 0 4px 12px rgba(0,0,0,0.1); padding: 12px 0; }
        .btn-trangchu { background-color: var(--primary-color) !important; color: white !important; border-radius: 5px; padding: 6px 15px !important; }
        
        .search-wrapper { position: relative; width: 350px; }
        .search-container { 
            display: flex; align-items: center; background: #f1f1f1; border-radius: 25px; 
            padding: 5px 15px; border: 1px solid transparent; transition: 0.3s;
        }

        /* --- PHẦN SỬA LỖI HIỂN THỊ TÌM KIẾM --- */
        .search-results {
            position: absolute; 
            top: 100%; 
            left: 0; 
            width: 100%; 
            background: white; 
            border-radius: 12px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
            z-index: 9999; /* Đảm bảo nổi lên trên cùng */
            display: none; 
            max-height: 400px; 
            overflow-y: auto; 
            border: 1px solid #ddd;
            padding: 5px 0;
        }

        /* Định dạng từng mục truyện trong kết quả tìm kiếm */
        .search-item-ajax {
            display: flex !important; 
            align-items: center; 
            padding: 10px 15px;
            text-decoration: none !important;
            border-bottom: 1px solid #f1f1f1;
            transition: 0.2s;
        }

        .search-item-ajax:hover { background: #f8f9fa; }

        /* QUAN TRỌNG: Khống chế kích thước ảnh để không bị tràn như trong hình bạn gửi */
        .search-item-ajax img {
            width: 50px !important; 
            height: 50px !important; 
            object-fit: cover; 
            border-radius: 50%; /* Ảnh tròn như mẫu */
            margin-right: 15px;
            flex-shrink: 0; /* Không cho ảnh bị bóp méo */
        }

        .search-item-ajax .info {
            display: flex;
            flex-direction: column;
            overflow: hidden; /* Cắt bớt nếu chữ quá dài */
        }

        .search-item-ajax .name {
            font-weight: 600;
            color: #333;
            font-size: 14px;
            text-transform: uppercase;
            white-space: nowrap;
            text-overflow: ellipsis;
            overflow: hidden;
        }

        .search-item-ajax .meta {
            font-size: 12px;
            color: #777;
        }
      
        .footer-title { 
            position: relative; 
            padding-bottom: 15px; 
            margin-bottom: 25px; 
            font-weight: 700; 
        color: #fff !important; }
        .footer-title::after { 
            content: ''; 
            position: absolute; 
            left: 0; 
            bottom: 0; 
            width: 30px; 
            height: 3px; 
            background: #00d4ff; }
        .footer-links { 
            list-style: none; 
            padding: 0; }
        .footer-links li a { 
            color: #e0e0e0 !important; 
            text-decoration: none; 
            transition: 0.3s; 
            display: inline-block; 
            margin-bottom: 10px; }
        .footer-links li a:hover { 
            color: #fff !important; 
            transform: translateX(5px); }
        .input-glass-group { 
            display: flex; 
            background: rgba(255,255,255,0.1); 
            border-radius: 5px; 
            overflow: hidden; }
        .input-glass-group input { 
            background: transparent; 
            border: none; 
            padding: 10px; 
            color: white; 
            flex: 1; 
            outline: none; }
        .input-glass-group button { 
            background: #00d4ff;
             border: none; 
             padding: 10px 20px; 
             color: white; 
             font-weight: bold; }
   
        /* --- HẾT PHẦN SỬA LỖI --- */

        .swiper { width: 100%; padding: 40px 0; }
        .swiper-slide { width: 150px; height: 550px; border-radius: 20px; overflow: hidden; box-shadow: 0 15px 35px rgba(0,0,0,0.3); }
        .swiper-slide img { width: 100%; height: 100%; object-fit: cover; }

        .comic-card { border: none; border-radius: 15px; transition: 0.4s; background: #fff; overflow: hidden; }
        .comic-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0,0,0,0.2); border-bottom: 4px solid var(--primary-color); }
        .comic-img { height: 280px; object-fit: cover; }

        #chatbot-btn { position: fixed; bottom: 30px; right: 30px; z-index: 1001; width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; transition: 0.3s; }
        #chatbot-window { position: fixed; bottom: 100px; right: 30px; width: 350px; height: 450px; background: white; z-index: 1001; border-radius: 15px; flex-direction: column; display: none; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
        .chat-header { background: var(--primary-color); color: white; padding: 15px; display: flex; justify-content: space-between; align-items: center; }
        .chat-body { flex: 1; padding: 15px; overflow-y: auto; background: #f8f9fa; display: flex; flex-direction: column; gap: 10px; }
        .msg-ai { background: #e9ecef; color: #333; padding: 8px 12px; border-radius: 15px 15px 15px 0; align-self: flex-start; max-width: 85%; font-size: 0.9rem; }
        .msg-user { background: var(--primary-color); color: white; padding: 8px 12px; border-radius: 15px 15px 0 15px; align-self: flex-end; max-width: 85%; font-size: 0.9rem; }
        .typing { font-style: italic; color: #888; font-size: 0.8rem; display: none; }

        .premium-footer { background: #808080 !important; color: #ffffff !important; padding-top: 60px; margin-top: 100px; }
        .old-price { text-decoration: line-through; color: #888; font-size: 0.85rem; }
        .discount-badge { background: #ff4757; color: white; padding: 2px 6px; border-radius: 4px; font-size: 0.75rem; font-weight: bold; margin-left: 5px; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-3 me-4" href="index.php">TEAM MANHWA</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link btn-trangchu fw-bold me-3 text-white" href="index.php"><i class="fa-solid fa-house me-1"></i> Trang Chủ</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-bold" href="#" data-bs-toggle="dropdown">Danh Sách</a>
                        <ul class="dropdown-menu">
                            <?php 
                            $genres = ["Lãng mạn", "Xuyên không", "Hành động", "Phiêu lưu", "Hài hước", "Huyền bí", "Học đường", "Trùng sinh", "Hệ thống", "Boylove", "Hầm ngục", "Murim", "Âu cổ"];
                            foreach($genres as $g): ?>
                                <li><a class="dropdown-item" href="index.php?category=<?= urlencode($g) ?>"><?= $g ?></a></li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                </ul>
                
                <div class="search-wrapper me-3">
                    <div class="search-container">
                        <input type="text" id="live_search" class="search-input form-control border-0 bg-transparent" placeholder="Tìm kiếm truyện..." autocomplete="off">
                        <button class="search-btn btn"><i class="fa-solid fa-magnifying-glass"></i></button>
                    </div>
                    <div id="search_results" class="search-results"></div>
                </div>

                <div class="d-flex align-items-center">
                    <a href="giohang.php" class="btn btn-light position-relative me-3 rounded-circle border">
                        <i class="fa-solid fa-cart-shopping"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $cart_count ?></span>
                    </a>
                    <?php if(isset($_SESSION['user'])): ?>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-primary dropdown-toggle rounded-pill px-3 fw-bold" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-user me-1"></i> <?= htmlspecialchars($_SESSION['fullname'] ?? $_SESSION['user']) ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                                <li><a class="dropdown-item py-2" href="profile.php"><i class="fa-solid fa-id-card me-2"></i> Hồ sơ</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item py-2 text-danger" href="dangxuat.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Đăng xuất</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="dangnhap.php" class="btn btn-sm btn-primary rounded-pill px-4 fw-bold">
                            <i class="fa-solid fa-user-lock me-1"></i> Đăng nhập
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <?php if(empty($category) && empty($search)): ?>
    <div class="container mt-4">
        <div class="swiper mySwiper">
            <div class="swiper-wrapper">
                <?php foreach($banners as $b): ?>
                <div class="swiper-slide">
                    <img src="<?= $b['src'] ?>" alt="<?= $b['title'] ?>" />
                </div>
                <?php endforeach; ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
    <?php endif; ?>

    <div class="container mt-5 mb-5">
        <h4 class="fw-bold mb-4 border-start border-primary border-4 ps-3 text-uppercase"><?= $title_display ?></h4>
        <div class="row">
            <?php if ($result && $result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <div class="col-lg-3 col-md-4 col-6 mb-4">
                        <div class="card comic-card shadow-sm h-100">
                            <a href="chitiet.php?id=<?= $row['id'] ?>">
                                <img src="<?= $row['image'] ?>" class="card-img-top comic-img" alt="<?= $row['title'] ?>">
                            </a>
                            <div class="card-body p-3 text-center">
                                <h6 class="fw-bold text-truncate mb-1"><?= $row['title'] ?></h6>
                                <p class="text-muted small mb-2"><?= $row['category'] ?></p>
                                
                                <div class="price-container mb-2">
                                    <?php 
                                        $gia_goc = $row['price'];
                                        $giam = isset($row['discount']) ? $row['discount'] : 0;
                                        if($giam > 0):
                                            $gia_moi = $gia_goc - ($gia_goc * $giam / 100);
                                    ?>
                                        <div>
                                            <span class="old-price"><?= number_format($gia_goc) ?>đ</span>
                                            <span class="discount-badge">-<?= $giam ?>%</span>
                                        </div>
                                        <div class="text-danger fw-bold fs-5"><?= number_format($gia_moi) ?> VNĐ</div>
                                    <?php else: ?>
                                        <div class="text-danger fw-bold fs-5" style="margin-top: 21px;"><?= number_format($gia_goc) ?> VNĐ</div>
                                    <?php endif; ?>
                                </div>

                                <a href="themgiohang.php?id=<?= $row['id'] ?>" class="btn btn-outline-primary btn-sm w-100 rounded-pill fw-bold">
                                    <i class="fa-solid fa-plus me-1"></i> Giỏ hàng
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>

    <button id="chatbot-btn" class="btn btn-primary shadow-lg border-white">
        <i class="fa-solid fa-robot fs-3"></i>
    </button>

    <div id="chatbot-window" class="card shadow-lg border-0">
        <div class="chat-header">
            <span class="fw-bold"><i class="fa-solid fa-circle-dot text-warning me-1"></i> Team Manhwa </span>
            <button class="btn-close btn-close-white" id="close-chat"></button>
        </div>
        <div class="chat-body" id="chat-content">
            <div id="typing-indicator" class="typing">AI đang kiểm tra kho hàng...</div>
        </div>
        <div class="p-3 bg-white border-top d-flex gap-2">
            <input type="text" id="chat-input" class="form-control form-control-sm border-0 bg-light" placeholder="Hỏi về truyện hoặc giá...">
            <button class="btn btn-primary btn-sm rounded-circle" id="send-chat"><i class="fa-solid fa-paper-plane"></i></button>
        </div>
    </div>

      <footer class="premium-footer">
        <div class="container">
            <div class="row pt-5">
                <div class="col-lg-4 mb-4">
                    <h2 class="fw-bold">TEAM <span class="text-info">MANHWA</span></h2>
                    <p class="mt-3 text-white-50">Trải nghiệm đọc truyện tranh đỉnh cao với giao diện tối ưu. Nơi hội tụ những bộ bản quyền chất lượng nhất.</p>
                    <div class="social-glass">
                        <a href="#" class="glass-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="glass-icon"><i class="fab fa-discord"></i></a>
                        <a href="#" class="glass-icon"><i class="fab fa-youtube"></i></a>
                        <a href="#" class="glass-icon"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">Khám Phá</h5>
                    <ul class="footer-links">
                        <li><a href="#">Bảng Xếp Hạng</a></li>
                        <li><a href="#">Truyện Mới</a></li>
                        <li><a href="#">Truyện Full</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6 mb-4">
                    <h5 class="footer-title">Hỗ Trợ</h5>
                    <ul class="footer-links">
                        <li><a href="#">Báo Lỗi</a></li>
                        <li><a href="#">Chính Sách</a></li>
                        <li><a href="#">Liên Hệ</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5 class="footer-title">Đăng Ký Bản Tin</h5>
                    <div class="newsletter-premium">
                        <div class="input-glass-group">
                            <input type="email" placeholder="Email của bạn...">
                            <button>Đăng Ký</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom-bar text-center">
            <div class="container d-flex justify-content-between align-items-center">
                <p class="m-0">© 2026 <b>Team MANHWA</b>. Thiết kế bởi NHÓM 7</p>
                <div class="fs-4 text-white d-flex gap-3">
                    <i class="fab fa-cc-visa"></i><i class="fab fa-cc-paypal"></i><i class="fab fa-apple-pay"></i>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            var swiper = new Swiper(".mySwiper", {
                effect: "coverflow", grabCursor: true, centeredSlides: true, slidesPerView: "3", loop: true,
                autoplay: { delay: 3000 }, pagination: { el: ".swiper-pagination" },
            });

            $('#live_search').keyup(function() {
                var input = $(this).val();
                if(input != "") {
                    $.ajax({
                        url: "search_ajax.php", method: "POST", data: {query: input},
                        success: function(data) { $('#search_results').html(data).fadeIn(); }
                    });
                } else { $('#search_results').fadeOut(); }
            });

            var hasWelcomed = false;
            var userName = "<?= isset($_SESSION['fullname']) ? explode(' ', $_SESSION['fullname'])[0] : 'bạn' ?>";

            $('#chatbot-btn').click(function() {
                $('#chatbot-window').fadeToggle(200).css('display', 'flex');
                if (!hasWelcomed) {
                    setTimeout(function() {
                        $('#typing-indicator').show();
                        setTimeout(function() {
                            $('#typing-indicator').hide();
                            $('#chat-content').append('<div class="msg-ai">Chào ' + userName + '! 👋 Mình là trợ lý kho hàng. Bạn muốn kiểm tra truyện nào còn hay hết ạ?</div>');
                            hasWelcomed = true;
                        }, 1000);
                    }, 400);
                }
            });

            $('#close-chat').click(function() { $('#chatbot-window').fadeOut(200); });

            function handleChat() {
                var text = $('#chat-input').val();
                if(text.trim() != "") {
                    $('#chat-content').append('<div class="msg-user">' + text + '</div>');
                    $('#chat-input').val('');
                    $('#chat-content').scrollTop($('#chat-content')[0].scrollHeight);
                    $('#typing-indicator').show();

                    $.ajax({
                        url: "chatbot_process.php",
                        method: "POST",
                        data: { message: text },
                        success: function(data) {
                            setTimeout(function() {
                                $('#typing-indicator').hide();
                                $('#chat-content').append('<div class="msg-ai">' + data + '</div>');
                                $('#chat-content').scrollTop($('#chat-content')[0].scrollHeight);
                            }, 800);
                        }
                    });
                }
            }

            $('#send-chat').click(handleChat);
            $('#chat-input').keypress(function(e) { if(e.which == 13) handleChat(); });
        });
    </script>
</body>
</html>