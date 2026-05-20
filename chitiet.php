<?php
session_start();
include 'ketnoi.php';

// 1. Lấy ID truyện từ URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// 2. Truy vấn thông tin truyện hiện tại
$sql = "SELECT * FROM comics WHERE id = $id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if (!$row) {
    die("<div class='container mt-5 alert alert-danger'>Lỗi: Không tìm thấy dữ liệu cho bộ truyện này!</div>");
}

// 3. Tính tổng số lượng trong giỏ hàng để hiện lên icon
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
    <title><?= htmlspecialchars($row['title']) ?> - Team Manhwa</title>
    
    <!-- CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root { --shopee-orange: #ee4d2d; --shopee-bg: #f5f5f5; }
        body { margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; min-height: 100vh; }
        body::before {
            content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('hinh/mau2.jpg'); background-size: cover; background-repeat: no-repeat; 
            background-position: center; filter: blur(3px); z-index: -1; 
        }

        /* Navbar */
        .navbar { background: white !important; box-shadow: 0 1px 1px rgba(0,0,0,.05); }
        
        /* Main Detail Box */
        .detail-container { background: white; border-radius: 3px; padding: 25px; margin-top: 20px; }
        .comic-image-box { text-align: center; }
        .comic-cover { width: 100%; max-width: 400px; border-radius: 2px; }
        
        /* Info Side */
        .comic-title { font-size: 24px; font-weight: 500; margin-bottom: 15px; color: rgba(0,0,0,.8); }
        .price-panel { background: #fafafa; padding: 15px 20px; margin: 20px 0; border-radius: 3px; }
        .price-current { font-size: 30px; color: var(--shopee-orange); font-weight: 500; }
        
        /* Quantity Selector */
        .qty-label { color: #757575; width: 110px; font-size: 14px; }
        .qty-group { display: flex; align-items: center; border: 1px solid rgba(0,0,0,.09); border-radius: 2px; width: fit-content; }
        .qty-btn { width: 32px; height: 32px; border: none; background: white; cursor: pointer; outline: none; }
        .qty-btn:hover { background: #f8f8f8; }
        .qty-input { width: 50px; height: 32px; border-left: 1px solid rgba(0,0,0,.09); border-right: 1px solid rgba(0,0,0,.09); border-top: none; border-bottom: none; text-align: center; outline: none; }
        
        /* Buttons */
        .btn-add-cart { background: rgba(255,87,34,.1); border: 1px solid var(--shopee-orange); color: var(--shopee-orange); padding: 12px 20px; transition: 0.2s; }
        .btn-add-cart:hover { background: rgba(255,87,34,.15); }
        .btn-buy-now { background: var(--shopee-orange); color: white; border: none; padding: 12px 50px; }
        .btn-buy-now:hover { background: #d73211; color: white; }

        /* MỚI: Thanh kéo cho mô tả */
        .description-scroll {
            max-height: 250px; 
            overflow-y: auto;
            padding-right: 10px;
        }
        .description-scroll::-webkit-scrollbar { width: 6px; }
        .description-scroll::-webkit-scrollbar-track { background: #f1f1f1; }
        .description-scroll::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }

        /* Suggestion Section */
        .section-header { font-size: 16px; color: #fff; text-shadow: 1px 1px 2px rgba(0,0,0,0.5); font-weight: 500; margin: 30px 0 15px; text-transform: uppercase; }
        .suggestion-card { border: none; transition: transform 0.2s; background: white; border-radius: 2px; }
        .suggestion-card:hover { transform: translateY(-2px); box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .suggestion-card img { aspect-ratio: 2/3; object-fit: cover; }
        .suggest-price { color: var(--shopee-orange); font-weight: 400; }
        
        /* Footer của bạn */
        .premium-footer {
            background: #808080 !important;
            color: #ffffff !important;
            padding-top: 60px;
            margin-top: 100px;
        }
        .footer-title { position: relative; padding-bottom: 15px; margin-bottom: 25px; font-weight: 700; color: #fff !important; }
        .footer-title::after { content: ''; position: absolute; left: 0; bottom: 0; width: 30px; height: 3px; background: #00d4ff; }
        .footer-links { list-style: none; padding: 0; }
        .footer-links li a { color: #e0e0e0 !important; text-decoration: none; transition: 0.3s; display: inline-block; margin-bottom: 10px; }
        .footer-links li a:hover { color: #fff !important; transform: translateX(5px); }
        .input-glass-group { display: flex; background: rgba(255,255,255,0.1); border-radius: 5px; overflow: hidden; }
        .input-glass-group input { background: transparent; border: none; padding: 10px; color: white; flex: 1; outline: none; }
        .input-glass-group button { background: #00d4ff; border: none; padding: 10px 20px; color: white; font-weight: bold; }
    </style>
</head>
<body>

    <!-- Header / Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary fs-3" href="index.php">TEAM MANHWA</a>
            <div class="ms-auto d-flex align-items-center">
                <a href="giohang.php" class="btn btn-light position-relative me-3 border">
                    <i class="fa-solid fa-cart-shopping"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $cart_count ?></span>
                </a>
                <a href="index.php" class="btn btn-primary rounded-pill px-4">Trang chủ</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <!-- PHẦN 1: THÔNG TIN CHI TIẾT -->
        <div class="detail-container shadow-sm">
            <div class="row">
                <div class="col-md-5 comic-image-box">
                    <img src="<?= htmlspecialchars($row['image']) ?>" class="comic-cover" alt="<?= htmlspecialchars($row['title']) ?>">
                </div>

                <div class="col-md-7 px-md-4">
                    <h1 class="comic-title"><?= htmlspecialchars($row['title']) ?></h1>
                    
                    <div class="d-flex gap-3 small mb-2">
                        <span class="text-muted">Tác giả: <span class="text-primary"><?= htmlspecialchars($row['author'] ?? 'Đang cập nhật') ?></span></span>
                        <span class="text-muted">|</span>
                        <span class="text-muted">Thể loại: <span class="text-primary"><?= htmlspecialchars($row['category'] ?? 'Manhwa') ?></span></span>
                    </div>

                    <div class="price-panel">
                        <div class="price-current">₫<?= number_format($row['price']) ?></div>
                    </div>

                    <!-- Chọn số lượng -->
                    <div class="d-flex align-items-center mb-4">
                        <div class="qty-label">Số lượng</div>
                        <div class="qty-group">
                            <button class="qty-btn" onclick="adjustQty(-1)">-</button>
                            <input type="text" id="soluong" class="qty-input" value="1" readonly>
                            <button class="qty-btn" onclick="adjustQty(1)">+</button>
                        </div>
                        <div class="ms-3 text-muted small"><?= $row['quantity'] ?> sản phẩm có sẵn</div>
                    </div>

                    <div class="d-flex gap-3">
                        <button onclick="handleAddToCart(<?= $row['id'] ?>, false)" class="btn btn-add-cart btn-lg">
                            <i class="fa-solid fa-cart-plus me-2"></i> Thêm Vào Giỏ Hàng
                        </button>
                        <button onclick="handleAddToCart(<?= $row['id'] ?>, true)" class="btn btn-buy-now btn-lg fw-bold">Mua Ngay</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- PHẦN 2: MÔ TẢ TRUYỆN (Đã thêm thanh kéo) -->
        <div class="detail-container mt-3 shadow-sm">
            <h5 class="bg-light p-3 fw-bold mb-3" style="font-size: 18px; border-left: 4px solid var(--shopee-orange);">MÔ TẢ SẢN PHẨM</h5>
            <div class="px-3">
                <div class="description-scroll">
                    <?= nl2br(htmlspecialchars($row['description'])) ?>
                </div>
            </div>
        </div>

        <!-- PHẦN 3: TRUYỆN GỢI Ý -->
        <h4 class="section-header">Có thể bạn cũng thích</h4>
        <div class="row row-cols-2 row-cols-md-4 row-cols-lg-6 g-2 mb-5">
            <?php
            $sql_random = "SELECT * FROM comics WHERE id != $id ORDER BY RAND() LIMIT 6";
            $res_random = $conn->query($sql_random);
            while($item = $res_random->fetch_assoc()):
            ?>
            <div class="col">
                <a href="chitiet.php?id=<?= $item['id'] ?>" class="text-decoration-none">
                    <div class="card h-100 suggestion-card shadow-sm">
                        <img src="<?= htmlspecialchars($item['image']) ?>" class="card-img-top p-1" alt="...">
                        <div class="card-body p-2 text-center">
                            <p class="card-title text-truncate text-dark mb-1" style="font-size: 13px;"><?= htmlspecialchars($item['title']) ?></p>
                            <p class="suggest-price mb-0" style="font-size: 15px;">₫<?= number_format($item['price']) ?></p>
                        </div>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>

    <!-- Footer của bạn (Giữ nguyên 100%) -->
    <footer class="premium-footer">
        <div class="container">
            <div class="row pt-5">
                <div class="col-lg-4 mb-4">
                    <h2 class="fw-bold">TEAM <span class="text-info">MANHWA</span></h2>
                    <p class="mt-3 text-white-50">Trải nghiệm đọc truyện tranh đỉnh cao với giao diện tối ưu. Nơi hội tụ những bộ bản quyền chất lượng nhất.</p>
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
        <div class="footer-bottom-bar text-center py-3 border-top border-secondary mt-4">
            <div class="container d-flex justify-content-between align-items-center">
                <p class="m-0 text-white-50 small">© 2026 <b>Team MANHWA</b>. Thiết kế bởi NHÓM 7</p>
                <div class="fs-4 text-white d-flex gap-3 opacity-50">
                    <i class="fab fa-cc-visa"></i><i class="fab fa-cc-paypal"></i><i class="fab fa-apple-pay"></i>
                </div>
            </div>
        </div>
    </footer>

    <script>
    function adjustQty(change) {
        let input = document.getElementById('soluong');
        let current = parseInt(input.value);
        let max = <?= intval($row['quantity']) ?>;
        let newVal = current + change;
        if (newVal >= 1 && newVal <= max) {
            input.value = newVal;
        }
    }

    function handleAddToCart(id, isBuyNow) {
        let qty = document.getElementById('soluong').value;
        let url = `themgiohang.php?id=${id}&qty=${qty}`;
        
        if (isBuyNow) {
            window.location.href = url + "&redirect=giohang";
        } else {
            window.location.href = url;
        }
    }
    </script>

</body>
</html>