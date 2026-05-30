<?php
include "baglanti.php";
session_start();

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mail  = $_POST["mail"];
    $sifre = $_POST["sifre"];

    $stmt = $conn->prepare("CALL yoneticiGiris(?, ?)");
    $stmt->bind_param("ss", $mail, $sifre);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows == 1) {

        $row = $result->fetch_assoc();

        $_SESSION["yonetici_id"] = $row["yonetici_id"];
        $_SESSION["kulup_id"]    = $row["kulup_id"];

        header("Location: yonetici_panel.php");
        exit;
    } else {
        $mesaj = "Hatalı giriş!";
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Yönetici Giriş</title>
<style>
    body {
        background: #dcd7c8;
        font-family: Arial;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        margin: 0;
    }
    .header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        background-color: #0b006b;
        color: white;
        text-align: center;
        padding: 18px 0;
        font-size: 24px;
        font-weight: bold;
        letter-spacing: 1px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }
    .kutu {
        background: white;
        width: 300px;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 5px rgba(0,0,0,0.2);
        text-align: center;
    }
    h2 { margin-bottom: 20px; }
    input {
        width: 90%;
        padding: 10px;
        margin: 8px 0;
        border: 1px solid #aaa;
        border-radius: 5px;
    }
    button {
        width: 95%;
        padding: 10px;
        background: #343a40;
        color: white;
        border: none;
        border-radius: 5px;
        margin-top: 10px;
        cursor: pointer;
    }
    button:hover { background: #23272b; }
</style>
</head>
<body>
    <div class="header">ÜNİVERSİTE KULÜP SİSTEMİ - YÖNETİCİ GİRİŞİ</div>
    <div class="kutu">
        <h2>Yönetici Giriş</h2>
        <form action="yonetici_giris.php" method="POST">
            <input type="email" name="mail" placeholder="Email" required>
            <input type="password" name="sifre" placeholder="Şifre" required>
            <button type="submit">Giriş Yap</button>
        </form>
    </div>

</body>
</html>


