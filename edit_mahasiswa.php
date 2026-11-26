<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_login'])) { header("Location: login.php"); exit(); }

$error = "";
$id = $_GET['id'] ?? null;
if (!$id) { header("Location: data_mahasiswa.php"); exit(); }

$stmt = $conn->prepare("SELECT * FROM mahasiswa WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) { header("Location: data_mahasiswa.php"); exit(); }

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nim      = trim($_POST['nim']);
    $nama     = trim($_POST['nama']);
    $email    = trim($_POST['email']);
    $gender   = trim($_POST['gender']);
    $prodi    = trim($_POST['prodi']);
    $tglLahir = trim($_POST['tgl_lahir']);

    $updateStmt = $conn->prepare("UPDATE mahasiswa SET nim = ?, nama = ?, email = ?, gender = ?, prodi = ?, tgl_lahir = ? WHERE id = ?");
    $updateStmt->bind_param("ssssssi", $nim, $nama, $email, $gender, $prodi, $tglLahir, $id);

    if ($updateStmt->execute()) {
        header("Location: data_mahasiswa.php?msg=updated");
        exit();
    } else {
        $error = "Gagal memperbarui data: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa - SIAKAD</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-wrapper { max-width: 850px; }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 650px) { .form-grid { grid-template-columns: 1fr; } }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; font-size: 0.9rem; margin-bottom: 8px; color: var(--text-main); }
        .form-control { width: 100%; padding: 12px 16px; border: 1px solid var(--border-color); border-radius: 8px; font-size: 0.95rem; background-color: #F8FAFC; color: var(--text-main); transition: all 0.2s ease; }
        .form-control:focus { outline: none; border-color: var(--primary); background-color: #FFFFFF; box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); }
        select.form-control { appearance: none; background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2364748B' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 16px center; background-size: 12px; }
        .form-actions { margin-top: 15px; border-top: 1px solid var(--border-color); padding-top: 25px; display: flex; justify-content: flex-end; gap: 15px; }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">SIAKAD.</a>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="data_mahasiswa.php" class="active">Data Mahasiswa</a>
            <a href="pendaftaran.php">Pendaftaran</a>
            <a href="profile.php">Profil</a>
            <a href="logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;">Logout</a>
        </div>
    </nav>

    <div class="container form-wrapper">
        <div class="page-header">
            <h1>Edit Data Mahasiswa</h1>
            <p>Perbarui informasi akademik mahasiswa.</p>
        </div>

        <div class="card">
            <?php if ($error): ?><p style="color: #DC2626; margin-bottom: 15px;"><?php echo $error; ?></p><?php endif; ?>
            <form method="POST">
                <div class="form-grid">
                    <div>
                        <div class="form-group">
                            <label>NIM</label>
                            <input type="text" name="nim" class="form-control" value="<?php echo htmlspecialchars($data['nim']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" value="<?php echo htmlspecialchars($data['nama']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($data['email']); ?>" required>
                        </div>
                    </div>
                    <div>
                        <div class="form-group">
                            <label>Jenis Kelamin</label>
                            <select name="gender" class="form-control" required>
                                <option value="Laki-laki" <?php echo ($data['gender'] == 'Laki-laki') ? 'selected' : ''; ?>>Laki-laki</option>
                                <option value="Perempuan" <?php echo ($data['gender'] == 'Perempuan') ? 'selected' : ''; ?>>Perempuan</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Program Studi</label>
                            <input type="text" name="prodi" class="form-control" value="<?php echo htmlspecialchars($data['prodi']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Tanggal Lahir</label>
                            <input type="date" name="tgl_lahir" class="form-control" value="<?php echo htmlspecialchars($data['tgl_lahir']); ?>" required>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <a href="data_mahasiswa.php" class="btn" style="background: #F1F5F9; color: var(--text-muted);">Batal</a>
                    <button type="submit" class="btn btn-primary" style="padding: 10px 24px;">Update Data</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>