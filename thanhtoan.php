<?php
session_start();
include 'ketnoi.php';

// >>> BẠN ĐIỀN THÔNG TIN NGÂN HÀNG CỦA BẠN (CHỦ SHOP) TẠI ĐÂY <<<
$YOUR_BANK_ID = "Vietcombank"; // Tên viết tắt ngân hàng (Ví dụ: Vietcombank, MBBank, VietinBank, BIDV...)
$YOUR_BANK_ACCOUNT = "1023456789"; // Số tài khoản ngân hàng của bạn
$YOUR_ACCOUNT_NAME = "NGUYEN VAN A"; // Tên chủ tài khoản của bạn (Viết hoa không dấu)

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['id_user'])) {
    header("Location: dangnhap.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// 2. Lấy thông tin khách hàng từ profile (đã lưu ở bước trước)
$sql_user = "SELECT fullname, phone, address FROM users WHERE id = '$id_user'";
$res_user = mysqli_query($conn, $sql_user);
$user_data = mysqli_fetch_assoc($res_user);

$address = $user_data['address'] ?? '';
$fullname = $user_data['fullname'] ?? 'Chưa thiết lập';
$phone = $user_data['phone'] ?? 'Chưa thiết lập';

// 3. Logic tính phí vận chuyển dựa trên địa chỉ
$shipping_fee = 30000; // Phí mặc định cho các tỉnh xa
$location_note = "";

if (!empty($address)) {
    // Chuyển địa chỉ về chữ thường để so sánh chính xác
    $address_lower = mb_strtolower($address, 'UTF-8');

    if (strpos($address_lower, 'hồ chí minh') !== false || strpos($address_lower, 'hcm') !== false) {
        $shipping_fee = 0; // Miễn phí khu vực nội thành HCM
        $location_note = "(Miễn phí vận chuyển nội thành)";
    } elseif (strpos($address_lower, 'bình dương') !== false || strpos($address_lower, 'đồng nai') !== false) {
        $shipping_fee = 15000; // Phí ưu đãi khu vực lân cận
        $location_note = "(Phí ưu đãi vùng lân cận)";
    }
}

// 4. Giả định lấy tổng tiền hàng từ giỏ hàng (Ví dụ: 320000)
$total_product_price = 320000; 
$final_total = $total_product_price + $shipping_fee;

// Tự động tạo nội dung chuyển khoản theo SĐT khách để bạn dễ quản lý đơn
$transfer_content = "TEAMMANHWA " . $phone;

// Tự động tạo link ảnh QR Code động theo chuẩn VietQR (Khách quét tự điền số tiền và nội dung)
$qr_url = "https://img.vietqr.io/image/{$YOUR_BANK_ID}-{$YOUR_BANK_ACCOUNT}-compact2.png?amount={$final_total}&addInfo=" . urlencode($transfer_content) . "&accountName=" . urlencode($YOUR_ACCOUNT_NAME);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán - TEAM MANHWA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; min-height: 100vh; }
        body::before {
            content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('hinh/mau2.jpg'); background-size: cover; background-repeat: no-repeat; 
            background-position: center; filter: blur(3px); z-index: -1; 
        }

        .checkout-container { background: rgba(255, 255, 255, 0.95); border-radius: 15px; padding: 30px; margin-top: 50px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .address-section { border: 1px dashed #ee4d2d; background: #fffcfb; padding: 20px; border-radius: 5px; margin-bottom: 25px; }
        .address-title { color: #ee4d2d; font-weight: bold; margin-bottom: 10px; }
        .product-table th { font-weight: normal; color: #888; }
        .btn-order { background-color: #ee4d2d; color: white; width: 100%; padding: 15px; font-weight: bold; border: none; border-radius: 5px; }
        .btn-order:hover { background-color: #d73211; }
        .line-decoration { height: 3px; width: 100%; background: repeating-linear-gradient(45deg, #45a2da, #45a2da 33px, #ffffff 33px, #ffffff 41px, #f16664 41px, #f16664 74px, #ffffff 74px, #ffffff 82px); margin-bottom: 20px; }

        /* CSS cho Phương thức thanh toán chuẩn Shopee */
        .payment-method-section { border-top: 1px solid #f1f1f1; padding-top: 20px; margin-bottom: 25px; }
        .payment-title { font-size: 1.1rem; font-weight: 500; color: #222; margin-bottom: 15px; }
        .payment-options { display: flex; gap: 15px; flex-wrap: wrap; margin-bottom: 15px; }
        .payment-item { position: relative; }
        .payment-item input[type="radio"] { position: absolute; opacity: 0; width: 0; height: 0; }
        .payment-label { 
            display: inline-block; padding: 10px 20px; border: 1px solid rgba(0,0,0,.09); 
            border-radius: 2px; cursor: pointer; background: #fff; user-select: none; transition: all 0.2s;
        }
        .payment-item input[type="radio"]:checked + .payment-label {
            border-color: #ee4d2d; color: #ee4d2d; background-color: #fffcfb;
        }
        .payment-item input[type="radio"]:checked + .payment-label::after {
            content: ""; position: absolute; right: 0; bottom: 0;
            width: 0; height: 0;
            border-style: solid; border-width: 0 0 12px 12px;
            border-color: transparent transparent #ee4d2d transparent;
        }
        .bank-info-box { background: #fffcfb; border: 1px dashed #ee4d2d; padding: 20px; border-radius: 4px; display: none; }
        .qr-code-img { max-width: 180px; width: 100%; height: auto; border: 1px solid #eee; padding: 5px; background: #fff; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="container mb-5">
    <form action="xulythanhtoan.php" method="POST" class="checkout-container mx-auto" style="max-width: 1000px;">
        <div class="d-flex align-items-center mb-3">
            <h3 class="text-primary fw-bold mb-0">TEAM MANHWA</h3>
            <span class="ms-3 fs-4 text-muted border-start ps-3">Thanh Toán</span>
        </div>

        <div class="line-decoration"></div>

        <div class="address-section">
            <div class="address-title"><i class="fa-solid fa-location-dot"></i> Địa Chỉ Nhận Hàng</div>
            <?php if (empty($address)): ?>
                <div class="text-center py-3">
                    <i class="fa-solid fa-map-location-dot fs-2 text-muted mb-2"></i><br>
                    Bạn chưa thiết lập địa chỉ. <a href="profile.php" class="text-decoration-none">Nhấn vào đây để thiết lập</a>
                </div>
            <?php else: ?>
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong><?= htmlspecialchars($fullname) ?> (<?= htmlspecialchars($phone) ?>)</strong>
                        <span class="ms-3 text-secondary"><?= htmlspecialchars($address) ?></span>
                    </div>
                    <a href="profile.php" class="text-primary text-decoration-none small">Thay đổi</a>
                </div>
            <?php endif; ?>
        </div>

        <table class="table product-table mb-4">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th class="text-center">Đơn giá</th>
                    <th class="text-center">Số lượng</th>
                    <th class="text-end">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Mười năm sau, kết hôn với kẻ thù không đội trời chung tập 1</td>
                    <td class="text-center">150.000đ</td>
                    <td class="text-center">1</td>
                    <td class="text-end fw-bold">150.000đ</td>
                </tr>
                <tr>
                    <td>Rồng Con Vực Dậy Gia Tộc Công Tước tập 1</td>
                    <td class="text-center">170.000đ</td>
                    <td class="text-center">1</td>
                    <td class="text-end fw-bold">170.000đ</td>
                </tr>
            </tbody>
        </table>

        <div class="payment-method-section">
            <div class="payment-title">Phương thức thanh toán</div>
            <div class="payment-options">
                <div class="payment-item">
                    <input type="radio" id="payment_cod" name="payment_method" value="COD" checked onclick="toggleBankInfo(false)">
                    <label for="payment_cod" class="payment-label">
                        <i class="fa-solid fa-money-bill-wave me-2 text-success"></i> Thanh toán khi nhận hàng (COD)
                    </label>
                </div>
                <div class="payment-item">
                    <input type="radio" id="payment_bank" name="payment_method" value="BANK" onclick="toggleBankInfo(true)">
                    <label for="payment_bank" class="payment-label">
                        <i class="fa-solid fa-credit-card me-2 text-primary"></i> Chuyển khoản ngân hàng
                    </label>
                </div>
            </div>

            <div id="bank_info_box" class="bank-info-box">
                <div class="row align-items-center">
                    <div class="col-md-7">
                        <p class="mb-2 fw-bold text-danger text-uppercase" style="font-size: 0.9rem;">
                            <i class="fa-solid fa-building-columns me-1"></i> Thông tin chuyển khoản của Shop:
                        </p>
                        <table class="table table-borderless table-sm mb-0 text-secondary" style="font-size: 0.95rem;">
                            <tr>
                                <td width="130"><strong>Ngân hàng:</strong></td>
                                <td><span class="text-dark fw-bold"><?= $YOUR_BANK_ID ?></span></td>
                            </tr>
                            <tr>
                                <td><strong>Số tài khoản:</strong></td>
                                <td><span class="text-dark fw-bold fs-5 text-primary"><?= $YOUR_BANK_ACCOUNT ?></span></td>
                            </tr>
                            <tr>
                                <td><strong>Chủ tài khoản:</strong></td>
                                <td><span class="text-dark text-uppercase"><?= $YOUR_ACCOUNT_NAME ?></span></td>
                            </tr>
                            <tr>
                                <td><strong>Số tiền:</strong></td>
                                <td><span class="text-danger fw-bold fs-5"><?= number_format($final_total, 0, ',', '.') ?>đ</span></td>
                            </tr>
                            <tr>
                                <td><strong>Nội dung CK:</strong></td>
                                <td><span class="badge bg-danger fs-6"><?= $transfer_content ?></span></td>
                            </tr>
                        </table>
                        <small class="text-muted d-block mt-2"><i>* Vui lòng chuyển đúng số tiền và nội dung để hệ thống tự động duyệt đơn hàng nhanh nhất.</i></small>
                    </div>
                    <div class="col-md-5 text-center border-start">
                        <p class="small text-muted mb-2 fw-bold">Quét mã QR để thanh toán nhanh</p>
                        <img src="<?= $qr_url ?>" alt="VietQR Code" class="qr-code-img">
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-end">
            <div class="col-md-5">
                <div class="p-4 bg-light rounded shadow-sm">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tổng tiền hàng:</span>
                        <span><?= number_format($total_product_price, 0, ',', '.') ?>đ</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Phí vận chuyển:</span>
                        <span>
                            <?= ($shipping_fee == 0) ? "Miễn phí" : number_format($shipping_fee, 0, ',', '.') . "đ" ?>
                            <br><small class="text-success float-end"><?= $location_note ?></small>
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-4 mt-3 pt-3 border-top">
                        <span class="fs-5">Tổng thanh toán:</span>
                        <span class="fs-4 fw-bold text-danger"><?= number_format($final_total, 0, ',', '.') ?>đ</span>
                    </div>
                    
                    <button type="submit" class="btn btn-order" <?= empty($address) ? 'disabled' : '' ?>>ĐẶT HÀNG NGAY</button>
                    <?php if (empty($address)): ?>
                        <small class="text-danger mt-2 d-block text-center">* Vui lòng cập nhật địa chỉ để đặt hàng</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function toggleBankInfo(show) {
    const bankBox = document.getElementById('bank_info_box');
    if (show) {
        bankBox.style.display = 'block';
    } else {
        bankBox.style.display = 'none';
    }
}
</script>

</body>
</html>