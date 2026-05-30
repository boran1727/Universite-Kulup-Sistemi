<?php
session_start();
include "baglanti.php";

// Yönetici giriş kontrolü
if (!isset($_SESSION["yonetici_id"])) {
    header("Location: yonetici_giris.php");
    exit;
}

$kulup_id = $_SESSION["kulup_id"];
$mesaj = "";
if (!isset($_SESSION["kulup_id"])) {
    header("Location: yonetici_giris.php");
    exit;
}
// ----------------------
// ETKİNLİK EKLEME
// ----------------------
if (isset($_POST["etkinlik_ekle"])) {

    $eid = bin2hex(random_bytes(16));
    $adi = $_POST["ad"];
    $tarih = $_POST["tarih"];
    $aciklama = $_POST["aciklama"];

    $stmt = $conn->prepare("CALL etkinlikEkle(?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $eid, $kulup_id, $adi, $tarih, $aciklama);

    if ($stmt->execute()) {
        $mesaj = "Etkinlik başarıyla eklendi!";
    } else {
        $mesaj = "Hata: " . $conn->error;
    }

    $stmt->close();
    $conn->next_result();
}

// ----------------------
// BAŞVURULARI GETİR
// ----------------------
$stmt = $conn->prepare("CALL etkinlikBasvurularKulup(?)");
$stmt->bind_param("s", $kulup_id);
$stmt->execute();
$basvurular = $stmt->get_result();
$conn->next_result();

?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Yönetici Paneli</title>
<style>
    body {
        background: #dcd7c8;
        font-family: "Segoe UI", Arial, sans-serif;
        margin: 0;
        padding: 0;
    }

    .ust {
        background: #0b006b;
        color: white;
        padding: 15px 25px;
        font-size: 22px;
        font-weight: bold;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .cikis {
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 15px;
        cursor: pointer;
        transition: 0.3s;
        text-decoration: none;
    }

    .cikis:hover {
        background: #c82333;
    }

    .icerik {
        display: flex;
        justify-content: space-around;
        flex-wrap: wrap;
        padding: 30px;
        gap: 25px;
    }

    .kutu {
        background: white;
        flex: 1;
        min-width: 400px;
        max-width: 600px;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    h3 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    input, textarea {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        box-sizing: border-box;
    }

    textarea {
        height: 80px;
        resize: none;
    }

    button {
        background: #3b44f6;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 20px;
        font-size: 15px;
        cursor: pointer;
        margin-top: 10px;
        transition: 0.3s;
    }

    button:hover {
        background: #2e36c9;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        font-size: 14px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: center;
    }

    th {
        background: #f8f9fa;
        font-weight: bold;
    }

    .onay {
        background: #28a745;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 5px 10px;
        cursor: pointer;
    }

    .red {
        background: #dc3545;
        color: white;
        border: none;
        border-radius: 5px;
        padding: 5px 10px;
        cursor: pointer;
    }

    .onay:hover { background: #218838; }
    .red:hover { background: #c82333; }

    @media (max-width: 900px) {
        .icerik { flex-direction: column; align-items: center; }
    }
</style>
</head>
<body>

<div class="ust">
    <div>Yönetici Paneli</div>
    <a href="cikis.php" class="cikis">Çıkış</a>
</div>

<div class="icerik">
    <!-- Etkinlik Ekle -->
    <div class="kutu">
        <h3>Etkinlik Ekle</h3>
        <form method="POST">
            <input type="text" name="ad" placeholder="Etkinlik adı" required>
            <input type="date" name="tarih" required>
            <textarea name="aciklama" placeholder="Etkinlik açıklama" required></textarea>
            <button type="submit" name="etkinlik_ekle">Ekle</button>
        </form>
    </div>

    <!-- Başvurular -->
    <div class="kutu">
        <h3>Başvurular</h3>
        <table>
            <tr>
                <th>Öğrenci</th>
                <th>Başvuru Tarihi</th>
                <th>Durum</th>
                <th>İşlem</th>
            </tr>
            <?php
            // Burada başvurularKulup prosedürü çağrılıyor
            $stmt2 = $conn->prepare("CALL etkinlikBasvurularKulup(?)");
            $stmt2->bind_param("s", $kulup_id);
            $stmt2->execute();
            $basvurular = $stmt2->get_result();
            $conn->next_result();

            while ($row = $basvurular->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['ad']} {$row['soyad']}</td>
                        <td>{$row['basvuru_tarihi']}</td>
                        <td>{$row['durum']}</td>
                        <td>
                            <a href='basvuru_onayla.php?id={$row['basvuru_id']}'><button class='onay'>Onayla</button></a>
                            <a href='basvuru_reddet.php?id={$row['basvuru_id']}'><button class='red'>Reddet</button></a>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</div>

</body>
</html>
