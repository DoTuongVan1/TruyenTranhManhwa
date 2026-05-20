<?php
session_start();
include 'ketnoi.php'; 

$sql = "SELECT * FROM comics ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Lỗi truy vấn database: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Truyện Tranh - Team Manhwa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { --primary-color: #0d6efd; --dark-bg: #212529; }
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Arial, sans-serif; }
        .table-container { background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); overflow: hidden; }
        .table thead { background-color: var(--dark-bg); color: white; }
        .comic-img { width: 55px; height: 75px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd; }
        .price-tag { color: #dc3545; font-weight: 600; }
        .status-badge { font-size: 0.8rem; padding: 5px 12px; border-radius: 20px; }
        .header-section { background: white; padding: 20px; border-radius: 12px; margin-bottom: 25px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }

        /* Style cho ô nhập giảm giá trực tiếp */
        .input-discount {
            width: 60px;
            text-align: center;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-weight: bold;
            color: #28a745;
        }
        .input-discount:focus {
            border-color: #28a745;
            outline: none;
            box-shadow: 0 0 5px rgba(40, 167, 69, 0.3);
        }

        .qty-group { display: flex; align-items: center; gap: 5px; justify-content: center; }
        .btn-qty { width: 28px; height: 28px; padding: 0; border-radius: 6px; display: flex; align-items: center; justify-content: center; border: 1px solid #dee2e6; background: #fff; }
        .qty-num { min-width: 25px; text-align: center; font-weight: bold; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="header-section d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-0 text-uppercase"><i class="fa-solid fa-list-check me-2"></i> Danh sách truyện</h2>
            <p class="text-muted mb-0">Quản lý trực tiếp Giảm giá & Số lượng</p>
        </div>
        <div class="d-flex gap-2">
            <a href="index.php" class="btn btn-outline-secondary"><i class="fa-solid fa-house"></i> Trang chủ</a>
            <a href="them_truyen.php" class="btn btn-primary fw-bold"><i class="fa-solid fa-plus-circle me-1"></i> Thêm truyện mới</a>
        </div>
    </div>

    <div class="table-container">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4" width="8%">ID</th>
                    <th width="10%">Ảnh</th>
                    <th width="22%">Tên truyện</th>
                    <th width="12%">Giá bán</th>
                    <th width="12%" class="text-center">Giảm giá (%)</th>
                    <th width="12%" class="text-center">Số lượng</th>
                    <th width="12%">Trạng thái</th>
                    <th class="text-center" width="12%">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="ps-4 fw-bold text-muted">#<?= $row['id'] ?></td>
                        <td><img src="<?= $row['image'] ?>" class="comic-img" onerror="this.src='hinh/no-image.jpg'"></td>
                        <td class="fw-bold"><?= htmlspecialchars($row['title']) ?></td>
                        <td><span class="price-tag"><?= number_format($row['price'], 0, ',', '.') ?>đ</span></td>
                        
                        <td class="text-center">
                            <input type="number" 
                                   class="input-discount update-discount" 
                                   data-id="<?= $row['id'] ?>" 
                                   value="<?= isset($row['discount']) ? $row['discount'] : 0 ?>" 
                                   min="0" max="100"> %
                        </td>

                        <td>
                            <div class="qty-group">
                                <button type="button" class="btn-qty text-danger btn-update-qty" data-id="<?= $row['id'] ?>" data-action="decrease">
                                    <i class="fa-solid fa-minus fa-xs"></i>
                                </button>
                                <span class="qty-num" id="qty-<?= $row['id'] ?>"><?= $row['quantity'] ?? 0 ?></span>
                                <button type="button" class="btn-qty text-success btn-update-qty" data-id="<?= $row['id'] ?>" data-action="increase">
                                    <i class="fa-solid fa-plus fa-xs"></i>
                                </button>
                            </div>
                        </td>

                        <td>
                            <span class="badge <?= $row['status'] == 1 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?> status-badge">
                                <?= $row['status'] == 1 ? 'Hiển thị' : 'Ẩn' ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="sua_truyen.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning"><i class="fa-solid fa-pen-to-square"></i></a>
                                <a href="xoa_truyen.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Xóa truyện này?')"><i class="fa-solid fa-trash"></i></a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // 1. XỬ LÝ CẬP NHẬT GIẢM GIÁ KHI THAY ĐỔI SỐ
    $('.update-discount').on('change', function() {
        const input = $(this);
        const id = input.data('id');
        const discountValue = input.val();

        // Hiệu ứng đổi màu để báo đang lưu
        input.css('background-color', '#fff3cd');

        $.ajax({
            url: 'update_discount_ajax.php', // File xử lý SQL
            type: 'POST',
            data: { id: id, discount: discountValue },
            dataType: 'json',
            success: function(res) {
                if(res.success) {
                    input.css('background-color', '#d4edda'); // Xanh lá nếu thành công
                    setTimeout(() => input.css('background-color', '#fff'), 500);
                } else {
                    alert('Lỗi: ' + res.message);
                    input.css('background-color', '#f8d7da');
                }
            }
        });
    });

    // 2. XỬ LÝ CẬP NHẬT SỐ LƯỢNG (Giữ nguyên của Vân)
    $('.btn-update-qty').click(function() {
        const btn = $(this);
        const id = btn.data('id');
        const action = btn.data('action');
        const display = $('#qty-' + id);
        display.css('opacity', '0.5');

        $.ajax({
            url: 'update_quantity.php',
            type: 'POST',
            data: { id: id, action: action },
            dataType: 'json',
            success: function(res) {
                display.css('opacity', '1');
                if(res.success) { display.text(res.new_qty); }
            }
        });
    });
});
</script>
</body>
</html>