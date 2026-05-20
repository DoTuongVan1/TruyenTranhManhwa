<?php
session_start();
include 'ketnoi.php'; 
$error = "";

if (isset($_POST['login'])) {
    $user = mysqli_real_escape_string($conn, $_POST['username']);
    $pass = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$user'";
    $res = mysqli_query($conn, $sql);

    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        
        if (password_verify($pass, $row['password'])) {
            // --- QUAN TRỌNG: Phải lưu ID để file themgiohang.php kiểm tra được ---
            $_SESSION['id_user'] = $row['id']; 
            $_SESSION['user'] = $row['username'];
            $_SESSION['fullname'] = $row['fullname']; 
            
            header("Location: index.php");
            exit();
        } else {
            $error = "Mật khẩu không chính xác!";
        }
    } else {
        $error = "Tên đăng nhập không tồn tại!";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập - TEAM COLD</title>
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
            top: 0; left: 0; width: 100%; height: 100%;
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

        .login-card {
            border-radius: 15px;
            background-color: rgba(255, 255, 255, 0.95);
            width: 100%;
            max-width: 400px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        
        .password-group {
            position: relative;
        }

        .password-group input {
            padding-right: 45px; 
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            font-size: 18px;
            z-index: 10;
        }

        .toggle-password:hover {
            color: #0d6efd;
        }
    </style>
</head>
<body>

    <div class="bg-container"></div>

    <div class="wrapper">
        <div class="login-card">
            <h3 class="text-center mb-4 fw-bold">ĐĂNG NHẬP</h3>
            
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Tên đăng nhập</label>
                    <input type="text" name="username" class="form-control" required placeholder="Nhập tài khoản">
                </div>
                
                <div class="mb-3">
                    <label class="form-label small fw-bold">Mật khẩu</label>
                    <div class="password-group">
                        <input type="password" name="password" id="password" class="form-control" required placeholder="Nhập mật khẩu">
                        <i class="fa-solid fa-eye-slash toggle-password" id="eyeIcon"></i>
                    </div>
                </div>

                <button type="submit" name="login" class="btn btn-primary w-100 mt-2 fw-bold">Đăng nhập</button>
                
                <div class="text-center mt-4">
                    <p class="small mb-0">Chưa có tài khoản? <a href="dangky.php" class="text-decoration-none fw-bold">Đăng ký ngay</a></p>
                </div>
            </form>
        </div>
    </div>

    <script>
        const eyeIcon = document.querySelector('#eyeIcon');
        const passwordInput = document.querySelector('#password');

        eyeIcon.addEventListener('click', function () {
            
            const isPassword = passwordInput.getAttribute('type') === 'password';
            
            
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            
            
            this.classList.toggle('fa-eye-slash');
            this.classList.toggle('fa-eye');
        });
    </script>

</body>
</html>