<?php
session_start();

// Pastikan user login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include "koneksi.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $jenis  = trim($_POST['jenis']);
    $berat  = floatval($_POST['berat']);
    $harga_perkg = intval($_POST['harga']);
    $kontak = trim($_POST['kontak']);
    $harga = $harga_perkg * $berat;

    // Validasi input
    if (empty($jenis) || $berat <= 0 || $harga_perkg <= 0) {
        echo "<script>alert('Data pesanan tidak valid!'); window.location='order.php';</script>";
        exit;
    }

    // Simpan ke database
    $stmt = $conn->prepare("
        INSERT INTO pesanan (user_id, jenis, berat, harga, kontak, status, tanggal)
        VALUES (?, ?, ?, ?, ?, 'Menunggu Penjemputan', NOW())
    ");

    $stmt->bind_param("isdis",
        $_SESSION['user_id'],
        $jenis,
        $berat,
        $harga,
        $kontak
    );

    $stmt->execute();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pesanan Berhasil</title>
    <style>
        body {
            background-color: #b3d9ff; /* biru muda */
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 100px;
        }
        .box {
            background: white;
            width: 60%;
            margin: auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        h2 {
            color: #0059b3;
        }
        p {
            font-size: 18px;
            color: #333;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: #007bff;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 16px;
        }
        .btn:hover {
            background: #0056b3;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Sipp! Pesanan Kamu Masuk!</h2>
    <p>Tim kami lagi mulai ngerjain cucianmu.<br>
    Stay chill aja, nanti bakal langsung siap 😊</p>

    <a class="btn" href="dashboard.php">Kembali ke Dashboard</a>
</div>
