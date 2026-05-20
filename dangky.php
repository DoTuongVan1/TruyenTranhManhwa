<?php
session_start();
include 'ketnoi.php';
$error = "";

if (isset($_POST['register'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']); 
    $pass = $_POST['password'];
    $repass = $_POST['repassword'];

    
    if ($pass !== $repass) {
        $error = "Mật khẩu nhập lại không khớp!";
    } else {
        
        $check_user = "SELECT * FROM users WHERE username = '$user'";
        $res = mysqli_query($conn, $check_user);

        if (mysqli_num_rows($res) > 0) {
            $error = "Tên đăng nhập đã tồn tại!";
        } else {
            $hashed_pass = password_hash($pass, PASSWORD_DEFAULT);
            
            
            $sql = "INSERT INTO users (username, password, email, phone) VALUES ('$user', '$hashed_pass', '$email', '$phone')";
            
            if (mysqli_query($conn, $sql)) {
                echo "<script>alert('Đăng ký thành công!'); window.location='dangnhap.php';</script>";
            } else {
                $error = "Lỗi hệ thống: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký - TEAM COLD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        
        .bg-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: url('hinh/mau2.jpg');
            background-size: cover;
            background-position: center;
            filter: blur(3px);
            z-index: -1;
            transform: scale(1.1);
        }

       
        .wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-card {
            width: 100%;
            max-width: 450px;
            padding: 35px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: rgba(0, 0, 0, 0.3) 0px 19px 38px, rgba(0, 0, 0, 0.22) 0px 15px 12px;
            z-index: 1;
        }

        
        .password-relative {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
        }
        .toggle-password:hover { color: #0d6efd; }
    </style>
</head>
<body>

    <div class="bg-container"></div>

    <div class="wrapper">
        <div class="register-card">
            <h3 class="text-center mb-4 fw-bold">ĐĂNG KÝ TÀI KHOẢN</h3>
            
            <?php if($error): ?>
                <div class="alert alert-danger p-2 small text-center"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control form-control-sm" required placeholder="Ví dụ: teamcold123">
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Email</label>
                        <input type="email" name="email" class="form-control form-control-sm" required placeholder="name@gmail.com">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Số điện thoại</label>
                        <input type="text" name="phone" class="form-control form-control-sm" required placeholder="098xxx...">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-bold">Mật khẩu</label>
                    <div class="password-relative">
                        <input type="password" name="password" id="password" class="form-control form-control-sm" required>
                        <i class="fa-solid fa-eye toggle-password" onclick="togglePass('password', this)"></i>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small fw-bold">Nhập lại mật khẩu</label>
                    <div class="password-relative">
                        <input type="password" name="repassword" id="repassword" class="form-control form-control-sm" required>
                        <i class="fa-solid fa-eye toggle-password" onclick="togglePass('repassword', this)"></i>
                    </div>
                </div>

                <button type="submit" name="register" class="btn btn-primary w-100 fw-bold py-2">ĐĂNG KÝ NGAY</button>
                
                <div class="text-center mt-3 small">
                    Đã có tài khoản? <a href="dangnhap.php" class="text-decoration-none fw-bold">Đăng nhập</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        
        function togglePass(id, icon) {
            const input = document.getElementById(id);
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = "password";
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>