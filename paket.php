<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pilih Paket Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .card {
            border-radius: 12px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
        }
        .card-title {
            font-size: 22px;
            font-weight: bold;
        }
        .price {
            font-size: 20px;
            font-weight: 700;
            color: #0d6efd;
        }
    </style>
</head>

<body style="background:#f5f7fa">

<div class="container mt-5">
    <h2 class="text-center mb-4">Pilih Paket Laundry</h2>

    <div class="row justify-content-center">

        <!-- Paket Satuan -->
        <div class="col-md-3 m-2">
            <div class="card p-3 text-center">
                <h4 class="card-title">Satuan</h4>
                <p>Cocok untuk 1–5 item</p>
                <p class="price">Rp 7.000 / item</p>
                <a href="order.php?paket=Satuan" class="btn btn-primary">Pilih Paket</a>
            </div>
        </div>

        <!-- Paket Kiloan -->
        <div class="col-md-3 m-2">
            <div class="card p-3 text-center">
                <h4 class="card-title">Kiloan</h4>
                <p>Cocok untuk banyak pakaian</p>
                <p class="price">Rp 10.000 / kg</p>
                <a href="order.php?paket=Kiloan" class="btn btn-primary">Pilih Paket</a>
            </div>
        </div>

        <!-- Paket Express -->
        <div class="col-md-3 m-2">
            <div class="card p-3 text-center">
                <h4 class="card-title">Express</h4>
                <p>Selesai dalam 3 jam</p>
                <p class="price">Rp 20.000 / kg</p>
                <a href="order.php?paket=Express" class="btn btn-primary">Pilih Paket</a>
            </div>
        </div>

    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-4">Kembali ke Dashboard</a>
</div>

</body>
</html>