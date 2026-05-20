<?php
session_start();
include 'ketnoi.php';

// 1. Kiểm tra đăng nhập
if (!isset($_SESSION['id_user'])) {
    header("Location: dangnhap.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$message = "";

// 2. Xử lý khi người dùng nhấn nút "Lưu thay đổi"
if (isset($_POST['update_profile'])) {
    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $birthday = $_POST['birthday'];
    $gender = $_POST['gender'];

    // Xử lý upload ảnh đại diện
    if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] == 0) {
        $target_dir = "uploads/";
        
        // KIỂM TRA & TẠO THƯ MỤC: Tránh lỗi "No such file or directory"
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_extension = pathinfo($_FILES["avatar_file"]["name"], PATHINFO_EXTENSION);
        // Đặt tên file kết hợp ID và thời gian để tránh trùng lặp
        $avatar_name = "avatar_" . $id_user . "_" . time() . "." . $file_extension;
        $target_file = $target_dir . $avatar_name;

        if (move_uploaded_file($_FILES["avatar_file"]["tmp_name"], $target_file)) {
            // Cập nhật tên file ảnh vào Database
            mysqli_query($conn, "UPDATE users SET avatar='$avatar_name' WHERE id='$id_user'");
        }
    }

    // Cập nhật các thông tin cá nhân khác
    $sql_update = "UPDATE users SET 
                    fullname='$fullname', 
                    email='$email', 
                    phone='$phone', 
                    address='$address', 
                    birthday='$birthday', 
                    gender='$gender' 
                  WHERE id='$id_user'";
    
    if (mysqli_query($conn, $sql_update)) {
        $message = "<div class='alert alert-success shadow-sm'><i class='fa-solid fa-circle-check'></i> Cập nhật hồ sơ thành công!</div>";
    } else {
        $message = "<div class='alert alert-danger'>Lỗi cập nhật: " . mysqli_error($conn) . "</div>";
    }
}

// 3. Lấy dữ liệu mới nhất của người dùng
$sql_user = "SELECT * FROM users WHERE id = '$id_user'";
$res_user = mysqli_query($conn, $sql_user);
$user_data = mysqli_fetch_assoc($res_user);

// Thiết lập ảnh hiển thị (nếu rỗng thì dùng ảnh mặc định)
$avatar_path = !empty($user_data['avatar']) ? "uploads/" . $user_data['avatar'] : "https://via.placeholder.com/150";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hồ Sơ Của Tôi - Shop Manhwa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { margin: 0; padding: 0; font-family: 'Segoe UI', sans-serif; overflow-x: hidden; min-height: 100vh; }
        body::before {
            content: ""; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-image: url('hinh/mau2.jpg'); background-size: cover; background-repeat: no-repeat; 
            background-position: center; filter: blur(3px); z-index: -1; 
        }

        .profile-container { background: white; border-radius: 4px; box-shadow: 0 1px 2px rgba(0,0,0,0.1); padding: 30px; }
        .header-section { border-bottom: 1px solid #efefef; padding-bottom: 15px; margin-bottom: 25px; }
        .label-shopee { color: rgba(85, 85, 85, 0.8); text-align: right; font-size: 14px; padding-top: 8px; }
        .btn-shopee { background-color: #ee4d2d; color: white; border-radius: 2px; border: none; padding: 10px 25px; }
        .btn-shopee:hover { background-color: #d73211; color: white; }
        .avatar-circle { width: 120px; height: 120px; object-fit: cover; border-radius: 50%; border: 2px solid #eee; }
        .sidebar-link { text-decoration: none; color: #333; font-size: 14px; display: block; padding: 10px 0; }
        .sidebar-link.active { color: #ee4d2d; font-weight: bold; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3">
            <div class="d-flex align-items-center mb-4 ps-2">
                <img src="<?= $avatar_path ?>" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover; border: 1px solid #ddd;">
                <div class="ms-3 overflow-hidden">
                    <div class="fw-bold text-truncate"><?= htmlspecialchars($user_data['username']) ?></div>
                    <small class="text-muted"><i class="fa-solid fa-pencil"></i> Sửa hồ sơ</small>
                </div>
            </div>
            <div class="list-group list-group-flush shadow-sm rounded">
                <a href="profile.php" class="list-group-item list-group-item-action active"><i class="fa-regular fa-user me-2"></i> Hồ sơ của tôi</a>
                <a href="giohang.php" class="list-group-item list-group-item-action"><i class="fa-regular fa-file-lines me-2"></i> Đơn mua</a>
                <a href="index.php" class="list-group-item list-group-item-action text-success"><i class="fa-solid fa-house me-2"></i> Trang chủ</a>
            </div>
        </div>

        <!-- Form Hồ Sơ -->
        <div class="col-md-9">
            <div class="profile-container">
                <div class="header-section">
                    <h4 class="mb-1">Hồ Sơ Của Tôi</h4>
                    <p class="text-muted small mb-0">Quản lý thông tin hồ sơ để bảo mật tài khoản</p>
                </div>

                <?= $message ?>

                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <!-- Thông tin cá nhân -->
                        <div class="col-md-8 pe-md-5 border-end">
                            <div class="row mb-4">
                                <div class="col-sm-4 label-shopee">Tên đăng nhập</div>
                                <div class="col-sm-8 fw-bold py-2"><?= htmlspecialchars($user_data['username']) ?></div>
                            </div>
                            <div class="row mb-4 align-items-center">
                                <div class="col-sm-4 label-shopee">Họ và tên</div>
                                <div class="col-sm-8">
                                    <input type="text" name="fullname" class="form-control shadow-sm" value="<?= htmlspecialchars($user_data['fullname'] ?? '') ?>" placeholder="Nhập tên của bạn">
                                </div>
                            </div>
                            <div class="row mb-4 align-items-center">
                                <div class="col-sm-4 label-shopee">Email</div>
                                <div class="col-sm-8">
                                    <input type="email" name="email" class="form-control shadow-sm" value="<?= htmlspecialchars($user_data['email'] ?? '') ?>" placeholder="email@example.com">
                                </div>
                            </div>
                            <div class="row mb-4 align-items-center">
                                <div class="col-sm-4 label-shopee">Số điện thoại</div>
                                <div class="col-sm-8">
                                    <input type="text" name="phone" class="form-control shadow-sm" value="<?= htmlspecialchars($user_data['phone'] ?? '') ?>" placeholder="Nhập số điện thoại">
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-sm-4 label-shopee">Giới tính</div>
                                <div class="col-sm-8">
                                    <div class="form-check form-check-inline mt-1">
                                        <input class="form-check-input" type="radio" name="gender" value="Nam" <?= ($user_data['gender'] == 'Nam') ? 'checked' : '' ?>>
                                        <label class="form-check-label">Nam</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="gender" value="Nữ" <?= ($user_data['gender'] == 'Nữ') ? 'checked' : '' ?>>
                                        <label class="form-check-label">Nữ</label>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-4">
                                <div class="col-sm-4 label-shopee">Địa chỉ</div>
                                <div class="col-sm-8">
                                    <textarea name="address" id="address" class="form-control shadow-sm mb-2" rows="3" placeholder="Số nhà, tên đường, khu vực..."><?= htmlspecialchars($user_data['address'] ?? '') ?></textarea>
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="getLocation()">
                                        <i class="fa-solid fa-location-arrow me-1"></i> Sử dụng vị trí hiện tại
                                    </button>
                                    <span id="location-status" class="ms-2 small"></span>
                                </div>
                            </div>
                            <div class="row mb-4 align-items-center">
                                <div class="col-sm-4 label-shopee">Ngày sinh</div>
                                <div class="col-sm-8">
                                    <input type="date" name="birthday" class="form-control shadow-sm" value="<?= $user_data['birthday'] ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-4"></div>
                                <div class="col-sm-8">
                                    <button type="submit" name="update_profile" class="btn btn-shopee shadow">Lưu Thay Đổi</button>
                                </div>
                            </div>
                        </div>

                        <!-- Ảnh đại diện -->
                        <div class="col-md-4 text-center">
                            <div class="pt-4">
                                <img src="<?= $avatar_path ?>" id="previewAvatar" class="avatar-circle shadow-sm mb-3">
                                <div>
                                    <input type="file" name="avatar_file" id="avatarInput" class="d-none" accept="image/*">
                                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" onclick="document.getElementById('avatarInput').click()">Chọn Ảnh</button>
                                    <div class="text-muted mt-3 small">
                                        Dung lượng file tối đa 1 MB<br>Định dạng: .JPG, .PNG, .JPEG
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// 1. Xem trước ảnh ngay khi chọn
document.getElementById('avatarInput').onchange = function (evt) {
    const [file] = this.files;
    if (file) {
        document.getElementById('previewAvatar').src = URL.createObjectURL(file);
    }
};

// 2. Định vị vị trí hiện tại (Google Maps style)
function getLocation() {
    const status = document.getElementById('location-status');
    const addressArea = document.getElementById('address');

    if (!navigator.geolocation) {
        status.innerText = "Trình duyệt không hỗ trợ định vị.";
        return;
    }

    status.innerText = "Đang tìm vị trí...";
    status.className = "ms-2 small text-primary";

    navigator.geolocation.getCurrentPosition(async (position) => {
        const lat = position.coords.latitude;
        const lon = position.coords.longitude;

        try {
            // Sử dụng Nominatim (OpenStreetMap) để lấy địa chỉ từ tọa độ
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&addressdetails=1&accept-language=vi`);
            const data = await res.json();

            if (data.display_name) {
                addressArea.value = data.display_name;
                status.innerText = "Thành công!";
                status.className = "ms-2 small text-success";
            }
        } catch (e) {
            status.innerText = "Lỗi kết nối bản đồ.";
        }
    }, () => {
        status.innerText = "Bạn đã từ chối quyền truy cập vị trí.";
        status.className = "ms-2 small text-danger";
    });
}
</script>

</body>
</html>