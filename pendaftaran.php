<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user_login'])) { header("Location: login.php"); exit(); }

$success_msg = "";
$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim = trim($_POST['nim']);
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $gender = trim($_POST['gender']);
    $prodi = trim($_POST['prodi']);
    $tglLahir = trim($_POST['tgl_lahir']);

    // Mencegah error duplikasi jika NIM sudah ada
    $cek_nim = $conn->prepare("SELECT nim FROM mahasiswa WHERE nim = ?");
    $cek_nim->bind_param("s", $nim);
    $cek_nim->execute();
    $cek_nim->store_result();

    if ($cek_nim->num_rows > 0) {
        $error_msg = "Gagal menyimpan: NIM '$nim' sudah terdaftar di dalam sistem!";
    } else {
        $stmt = $conn->prepare("INSERT INTO mahasiswa (nim, nama, email, gender, prodi, tgl_lahir) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $nim, $nama, $email, $gender, $prodi, $tglLahir);
        
        if ($stmt->execute()) {
            $success_msg = "Data mahasiswa atas nama $nama berhasil ditambahkan!";
        } else {
            $error_msg = "Terjadi kesalahan sistem: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Mahasiswa - SIAKAD</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS Khusus Form Pendaftaran */
        .form-wrapper { max-width: 850px; }
        
        /* Grid 2 Kolom untuk Form */
        .form-grid { 
            display: grid; 
            grid-template-columns: 1fr 1fr; 
            gap: 20px; 
        }

        @media (max-width: 650px) { 
            .form-grid { grid-template-columns: 1fr; } 
        }
        
        .form-group { margin-bottom: 20px; }
        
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
        
        /* Styling Panah Dropdown */
        select.form-control { 
            appearance: none; 
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748B' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e"); 
            background-repeat: no-repeat; 
            background-position: right 16px center; 
            background-size: 12px; 
        }
        
        .alert { 
            padding: 16px; 
            border-radius: 8px; 
            margin-bottom: 25px; 
            font-size: 0.95rem; 
            display: flex; 
            align-items: center; 
            gap: 12px; 
        }
        .alert-success { background-color: #ECFDF5; color: #047857; border: 1px solid #A7F3D0; }
        .alert-error { background-color: #FEF2F2; color: #DC2626; border: 1px solid #FCA5A5; }
        .error-text { color: #DC2626; font-size: 0.85rem; margin-top: 6px; display: none; font-weight: 500; }
        
        .form-actions {
            margin-top: 15px; 
            border-top: 1px solid var(--border-color); 
            padding-top: 25px; 
            display: flex; 
            justify-content: flex-end; 
            gap: 15px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">SIAKAD.</a>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="data_mahasiswa.php">Data Mahasiswa</a>
            <a href="pendaftaran.php" class="active">Pendaftaran</a>
            <a href="profile.php">Profil</a>
            <a href="logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;">Logout</a>
        </div>
    </nav>

    <div class="container form-wrapper">
        <div class="page-header">
            <h1>Pendaftaran Mahasiswa Baru</h1>
            <p>Silakan isi formulir di bawah ini dengan data diri mahasiswa yang valid.</p>
        </div>

        <div class="card">
            <?php if ($success_msg): ?>
                <div class="alert alert-success"><span>✅</span> <?php echo $success_msg; ?></div>
            <?php endif; ?>
            
            <?php if ($error_msg): ?>
                <div class="alert alert-error"><span>⚠️</span> <?php echo $error_msg; ?></div>
            <?php endif; ?>

            <form id="regForm" method="POST">
                <div class="form-grid">
                    <!-- Kolom Kiri -->
                    <div>
                        <div class="form-group">
                            <label>Nomor Induk Mahasiswa (NIM)</label>
                            <input type="text" name="nim" class="form-control" placeholder="Contoh: 2401005" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" placeholder="Nama sesuai KTP/Ijazah" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Alamat Email</label>
                            <input type="email" name="email" id="email" class="form-control" placeholder="email@kampus.ac.id" required autocomplete="off">
                            <div id="emailErr" class="error-text">Format email tidak valid!</div>
                        </div>
                    </div>
                    
                    <!-- Kolom Kanan -->
                    <div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="gender" class="form-control" required>
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Program Studi</label>
                            <input type="text" name="prodi" class="form-control" placeholder="Contoh: Teknik Informatika" required autocomplete="off">
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" class="form-control" required>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="reset" class="btn" style="background: #F1F5F9; color: var(--text-muted);">Reset Form</button>
                    <button type="submit" class="btn btn-primary" style="padding: 10px 24px; background: #10B981;">Simpan Mahasiswa</button>
                </div>
            </form>
        </div>
    </div>

<script>
// Validasi Email Sederhana di Sisi Client
document.getElementById('regForm').addEventListener('submit', function(e) {
    let email = document.getElementById('email').value;
    let emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    let emailErr = document.getElementById('emailErr');
    
    if (!emailRegex.test(email)) {
        e.preventDefault(); // Hentikan proses simpan
        emailErr.style.display = 'block';
        document.getElementById('email').style.borderColor = '#DC2626';
    } else {
        emailErr.style.display = 'none';
        document.getElementById('email').style.borderColor = 'var(--border-color)';
    }
});
</script>
</body>
</html>