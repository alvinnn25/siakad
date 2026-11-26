<?php
session_start();
require_once 'config.php';

// Jika sudah login, langsung arahkan ke dashboard
if (isset($_SESSION['user_login'])) {
    header("Location: index.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Mengambil data user berdasarkan username
    $stmt = $conn->prepare("SELECT username, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Pengecekan password (disesuaikan dengan praktikum teks biasa)
        if ($password === $row['password']) {
            $_SESSION['user_login'] = $row['username'];
            header("Location: index.php");
            exit();
        } else {
            $error = "Password yang Anda masukkan salah.";
        }
    } else {
        $error = "Username tidak ditemukan di sistem.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS Khusus Halaman Login */
        body { 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            min-height: 100vh; 
            margin: 0;
            background-color: var(--bg-color);
        }
        
        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .brand-title {
            text-align: center;
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: -1px;
            margin-bottom: 30px;
        }

        .login-card {
            background: var(--surface);
            padding: 40px 35px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid rgba(226, 232, 240, 0.6);
        }

        .login-card h2 {
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .login-card p.subtitle {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            background-color: #F8FAFC;
            color: var(--text-main);
            transition: all 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background-color: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            font-size: 1rem;
            margin-top: 10px;
            border-radius: 8px;
        }

        .alert {
            background-color: #FEF2F2;
            color: #DC2626;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-bottom: 20px;
            border: 1px solid #FCA5A5;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>

<div class="login-wrapper">
    <div class="brand-title">SIAKAD.</div>
    
    <div class="login-card">
        <h2>Selamat Datang Kembali</h2>
        <p class="subtitle">Silakan masuk ke akun administrator Anda</p>
        
        <?php if ($error): ?>
            <div class="alert">
                <span>⚠️</span> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-login">Masuk ke Dashboard</button>
        </form>
        
        <p style="text-align: center; margin-top: 25px; font-size: 0.85rem; color: var(--text-muted);">
        </p>
    </div>
</div>

</body>
</html>