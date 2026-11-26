<?php
session_start();
if (!isset($_SESSION['user_login'])) { header("Location: login.php"); exit(); }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalkulator Nilai - SIAKAD</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* CSS Khusus Kalkulator */
        .calc-wrapper { 
            max-width: 600px; 
            margin: 0 auto; 
        }

        .calc-card {
            background: var(--surface);
            border-radius: var(--radius);
            padding: 35px;
            box-shadow: var(--shadow);
            border: 1px solid rgba(226, 232, 240, 0.6);
        }

        .calc-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .calc-header h2 {
            font-size: 1.5rem;
            color: var(--text-main);
            margin-bottom: 8px;
        }

        .calc-header p {
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .form-group { 
            margin-bottom: 20px; 
        }

        .form-group label { 
            display: flex;
            justify-content: space-between;
            font-weight: 600; 
            font-size: 0.9rem; 
            margin-bottom: 8px; 
            color: var(--text-main); 
        }

        .form-group label span {
            color: var(--primary);
            font-weight: 700;
            background: #EFF6FF;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.8rem;
        }

        .form-control { 
            width: 100%; 
            padding: 12px 16px; 
            border: 1px solid var(--border-color); 
            border-radius: 8px; 
            font-size: 1rem; 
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

        /* Menyembunyikan panah atas-bawah (spinner) bawaan browser pada input number */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }

        .btn-calc {
            width: 100%;
            padding: 14px;
            font-size: 1rem;
            margin-top: 15px;
            border-radius: 8px;
            background: var(--primary);
            color: white;
            border: none;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-calc:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        }

        /* Bagian Kotak Hasil */
        .result-box {
            margin-top: 30px;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
            display: none;
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .result-title {
            font-size: 0.9rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .result-score {
            font-size: 3rem;
            font-weight: 800;
            color: var(--text-main);
            line-height: 1;
            margin-bottom: 15px;
        }

        .result-grade {
            display: inline-block;
            font-size: 1.5rem;
            font-weight: 700;
            padding: 8px 24px;
            border-radius: 99px;
            color: white;
        }

        /* Warna Predikat Huruf */
        .grade-a { background: #10B981; } /* Zamrud/Hijau */
        .grade-b { background: #3B82F6; } /* Biru */
        .grade-c { background: #F59E0B; } /* Kuning Kunyit */
        .grade-d { background: #F97316; } /* Oranye */
        .grade-e { background: #EF4444; } /* Merah */

        .error-msg {
            color: #EF4444;
            background: #FEF2F2;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #FCA5A5;
            margin-top: 20px;
            font-size: 0.9rem;
            display: none;
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="index.php" class="navbar-brand">SIAKAD.</a>
        <div class="nav-links">
            <a href="index.php">Dashboard</a>
            <a href="data_mahasiswa.php">Data Mahasiswa</a>
            <a href="pendaftaran.php">Pendaftaran</a>
            <a href="kalkulator.php" class="active">Kalkulator Nilai</a>
            <a href="profile.php">Profil</a>
            <a href="logout.php" class="btn btn-danger" style="padding: 6px 12px; margin-left: 10px;">Logout</a>
        </div>
    </nav>

    <div class="container calc-wrapper">
        <div class="page-header">
            <h1>Kalkulator Nilai Akhir</h1>
            <p>Hitung nilai akhir mahasiswa secara otomatis berdasarkan bobot penilaian.</p>
        </div>

        <div class="calc-card">
            <div class="calc-header">
                <h2>Komponen Penilaian</h2>
                <p>Masukkan nilai dalam skala 0 - 100</p>
            </div>

            <div class="form-group">
                <label>Nilai Tugas <span>Bobot: 20%</span></label>
                <input type="number" step="any" id="tugas" class="form-control" placeholder="Contoh: 85.5">
            </div>
            <div class="form-group">
                <label>Nilai Praktikum <span>Bobot: 30%</span></label>
                <input type="number" step="any" id="praktikum" class="form-control" placeholder="Contoh: 90">
            </div>
            <div class="form-group">
                <label>Nilai UTS <span>Bobot: 20%</span></label>
                <input type="number" step="any" id="uts" class="form-control" placeholder="Contoh: 78">
            </div>
            <div class="form-group">
                <label>Nilai UAS <span>Bobot: 30%</span></label>
                <input type="number" step="any" id="uas" class="form-control" placeholder="Contoh: 82.5">
            </div>
            
            <button onclick="hitung()" class="btn-calc">Kalkulasi Hasil Akhir</button>

            <div id="errMsg" class="error-msg"></div>
            
            <div id="resultBox" class="result-box">
                <div class="result-title">Total Nilai Akhir</div>
                <div id="scoreNum" class="result-score">0.00</div>
                <div id="gradeBadge" class="result-grade grade-a">A</div>
            </div>
        </div>
    </div>

<script>
function hitung() {
    const errorDiv = document.getElementById('errMsg');
    const resultBox = document.getElementById('resultBox');
    const scoreNum = document.getElementById('scoreNum');
    const gradeBadge = document.getElementById('gradeBadge');
    
    // Kembalikan ke tampilan awal saat tombol ditekan ulang
    errorDiv.style.display = 'none';
    resultBox.style.display = 'none';
    gradeBadge.className = 'result-grade';

    const inputs = [
        document.getElementById('tugas').value,
        document.getElementById('praktikum').value,
        document.getElementById('uts').value,
        document.getElementById('uas').value
    ];

    // Cek apakah ada input yang kosong
    for(let i=0; i<inputs.length; i++) {
        if(inputs[i] === "") {
            errorDiv.innerText = '⚠️ Harap isi seluruh komponen nilai terlebih dahulu.';
            errorDiv.style.display = 'block';
            return;
        }
    }

    const t = parseFloat(inputs[0]);
    const p = parseFloat(inputs[1]);
    const uts = parseFloat(inputs[2]);
    const uas = parseFloat(inputs[3]);

    const valList = [t, p, uts, uas];
    for (let v of valList) {
        if (isNaN(v) || v < 0 || v > 100) {
            errorDiv.innerText = '⚠️ Setiap nilai harus berupa angka dari rentang 0 hingga 100.';
            errorDiv.style.display = 'block';
            return;
        }
    }

    // Kalkulasi
    const nilaiAkhir = (t * 0.20) + (p * 0.30) + (uts * 0.20) + (uas * 0.30);
    
    let grade = 'E';
    let gradeClass = 'grade-e';
    
    if (nilaiAkhir >= 80) { grade = 'A'; gradeClass = 'grade-a'; }
    else if (nilaiAkhir >= 70) { grade = 'B'; gradeClass = 'grade-b'; }
    else if (nilaiAkhir >= 60) { grade = 'C'; gradeClass = 'grade-c'; }
    else if (nilaiAkhir >= 50) { grade = 'D'; gradeClass = 'grade-d'; }

    // Memasukkan hasil dan kelas warna
    scoreNum.innerText = nilaiAkhir.toFixed(2);
    gradeBadge.innerText = `Grade ${grade}`;
    gradeBadge.classList.add(gradeClass);
    
    // Ganti warna latar belakang kotak hasil menyesuaikan predikat
    if(grade === 'A' || grade === 'B') {
        resultBox.style.background = '#F0FDF4'; 
        resultBox.style.border = '1px solid #BBF7D0';
    } else if (grade === 'C') {
        resultBox.style.background = '#FFFBEB';
        resultBox.style.border = '1px solid #FEF3C7';
    } else {
        resultBox.style.background = '#FEF2F2';
        resultBox.style.border = '1px solid #FECACA';
    }

    resultBox.style.display = 'block';
}
</script>
</body>
</html>