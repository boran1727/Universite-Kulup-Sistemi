<?php
include "baglanti.php";
session_start();

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mail   = $_POST["mail"];
    $numara = $_POST["numara"];

    $stmt = $conn->prepare("CALL ogrenciGiris(?, ?)");
    $stmt->bind_param("ss", $mail, $numara);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();

        $_SESSION["ogrenci_id"]    = $row["ogrenci_id"];
        $_SESSION["ogrenci_ad"]    = $row["ad"];
        $_SESSION["ogrenci_soyad"] = $row["soyad"];

        header("Location: ogrenci_panel.php");
        exit;
    } else {
        $mesaj = "Mail veya numara hatalı!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Üniversite Kulüp Sistemi - Öğrenci Giriş</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #dcd7c8;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #0b006b;
            color: white;
            text-align: center;
            padding: 20px 0;
            font-size: 24px;
            letter-spacing: 1px;
            font-weight: bold;
        }

        .login-container {
            width: 350px;
            margin: 100px auto;
            text-align: center;
            background-color: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .login-container h2 {
            margin-bottom: 20px;
            color: #222;
        }

        input[type="email"], input[type="text"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
        }

        .btn {
            display: block;
            width: 250px;
            padding: 10px;
            margin: 10px auto;
            border: none;
            border-radius: 5px;
            color: white;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            font-size: 15px;
        }

        .btn.blue { background-color: #007bff; }
        .btn.green { background-color: #28a745; }
        .btn.dark { background-color: #343a40; }

        .btn:hover {
            opacity: 0.9;
        }

        @media (max-width: 480px) {
            .login-container {
                width: 90%;
                margin-top: 50px;
            }
        }
    </style>
</head>

<body>

    <header>ÜNİVERSİTE KULÜP SİSTEMİ</header>

    <div class="login-container">
        <h2>Öğrenci Giriş</h2>

        <form method="POST">
            <input type="email" name="mail" placeholder="Email" required>
            <input type="text" name="numara" placeholder="Öğrenci Numarası" required>
            <button type="submit" class="btn blue">Giriş Yap</button>
        </form>

        <a href="ogrenci_kayit.php" class="btn green">Kayıt Ol</a>
        <a href="yonetici_giris.php" class="btn dark">Yönetici Girişi</a>
    </div>

</body>
</html>



