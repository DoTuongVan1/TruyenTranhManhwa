<?php
session_start();
include 'ketnoi.php'; 

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT * FROM comics WHERE id = $id";
    $query = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
    } else {
        die("Truyện không tồn tại!");
    }
} else {
    die("Không có ID truyện để sửa!");
}

if (isset($_POST['btn_capnhat'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $price = $_POST['price'];
    $discount = $_POST['discount']; // Lấy giá trị discount từ form
    $status = $_POST['status'];
    $image_path = $row['image'];

    if (!empty($_FILES['image']['name'])) {
        $file_name = time() . '_' . $_FILES['image']['name'];
        // Lưu ý: Sửa đường dẫn move cho đúng thư mục của Vân
        move_uploaded_file($_FILES['image']['tmp_name'], '../hinh/' . $file_name);
        $image_path = 'hinh/' . $file_name;
    }

    // Cập nhật câu lệnh UPDATE có thêm discount
    $sql_update = "UPDATE comics SET title='$title', category='$category', price='$price', discount='$discount', image='$image_path', status='$status' WHERE id=$id";
    
    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('Sửa thành công!'); window.location='quanly_truyen.php';</script>";
        exit();
    } else {
        echo "Lỗi: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa truyện</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light p-5">
    <div class="container card shadow p-4" style="max-width: 700px;">
        <h3 class="text-center text-warning fw-bold mb-4">CHỈNH SỬA TRUYỆN</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="fw-bold">Tên truyện:</label>
                <input type="text" name="title" class="form-control" value="<?php echo $row['title']; ?>" required>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Thể loại:</label>
                    <input type="text" name="category" class="form-control" value="<?php echo $row['category']; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Giá bán:</label>
                    <input type="number" name="price" class="form-control" value="<?php echo $row['price']; ?>">
                </div>
                <div class="col-md-4 mb-3">
                    <label class="fw-bold">Giảm giá (%):</label>
                    <input type="number" name="discount" class="form-control" value="<?php echo isset($row['discount']) ? $row['discount'] : 0; ?>" min="0" max="100">
                </div>
            </div>
            <div class="mb-3">
                <label class="fw-bold">Ảnh hiện tại:</label><br>
                <img src="../<?php echo $row['image']; ?>" width="100" class="mb-2 border shadow-sm rounded" onerror="this.src='../hinh/no-image.jpg'">
                <input type="file" name="image" class="form-control">
                <small class="text-muted">Để trống nếu không muốn thay đổi ảnh.</small>
            </div>
            <div class="mb-4">
                <label class="fw-bold">Trạng thái:</label>
                <select name="status" class="form-select">
                    <option value="1" <?php if($row['status']==1) echo 'selected'; ?>>Hiển thị</option>
                    <option value="0" <?php if($row['status']==0) echo 'selected'; ?>>Ẩn</option>
                </select>
            </div>
            <div class="text-center d-flex gap-2">
                <a href="quanly_truyen.php" class="btn btn-secondary w-100">Hủy</a>
                <button type="submit" name="btn_capnhat" class="btn btn-primary w-100 fw-bold">LƯU THAY ĐỔI</button>
            </div>
        </form>
    </div>
</body>
</html>