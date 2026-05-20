<?php
session_start();
include 'ketnoi.php'; 

if (isset($_POST['btn_them'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = $_POST['price'];
    $discount = isset($_POST['discount']) ? $_POST['discount'] : 0; // Thêm dòng này
    $status = 1; 

    // Xử lý Upload Ảnh
    $image = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];
    
    $image_name = time() . '_' . $image;
    $target_dir = "../hinh/" . $image_name;
    $db_path = "hinh/" . $image_name; 

    if (move_uploaded_file($image_tmp, $target_dir)) {
        // Cập nhật câu lệnh SQL có thêm cột discount
        $sql = "INSERT INTO comics (title, category, price, discount, image, status) 
                VALUES ('$title', '$category', '$price', '$discount', '$db_path', '$status')";
        
        if (mysqli_query($conn, $sql)) {
            echo "<script>alert('Thêm truyện thành công!'); window.location='quanly_truyen.php';</script>";
        } else {
            echo "Lỗi: " . mysqli_error($conn);
        }
    } else {
        echo "Lỗi tải ảnh lên!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm Truyện Mới</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white text-center">
                        <h4 class="mb-0">THÊM TRUYỆN TRANH MỚI</h4>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label class="form-label fw-bold">Tên truyện</label>
                                <input type="text" name="title" class="form-control" required placeholder="Nhập tên truyện">
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Thể loại</label>
                                    <select name="category" class="form-select">
                                        <option value="Hành động">Hành động</option>
                                        <option value="Lãng mạn">Lãng mạn</option>
                                        <option value="Học đường">Học đường</option>
                                        <option value="Xuyên không">Xuyên không</option>
                                        <option value="Âu cổ">Âu cổ</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">Giảm giá (%)</label>
                                    <input type="number" name="discount" class="form-control" value="0" min="0" max="100">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Giá bán (VNĐ)</label>
                                <input type="number" name="price" class="form-control" required placeholder="Ví dụ: 50000">
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Ảnh bìa</label>
                                <input type="file" name="image" class="form-control" required accept="image/*">
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" name="btn_them" class="btn btn-success w-100 fw-bold">LƯU TRUYỆN</button>
                                <a href="quanly_truyen.php" class="btn btn-secondary w-100">QUAY LẠI</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>