<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['user_login'])) { header("Location: login.php"); exit(); }

$result = $conn->query("SELECT * FROM mahasiswa ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - SIAKAD</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Desain Khusus Tabel Modern */
        .table-card {
            padding: 0;
            overflow: hidden; /* Agar sudut tabel melengkung ikut kartu */
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 25px 30px;
            border-bottom: 1px solid var(--border-color);
        }

        .table-header h3 {
            margin: 0;
            font-size: 1.25rem;
            color: var(--text-main);
        }

        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .modern-table th {
            background-color: #F8FAFC;
            color: var(--text-muted);
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 16px 30px;
            border-bottom: 1px solid var(--border-color);
        }

        .modern-table td {
            padding: 20px 30px;
            font-size: 0.95rem;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-main);
            vertical-align: middle;
        }

        /* Hover baris tabel */
        .modern-table tbody tr {
            transition: background-color 0.2s ease;
        }
        .modern-table tbody tr:hover {
            background-color: #F8FAFC;
        }

        /* Menghilangkan garis bawah baris terakhir */
        .modern-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Styling Badge (Prodi & Gender) */
        .badge-prodi {
            background-color: #F1F5F9;
            color: #475569;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        
        .badge-gender {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 6px;
        }
        .gender-l { background-color: #3B82F6; } /* Biru Laki-laki */
        .gender-p { background-color: #EC4899; } /* Pink Perempuan */

        /* Tombol Aksi */
        .action-btns {
            display: flex;
            gap: 8px;
        }
        
        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 8px 12px;
            font-size: 0.85rem;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .btn-edit {
            background-color: #FFFBEB;
            color: #D97706;
            border: 1px solid #FEF3C7;
        }
        .btn-edit:hover { background-color: #FEF3C7; }

        .btn-delete {
            background-color: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FEE2E2;
        }
        .btn-delete:hover { background-color: #FECACA; }

        /* Pesan Kosong */
        .empty-state {
            padding: 40px;
            text-align: center;
            color: var(--text-muted);
        }

        /* Notifikasi Sukses */
        .alert-toast {
            background: #ECFDF5;
            border: 1px solid #A7F3D0;
            color: #047857;
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.95rem;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from { transform: translateY(-10px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">SIAKAD.</a>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="data_mahasiswa.php" class="active">Data Mahasiswa</a>
            <a href="pendaftaran.php">Pendaftaran</a>
            <a href="kalkulator.php">Kalkulator Nilai</a>
            <a href="profile.php">Profil</a>
            <a href="logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="page-header">
            <h1>Data Mahasiswa</h1>
            <p>Kelola seluruh data akademik mahasiswa secara terpusat.</p>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'deleted'): ?>
            <div class="alert-toast"><span>🗑️</span> Data mahasiswa berhasil dihapus.</div>
        <?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'updated'): ?>
            <div class="alert-toast"><span>✏️</span> Data mahasiswa berhasil diperbarui.</div>
        <?php endif; ?>

        <div class="card table-card">
            <div class="table-header">
                <h3>Direktori Mahasiswa</h3>
                <a href="pendaftaran.php" class="btn btn-primary" style="background: #10B981;">+ Tambah Data</a>
            </div>

            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Identitas (NIM)</th>
                            <th>Nama Lengkap & Kontak</th>
                            <th>Program Studi</th>
                            <th>Jenis Kelamin</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result->num_rows > 0): ?>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars($row['nim']); ?></strong>
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: var(--text-main); margin-bottom: 4px;">
                                            <?php echo htmlspecialchars($row['nama']); ?>
                                        </div>
                                        <div style="color: var(--text-muted); font-size: 0.85rem;">
                                            <?php echo htmlspecialchars($row['email']); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge-prodi"><?php echo htmlspecialchars($row['prodi']); ?></span>
                                    </td>
                                    <td>
                                        <?php if ($row['gender'] == 'Laki-laki'): ?>
                                            <span class="badge-gender gender-l"></span> Laki-laki
                                        <?php else: ?>
                                            <span class="badge-gender gender-p"></span> Perempuan
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="action-btns" style="justify-content: flex-end;">
                                            <a href="edit_mahasiswa.php?id=<?php echo $row['id']; ?>" class="btn-icon btn-edit">Edit</a>
                                            <a href="hapus_mahasiswa.php?id=<?php echo $row['id']; ?>" class="btn-icon btn-delete" onclick="return confirm('Tindakan ini tidak dapat dibatalkan. Yakin ingin menghapus data ini?');">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <div style="font-size: 2.5rem; margin-bottom: 10px;">🗂️</div>
                                        <div style="font-weight: 600; color: var(--text-main);">Belum ada data</div>
                                        <div style="font-size: 0.9rem;">Silakan tambahkan data mahasiswa baru.</div>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>