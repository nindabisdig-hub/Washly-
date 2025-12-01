<?php
session_start();

// ======================
// CONFIG DATABASE
// ======================
$host = "localhost";
$user = "root";
$pass = "";
$db   = "washly_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$message = "";

// ======================
// PROSES LOGIN
// ======================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        $message = "Semua field wajib diisi!";
    } else {
        $sql = "SELECT * FROM users WHERE username='$username'";
        $result = $conn->query($sql);

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['name']    = $user['name'];
                $_SESSION['role']    = $user['role'];

                header("Location: dashboard.php");
                exit();
            } else {
                $message = "Password salah!";
            }
        } else {
            $message = "Username tidak ditemukan!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Washly</title>

    <style>
        body {
            margin: 0;
            background: #eef2f7;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 340px;
            margin: 80px auto;
            padding: 25px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            font-weight: 600;
            color: #333;
            margin-bottom: 25px;
        }

        label {
            font-size: 14px;
            display: block;
            margin-bottom: 6px;
            color: #444;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #3c82f6;
            border: none;
            cursor: pointer;
            color: white;
            font-size: 15px;
            border-radius: 8px;
            font-weight: bold;
        }

        .message {
            margin-bottom: 15px;
            text-align: center;
            color: #d9534f;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 12px;
        }

        a {
            color: #3c82f6;
            text-decoration: none;
        }

    </style>
</head>

<body>

<div class="container">
    <h2>Login Washly</h2>

    <?php if (!empty($message)) : ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

        <!-- Anti autofill Chrome -->
        <input type="text" style="display:none">
        <input type="password" style="display:none">

        <label>Username</label>
        <input type="text" name="username" autocomplete="off" required>

        <label>Password</label>
        <input type="password" name="password" autocomplete="new-password" required>

        <button type="submit">Login</button>
    </form>

    <div class="footer">
        Belum punya akun? <a href="register.php">Register</a>
    </div>
</div>

</body>
</html>
