<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_login'])) { header("Location: login.php"); exit(); }

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: data_mahasiswa.php?msg=deleted");
    } else {
        echo "Gagal menghapus data: " . $conn->error;
    }
} else {
    header("Location: data_mahasiswa.php");
}
?>