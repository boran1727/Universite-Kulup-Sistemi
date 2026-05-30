<?php
include "baglanti.php";
session_start();

$mesaj = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id      = bin2hex(random_bytes(16));
    $ad      = $_POST["ad"];
    $soyad   = $_POST["soyad"];
    $mail    = $_POST["mail"];
    $numara  = $_POST["numara"];
    $telefon = $_POST["telefon"];
    $fakulte = $_POST["fakulte"];
    $bolum   = $_POST["bolum"];

    $stmt = $conn->prepare("CALL ogrenci_ekle(?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $id, $ad, $soyad, $mail, $numara, $telefon, $fakulte, $bolum);

    if ($stmt->execute()) {
        $mesaj = "Kayıt başarılı! Giriş sayfasına yönlendiriliyorsun...";
        header("refresh:2; url=ogrenci_giris.php");
    } else {
        $mesaj = "Kayıt başarısız: " . $conn->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Öğrenci Kayıt</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body { margin:0; background:#dcd7c8; font-family:Arial; }
    .ust-bar { background:#0b006b; color:white; padding:15px; font-size:20px; font-weight:bold; }
    .icerik { flex:1; padding:25px; }
    .kutu { background:white; padding:20px; border-radius:10px; box-shadow:0 3px 10px rgba(0,0,0,0.1); }
</style>

</head>
<body>

<div class="ust-bar">Üniversite Kulüpleri Sistemi</div>

<div style="display:flex;">

    <div class="icerik">

        <div class="kutu">
            <h3>Öğrenci Kayıt</h3>

            <form method="POST">

                <input class="form-control mb-2" type="text" name="ad" placeholder="Ad" required>
                <input class="form-control mb-2" type="text" name="soyad" placeholder="Soyad" required>
                <input class="form-control mb-2" type="email" name="mail" placeholder="E-posta" required>
                <input class="form-control mb-2" type="text" name="numara" placeholder="Öğrenci No" required>
                <input class="form-control mb-2" type="text" name="telefon" placeholder="Telefon" required>
                <input class="form-control mb-2" type="text" name="fakulte" placeholder="Fakülte" required>
                <input class="form-control mb-2" type="text" name="bolum" placeholder="Bölüm" required>

                <button class="btn btn-primary">Kayıt Ol</button>
            </form>

            <p class="mt-3" style="color:green;"><?php echo $mesaj; ?></p>
        </div>

    </div>

</div>

</body>
</html>
