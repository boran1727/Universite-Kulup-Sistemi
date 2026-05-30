<?php
session_start();
include "baglanti.php";

if (!isset($_SESSION["ogrenci_id"])) {
    header("Location: ogrenci_giris.php");
    exit;
}

if (!isset($_GET["kulup_id"])) {
    die("Kulüp ID gelmedi!");
}

$ogrenci_id = $_SESSION["ogrenci_id"];
$kulup_id = $_GET["kulup_id"];
$basvuru_id = bin2hex(random_bytes(16));
$durum = "Beklemede";

$stmt = $conn->prepare("CALL basvuru_ekle(?, ?, ?, NOW(), ?)");
$stmt->bind_param("ssss", $basvuru_id, $ogrenci_id, $kulup_id, $durum);

if ($stmt->execute()) {
    echo "Başvurun alındı!";
} else {
    echo "Hata: " . $conn->error;
}

$stmt->close();
$conn->next_result();

header("refresh:2; url=ogrenci_panel.php");
exit;
?>
