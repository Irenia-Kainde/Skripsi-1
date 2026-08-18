<?php
session_start();
ob_start();
include 'config.php';

// Jika sudah login sebagai admin, balikkan ke index
if (isset($_SESSION['login']) && $_SESSION['role'] === 'admin') {
    header("Location: index.php");
    exit;
}

$error = false;
$error_inactive = false;

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        
        // Cek apakah akun non-aktif
        if ($row['flag_active'] == 0) {
            $error_inactive = true;
        } else {
            // Cek password
            if ($password === $row['password']) {
                $_SESSION['login']    = true;
                $_SESSION['role']     = $row['role']; 
                $_SESSION['username'] = $row['username'];
                
                header("Location: index.php?page=dashboard");
                exit;
            }
            $error = true;
        }
    } else {
        $error = true;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Monitoring Beras</title>
    <!-- Google Fonts: Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        html, body {
            height: 100%;
            width: 100%;
            margin: 0;
            padding: 0;
        }
        body {
            /* Modern gradient background */
            background: linear-gradient(135deg, #198754 0%, #20c997 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        /* Background decorative circles */
        .bg-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            z-index: 0;
        }
        .shape1 { width: 300px; height: 300px; top: -100px; left: -100px; }
        .shape2 { width: 500px; height: 500px; bottom: -150px; right: -150px; }
        .shape3 { width: 200px; height: 200px; top: 40%; left: 60%; }

        .login-container {
            width: 100%;
            max-width: 420px;
            margin: auto;
            padding: 20px;
            position: relative;
            z-index: 1;
            animation: slideUp 0.8s ease-out forwards;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 40px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .login-header img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-bottom: 20px;
            filter: drop-shadow(0 5px 10px rgba(0,0,0,0.1));
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }

        .login-header h3 {
            font-weight: 700;
            color: #198754;
            margin-bottom: 5px;
            font-size: 1.5rem;
            letter-spacing: 0.5px;
        }

        .login-header p {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 30px;
        }

        .form-floating > .form-control {
            border-radius: 12px;
            border: 2px solid #e9ecef;
            padding: 1rem 1.25rem;
            height: calc(3.5rem + 2px);
            background-color: #f8f9fa;
            transition: all 0.3s;
        }

        .form-floating > .form-control:focus {
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.1);
            background-color: #ffffff;
        }

        .form-floating > label {
            padding: 1rem 1.25rem;
            color: #6c757d;
            z-index: 2;
        }

        .input-icon-wrapper {
            position: relative;
            margin-bottom: 20px;
        }

        .input-icon-wrapper i {
            position: absolute;
            top: 50%;
            right: 1.25rem;
            transform: translateY(-50%);
            color: #adb5bd;
            transition: color 0.3s;
            z-index: 3;
        }

        .form-control:focus ~ i {
            color: #198754;
        }

        .btn-login {
            background: linear-gradient(135deg, #198754 0%, #146c43 100%);
            color: white;
            font-weight: 600;
            border-radius: 12px;
            padding: 14px;
            width: 100%;
            border: none;
            font-size: 1rem;
            letter-spacing: 1px;
            transition: all 0.3s;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(25, 135, 84, 0.3);
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(25, 135, 84, 0.4);
            color: white;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #6c757d;
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s;
        }

        .back-link:hover {
            color: #198754;
            transform: translateX(-3px);
        }

        .alert {
            border-radius: 12px;
            border: none;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <!-- Decorative shapes -->
    <div class="bg-shape shape1"></div>
    <div class="bg-shape shape2"></div>
    <div class="bg-shape shape3"></div>

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <img src="logo.png" alt="Logo">
                <h3>LOGIN PORTAL</h3>
                <p>Dinas Pangan Kota Tomohon</p>
            </div>

            <?php if ($error) : ?>
                <div class="alert alert-danger alert-dismissible fade show text-start" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><strong>Login Gagal!</strong><br>
                    <small>Username atau password yang Anda masukkan salah.</small>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if ($error_inactive) : ?>
                <div class="alert alert-warning alert-dismissible fade show text-start" role="alert">
                    <i class="fas fa-user-lock me-2"></i><strong>Akun Diblokir!</strong><br>
                    <small>Akun Anda telah dinonaktifkan oleh Administrator. Hubungi pihak terkait.</small>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="input-icon-wrapper form-floating">
                    <input type="text" class="form-control" id="username" name="username" placeholder="Username" required autocomplete="off">
                    <label for="username">Username</label>
                    <i class="fas fa-user"></i>
                </div>
                
                <div class="input-icon-wrapper form-floating">
                    <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                    <label for="password">Password</label>
                    <i class="fas fa-lock"></i>
                </div>

                <button type="submit" name="login" class="btn btn-login">
                    LOGIN <i class="fas fa-arrow-right ms-2"></i>
                </button>
            </form>

            <a href="user.php" class="back-link">
                <i class="fas fa-arrow-left me-1"></i> Kembali ke Beranda
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>