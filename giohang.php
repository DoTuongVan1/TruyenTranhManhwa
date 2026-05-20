<?php
session_start();
include 'ketnoi.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>


        .quantity-control { display: flex; align-items: center; justify-content: center; gap: 10px; }
        .btn-qty { width: 30px; height: 30px; border: 1px solid #ddd; background: #fff; border-radius: 4px; }
        .btn-qty:hover { background: #f8f9fa; }
        .btn-delete { color: #ee4d2d; cursor: pointer; border: none; background: none; }
        .bg-light{
                background-image: url('hinh/mau2.jpg');
                background-size: cover;
                background-repeat: no-repeat;
                background-attachment: fixed;           
                font-family: 'Segoe UI', sans-serif; 
                overflow-x: hidden; 
        }

        .bg-light::before {
            content: "";
            position: fixed; 
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            
        
            background-image: url('hinh/mau2.jpg'); 
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            filter: blur(3px); 
            z-index: -1;    
        }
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
<body class="bg-light">
   
    <div class="container py-5">
        <h3 class="mb-4 text-uppercase fw-bold"><i class="fa-solid fa-cart-shopping me-2"></i>Giỏ hàng của bạn</h3>
        
        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0 text-center">
                    <thead class="table-light">
                        <tr>
                            <th class="text-start ps-4">Sản phẩm</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Số tiền</th>
                            <th>Sửa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $total_all = 0;
                        if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])):
                            foreach ($_SESSION['cart'] as $id => $qty):
                                $sql = "SELECT * FROM comics WHERE id = $id";
                                $res = $conn->query($sql);
                                if($res->num_rows > 0):
                                    $item = $res->fetch_assoc();
                                    $subtotal = $item['price'] * $qty;
                                    $total_all += $subtotal;
                        ?>
                        <tr>
                            <td class="text-start ps-4">
                                <img src="<?= $item['image'] ?>" width="60" class="rounded me-2">
                                <span class="fw-bold"><?= $item['title'] ?></span>
                            </td>
                            <td><?= number_format($item['price'], 0, ',', '.') ?>₫</td>
                            <td>
                                <div class="quantity-control">
                                    <a href="xulygiohang.php?action=giam&id=<?= $id ?>" class="text-decoration-none btn-qty">-</a>
                                    <span><?= $qty ?></span>
                                    <a href="xulygiohang.php?action=tang&id=<?= $id ?>" class="text-decoration-none btn-qty">+</a>
                                </div>
                            </td>
                            <td class="text-danger fw-bold"><?= number_format($subtotal, 0, ',', '.') ?>₫</td>
                            <td>
                                <a href="xulygiohang.php?action=xoa&id=<?= $id ?>" 
                                   onclick="return confirm('Xóa truyện này khỏi giỏ hàng?')" 
                                   class="btn-delete text-decoration-none">
                                    <i class="fa-solid fa-trash-can"></i> Xóa
                                </a>
                            </td>
                        </tr>
                        <?php endif; endforeach; else: ?>
                        <tr><td colspan="5" class="py-5 text-muted">Giỏ hàng trống. <a href="index.php" class="text-decoration-none">Mua ngay!</a></td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex justify-content-between align-items-center bg-white p-4 shadow-sm rounded">
            <a href="index.php" class="btn btn-outline-secondary"><i class="fa-solid fa-arrow-left me-1"></i> Tiếp tục mua sắm</a>
            <div class="text-end">
                <h5 class="mb-0">Tổng thanh toán (<?= isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0 ?> sản phẩm): 
                    <span class="text-danger fs-3 fw-bold"><?= number_format($total_all, 0, ',', '.') ?>đ</span>
                </h5>
                <a href="thanhtoan.php" class="btn btn-danger btn-lg px-5 mt-3 shadow" style="background-color: #ee4d2d; border: none; text-decoration: none; line-height: 1.5;">Thanh toán</a>
            </div>
        </div>
    </div>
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
</body>
</html>