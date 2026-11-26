<?php
session_start();
if (!isset($_SESSION['user_login'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SIAKAD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">SIAKAD.</a>
        <div class="nav-links">
            <a href="index.php" class="active">Dashboard</a>
            <a href="data_mahasiswa.php">Data Mahasiswa</a>
            <a href="pendaftaran.php">Pendaftaran</a>
            <a href="profile.php">Profil</a>
            <a href="logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <!-- Judul Halaman yang Jelas -->
        <div class="page-header">
            <h1>Dashboard</h1>
            <p>Tinjauan sistem informasi akademik mahasiswa Anda hari ini.</p>
        </div>

        <div class="card">
            <h2 style="font-size: 1.5rem; margin-bottom: 10px;">Selamat Datang, <?php echo htmlspecialchars($_SESSION['user_login']); ?>! 👋</h2>
            <p style="color: var(--text-muted); margin-bottom: 25px;">Anda login sebagai administrator sistem. Gunakan menu navigasi di atas untuk mengelola data akademik, mendaftarkan mahasiswa baru, atau mengecek profil.</p>
            
            <div class="grid-2">
                <div class="card" style="background: #F8FAFC; border: none; box-shadow: none;">
                    <h3 style="color: var(--primary); font-size: 1.1rem;">Akses Cepat</h3>
                    <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 15px;">Kelola basis data mahasiswa.</p>
                    <a href="data_mahasiswa.php" class="btn btn-primary">Lihat Data Mahasiswa</a>
                </div>
                <div class="card" style="background: #F8FAFC; border: none; box-shadow: none;">
                    <h3 style="color: var(--primary); font-size: 1.1rem;">Pendaftaran</h3>
                    <p style="font-size: 0.9rem; color: var(--text-muted); margin-bottom: 15px;">Input data mahasiswa baru.</p>
                    <a href="pendaftaran.php" class="btn btn-primary" style="background: #10B981;">Tambah Mahasiswa</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>