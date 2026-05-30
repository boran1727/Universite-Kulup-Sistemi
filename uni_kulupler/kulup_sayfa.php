<?php
include "baglanti.php";
session_start();

if (!isset($_SESSION["ogrenci_id"])) {
    header("Location: ogrenci_giris.php");
    exit;
}

$kulup_id = $_GET["kulup_id"];


$stmt = $conn->prepare("CALL kulupGetir(?)");
$stmt->bind_param("s", $kulup_id);
$stmt->execute();
$kulup_result = $stmt->get_result();
$kulup = $kulup_result->fetch_assoc();
$stmt->close();
$conn->next_result();


$stmt2 = $conn->prepare("CALL kulupEtkinlikleri(?)");
$stmt2->bind_param("s", $kulup_id);
$stmt2->execute();
$etkinlikler = $stmt2->get_result();
$conn->next_result();


$mesaj = "";
if (isset($_POST["etkinlik_basvur"])) {
    $bid = bin2hex(random_bytes(16));
    $ogrenci_id = $_SESSION["ogrenci_id"];
    $etkinlik_id = $_POST["etkinlik_id"];

    
    $stmt5 = $conn->prepare("CALL basvuru_ekle(?, ?, ?, NOW(), 'Beklemede')");
    $stmt5->bind_param("sss", $bid, $ogrenci_id, $etkinlik_id);
    if ($stmt5->execute()) {
        $mesaj = "Etkinlik başvurun alındı!";
    } else {
        $mesaj = "Etkinlik başvurusu sırasında hata oluştu.";
    }
    $stmt5->close();
    $conn->next_result();
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title><?php echo $kulup["kulup_adi"]; ?></title>

<style>
    body {
        background: #dcd7c8;
        font-family: Arial;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        padding-top: 40px;
    }

    .kutu {
        background: white;
        width: 450px;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 8px rgba(0,0,0,0.15);
    }

    h2 {
        margin-top: 0;
        text-align: center;
        color: #333;
    }

    p {
        font-size: 15px;
        color: #444;
        line-height: 1.5;
    }

    .baslik {
        font-weight: bold;
        margin-top: 20px;
        margin-bottom: 10px;
        font-size: 17px;
        color: #222;
    }

    .etkinlik {
        background: #f8f9fa;
        padding: 10px;
        border-radius: 8px;
        margin-bottom: 10px;
        border: 1px solid #ddd;
    }

    .basvur-btn {
        width: 100%;
        padding: 12px;
        background: #007bff;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        margin-top: 15px;
    }

    .basvur-btn:hover {
        background: #0069d9;
    }

    .mesaj {
        margin-top: 10px;
        text-align: center;
        font-size: 14px;
        color: #333;
    }

    .geri {
        display: block;
        text-align: center;
        margin-top: 15px;
        color: #007bff;
        text-decoration: none;
    }

    .geri:hover {
        text-decoration: underline;
    }
</style>

</head>
<body>

<div class="kutu">

    <h2><?php echo $kulup["kulup_adi"]; ?></h2>
    <p><?php echo $kulup["aciklama"]; ?></p>
    <p>Kuruluş Tarihi: <?php echo $kulup["kurulus_tarih"]; ?></p>

    <h3>Etkinlikler</h3>

    <?php
    if ($etkinlikler->num_rows == 0) {
        echo "<p>Bu kulüpte henüz etkinlik yok.</p>";
    } else {
        while ($e = $etkinlikler->fetch_assoc()) {
            echo "<div class='etkinlik'>";
            echo "<b>" . $e['etkinlik_adi'] . "</b><br>";
            echo "Tarih: " . $e['tarih'] . "<br>";
            echo "Açıklama: " . $e['aciklama'] . "<br>";
            echo "Başvuru Sayısı: " . $e['basvuru_sayisi'] . "<br>";

            echo "<form method='POST'>
                    <input type='hidden' name='etkinlik_id' value='" . $e['etkinlik_id'] . "'>
                    <button type='submit' name='etkinlik_basvur' class='basvur-btn'>
                        Etkinliğe Başvur
                    </button>
                </form>";
            echo "</div>";
        }
    }
    ?>

    <?php if ($mesaj != "") echo "<div class='mesaj'>$mesaj</div>"; ?>

</div>

</body>
</html>
