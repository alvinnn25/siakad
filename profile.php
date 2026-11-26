<?php
session_start();
if (!isset($_SESSION['user_login'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Mahasiswa - SIAKAD</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">SIAKAD.</a>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="data_mahasiswa.php">Data Mahasiswa</a>
            <a href="pendaftaran.php">Pendaftaran</a>
            <a href="profile.php" class="active">Profil</a>
            <a href="logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Profil Saya</h1>
            <p>Informasi detail akun dan identitas akademik.</p>
        </div>

        <div class="card profile-wrapper">
            <!-- Ganti src URL di bawah ini dengan foto asli jika ada, contoh: src="foto-saya.jpg" -->
            <img src="foto-profil.jpeg" alt="Foto Profil" class="profile-photo">
            
            <div class="profile-text">
                <h2>Muhamad Alfiansyah</h2>
                <p>Mahasiswa Aktif • Angkatan 2024</p>
                <div style="margin-top: 15px;">
                    <span class="badge">NIM: 2401001</span>
                    <span class="badge" style="background: #F3F4F6; color: var(--text-main);">Teknik Informatika</span>
                </div>
            </div>
        </div>

        <div class="card">
            <h3 style="font-size: 1.25rem; margin-bottom: 15px;">Mata Kuliah Diambil</h3>
            <ul style="list-style: none;">
                <li style="padding: 12px 0; border-bottom: 1px solid var(--border-color); color: var(--text-muted);">📚 Praktek Pemrograman Web</li>
                <li style="padding: 12px 0; border-bottom: 1px solid var(--border-color); color: var(--text-muted);">💻 Sistem Basis Data</li>
                <li style="padding: 12px 0; border-bottom: 1px solid var(--border-color); color: var(--text-muted);">⚙️ Struktur Data & Algoritma</li>
                <li style="padding: 12px 0; color: var(--text-muted);">🌐 Jaringan Komputer</li>
            </ul>
        </div>
    </div>
</body>
</html>