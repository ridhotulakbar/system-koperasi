<?php
// index.php
session_start();
include 'koneksi.php'; // Menggunakan file koneksi standar

// JIKA SUDAH LOGIN: Diarahkan ke dashboard.php
if (isset($_SESSION['logged_in'])) {
    header("Location: dashboard.php"); 
    exit();
}

$error_message = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password']; 

    $query_user = "SELECT u.*, r.name AS role_name 
                   FROM users u 
                   JOIN roles r ON u.role_id = r.id 
                   WHERE u.username = '$username'";
    
    $result = mysqli_query($conn, $query_user);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);

        if ($row['status'] !== 'active') {
            $error_message = "Akun Anda dinonaktifkan. Silakan hubungi admin.";
        } else {
            // Pencocokan langsung teks biasa (plain text) agar aman saat development
            if ($password === $row['password']) {
                
                $_SESSION['logged_in'] = true;
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['username']  = $row['username'];
                $_SESSION['role_name'] = $row['role_name'];

                $user_id = $row['id'];
                mysqli_query($conn, "UPDATE users SET last_login_at = NOW() WHERE id = '$user_id'");

                // JIKA SUKSES LOGIN: Diarahkan ke dashboard.php
                header("Location: dashboard.php");
                exit();
            } else {
                $error_message = "Username atau password salah!";
            }
        }
    } else {
        $error_message = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Koperasi Merah Putih</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at 10% 20%, rgb(243, 243, 243) 0%, rgb(247, 247, 247) 90%), 
                        linear-gradient(135deg, rgba(220, 53, 69, 0.9) 0%, rgba(140, 24, 35, 1) 100%);
            background-blend-mode: multiply;
            height: 100vh;
            overflow: hidden;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 16px;
            transition: all 0.3s ease;
        }
        .login-card:hover {
            transform: translateY(-5px);
        }
        .form-control {
            border-radius: 10px;
            padding: 11px 15px;
            border: 1px solid #e0e0e0;
            background-color: #fcfcfc;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #dc3545;
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.15);
        }
        .btn-login {
            background: linear-gradient(135deg, #dc3545 0%, #bd2130 100%);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .btn-login:hover {
            background: linear-gradient(135deg, #bd2130 0%, #a71d2a 100%);
            box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
        }
        .brand-title {
            letter-spacing: 2px;
            font-size: 1.6rem;
        }
        .brand-subtitle {
            letter-spacing: 4px;
            font-size: 0.85rem;
            color: #6c757d;
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-11 col-sm-8 col-md-6 col-lg-4">
            
            <div class="card login-card shadow-2xl p-2">
                <div class="card-body p-4">
                    
                    <div class="text-center mb-4">
                        <div class="bg-danger-subtle text-danger d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 60px; height: 60px;">
                            <i class="bi bi-building-columns-fill fs-3"></i>
                        </div>
                        <h3 class="fw-bold text-danger brand-title mb-0">KOPERASI</h3>
                        <h6 class="fw-semibold brand-subtitle text-uppercase">Merah Putih</h6>
                    </div>

                    <?php if (!empty($error_message)) : ?>
                        <div class="alert alert-danger d-flex align-items-center justify-content-center gap-2 py-2.5 rounded-3 border-0 shadow-sm mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill small"></i>
                            <div class="fs-7 fw-medium" style="font-size: 0.85rem;">
                                <?php echo $error_message; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-dark mb-1">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small fw-bold text-dark mb-1">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="login" class="btn btn-login text-white fw-bold">
                                Masuk ke Sistem <i class="bi bi-arrow-right-short ms-1"></i>
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>

            <div class="text-center mt-4 text-white-50">
                <small class="fw-medium">&copy; 2026 Koperasi Merah Putih. All rights reserved.</small>
            </div>
            
        </div>
    </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>