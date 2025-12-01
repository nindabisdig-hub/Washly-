<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard - Washly</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f9ff;
            font-family: 'Poppins', sans-serif;
        }

        .hero {
            background: linear-gradient(135deg, #4da7ff, #69c8ff);
            padding: 70px 20px;
            color: white;
            text-align: center;
            position: relative;
            border-radius: 0 0 25px 25px;
        }

        .bubble {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.35);
            animation: floatUp 6s infinite ease-in-out;
        }

        @keyframes floatUp {
            0% { transform: translateY(40px); opacity: 0.3; }
            50% { transform: translateY(-40px); opacity: 0.6; }
            100% { transform: translateY(40px); opacity: 0.3; }
        }

        .service-card {
            border-radius: 15px;
            transition: .3s;
        }

        .service-card:hover {
            transform: scale(1.04);
            box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.15);
        }

        .price {
            font-size: 22px;
            font-weight: bold;
            color: #0d6efd;
        }

        .status-color {
            padding: 8px 15px;
            border-radius: 10px;
            color: white;
            font-weight: bold;
        }

        .blue { background-color: #5cbdfd; }
        .info { background-color: #0dcaf0; }
        .primary { background-color: #0d6efd; }
        .warning { background-color: #ffc107; color: #000; }
        .orange { background-color: #ff8c00; }
        .purple { background-color: #8e44ad; }
        .success { background-color: #28a745; }

        .status-box {
            border-radius: 12px;
            padding: 20px;
            background: white;
            text-align: center;
            box-shadow: 0px 2px 8px rgba(217, 22, 22, 0.1);
        }
    </style>
</head>

<body>

<?php 
if (file_exists('navbar.php')) {
    include 'navbar.php'; 
}
?>

<!-- HERO -->
<div class="hero">
    <h1 class="fw-bold display-5">Selamat Datang di <span style="color:#fff;">Washly 🧺✨</span></h1>
    <p class="fs-5">"Bersih Maksimal, Wangi Tahan Lama."</p>

    <div class="bubble" style="width:50px;height:50px;left:15%;top:60%"></div>
    <div class="bubble" style="width:35px;height:35px;left:30%;top:70%"></div>
    <div class="bubble" style="width:45px;height:45px;left:55%;top:65%"></div>
    <div class="bubble" style="width:30px;height:30px;left:75%;top:68%"></div>
    <div class="bubble" style="width:40px;height:40px;left:85%;top:72%"></div>
</div>

<div class="container mt-5">
    <h3 class="section-title">Layanan Tersedia 🧺</h3>
    <div class="row g-4">

        <div class="col-md-4">
            <div class="card service-card p-3 text-center">
                <h5 class="fw-bold">Laundry Satuan</h5>
                <p>Rp 3.000 / item</p>
                <a href="order.php?jenis=Satuan" class="btn btn-primary rounded-pill">Pilih</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card service-card p-3 text-center">
                <h5 class="fw-bold">Laundry Kiloan</h5>
                <p>Rp 7.000 / kg</p>
                <a href="order.php?jenis=Kiloan" class="btn btn-primary rounded-pill">Pilih</a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card service-card p-3 text-center">
                <h5 class="fw-bold">Express 4 Jam</h5>
                <p>Rp 12.000 / kg</p>
                <a href="order.php?jenis=Express" class="btn btn-primary rounded-pill">Pilih</a>
            </div>
        </div>

    </div>
</div>

<!-- STATUS -->
<div class="container mt-5 mb-5">
    <h3 class="section-title">Status Pesanan Anda 📦</h3>

<?php
if (!isset($_SESSION['user_id'])) {
    echo "<div class='alert alert-warning'>Silakan login untuk melihat status pesanan.</div>";
} else {

    $user_id = $_SESSION['user_id'];

    $stmt = $conn->prepare("
        SELECT id, jenis, status, pembayaran 
        FROM pesanan 
        WHERE user_id = ? 
        ORDER BY id DESC LIMIT 1
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $order = $res->fetch_assoc();
    $stmt->close();

    if (!$order) {
        echo "<div class='status-box'>
                <h4 class='fw-bold'>Belum Ada Pesanan</h4>
                <a href='order.php' class='btn btn-primary rounded-pill mt-2'>Buat Pesanan</a>
              </div>";
    } else {

        $warnaStatus = [
            "Menunggu Penjemputan" => "blue",
            "Sedang Dijemput" => "info",
            "Dicuci" => "primary",
            "Dikeringkan" => "warning",
            "Disetrika" => "orange",
            "Dalam Perjalanan Antar" => "purple",
            "Selesai" => "success"
        ];

        $color = $warnaStatus[$order['status']] ?? "primary";

        $pembayaranBadge = [
            "Belum Bayar" => "<span class='badge bg-danger'>Belum Bayar</span>",
            "Menunggu Konfirmasi" => "<span class='badge bg-info text-dark'>Menunggu Konfirmasi</span>",
            "Lunas" => "<span class='badge bg-success'>Lunas</span>"
        ];
?>

        <div class="card p-4 shadow-sm">
            <h4 class="fw-bold mb-2">Pesanan #<?= $order['id'] ?></h4>

            <p><b>Jenis:</b> <?= $order['jenis'] ?></p>

            <p><b>Status Pengerjaan:</b>
                <span class="status-color <?= $color ?>"><?= $order['status'] ?></span>
            </p>

            <p><b>Status Pembayaran:</b>
                <?= $pembayaranBadge[$order['pembayaran']] ?>
            </p>

            
<?php
    }
}
?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<h4 class="mt-4 mb-3 text-center">📍 Lokasi Laundry</h4>

<div style="
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    margin-bottom: 15px;
">
    <iframe 
        src="https://www.google.com/maps?q=-2.0645650,106.0677590&hl=id&z=16&output=embed"
        width="100%" 
        height="300" 
        style="border:0;" 
        allowfullscreen=""
        loading="lazy">
    </iframe>
</div>

<div class="text-center mb-4">
    <a href="https://www.google.com/maps?q=-2.0645650,106.0677590"
       target="_blank"
       style="
           display:inline-block;
           padding:10px 20px;
           background:#0d6efd;
           color:white;
           border-radius:8px;
           text-decoration:none;
           font-weight:600;
           box-shadow:0 3px 10px rgba(0,0,0,0.2);
       ">
       ⭐ Buka di Google Maps
    </a>
</div>
