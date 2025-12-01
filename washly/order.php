<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pemesanan Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #d9ecff; /* Biru muda */
        }
        .container {
            max-width: 650px;
            margin-top: 40px;
            padding: 30px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0px 4px 16px rgba(0,0,0,0.1);
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            font-size: 17px;
        }
    </style>
</head>

<body>

<div class="container">
    <h3 class="text-center mb-4">Form Pemesanan Laundry</h3>

    <form action="simpanpesanan.php" method="POST">

        <!-- Jenis Paket -->
        <div class="mb-3">
            <label class="form-label">Paket Laundry</label>
            <select id="jenis" name="jenis" class="form-select" required onchange="updateHarga()">
                <option value="">-- Pilih Paket --</option>
                <option value="Satuan">Satuan</option>
                <option value="Kiloan">Kiloan</option>
                <option value="Express">Express</option>
            </select>
        </div>

        <!-- Jenis Layanan Baru -->
        <div class="mb-3">
            <label class="form-label">Jenis Layanan</label>
            <select id="layanan" name="layanan" class="form-select" required onchange="updateHarga()">
                <option value="">-- Pilih Jenis Layanan --</option>
                <option value="Cuci Lipat">Cuci Lipat</option>
                <option value="Cuci Setrika">Cuci Setrika</option>
                <option value="Setrika Saja">Setrika Saja</option>
            </select>
        </div>

        <!-- Kontak -->
        <div class="mb-3">
            <label class="form-label">Nomor Kontak</label>
            <input type="text" class="form-control" name="kontak" required>
        </div>

        <!-- Harga -->
        <div class="mb-3">
            <label class="form-label">Harga per unit</label>
            <input type="text" id="harga_display" class="form-control" readonly>
            <input type="hidden" id="harga" name="harga">
        </div>

        <!-- Berat -->
        <div class="mb-3">
            <label class="form-label">Berat (kg / item)</label>
            <input type="number" name="berat" id="berat" class="form-control" required min="1" step="0.1" oninput="hitungTotal()">
        </div>

        <!-- Total -->
        <div class="mb-3">
            <label class="form-label">Total Harga</label>
            <input type="text" id="total" class="form-control" readonly>
        </div>

        <!-- SCRIPT BARU (PERHITUNGAN BENAR) -->
        <script>
            function updateHarga() {
                let jenis = document.getElementById("jenis").value;
                let layanan = document.getElementById("layanan").value;

                let harga = 0;
                let tambahan = 0;

                // Harga dasar paket
                if (jenis === "Satuan") harga = 3000;
                if (jenis === "Kiloan") harga = 7000;
                if (jenis === "Express") harga = 12000;

                // Tambahan harga berdasarkan layanan
                if (layanan === "Cuci Lipat") tambahan = 0;
                if (layanan === "Setrika Saja") tambahan = 3000;
                if (layanan === "Cuci Setrika") tambahan = 5000;

                let totalHarga = harga + tambahan;

                document.getElementById("harga_display").value =
                    totalHarga ? "Rp " + totalHarga.toLocaleString() : "";

                document.getElementById("harga").value = totalHarga;

                hitungTotal();
            }

            function hitungTotal() {
                let harga = parseInt(document.getElementById("harga").value || 0);
                let berat = parseFloat(document.getElementById("berat").value || 0);
                let total = harga * berat;

                document.getElementById("total").value =
                    total > 0 ? "Rp " + total.toLocaleString() : "";
            }
        </script>

        <!-- Metode Pembayaran -->
        <div class="mb-3">
            <label class="form-label">Metode Pembayaran</label>
            <input type="text" class="form-control" value="COD (Bayar Di Tempat)" readonly>
            <input type="hidden" name="metode_bayar" value="COD">
        </div>

        <button type="submit" class="btn btn-primary btn-submit">Simpan Pesanan</button>
        <a href="dashboard.php" class="btn btn-secondary btn-submit mt-2">Kembali ke Dashboard</a>

    </form>
</div>

</body>
</html>
