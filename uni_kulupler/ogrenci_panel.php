<?php
include "baglanti.php";
session_start();

if (!isset($_SESSION["ogrenci_id"])) {
    header("Location: ogrenci_giris.php");
    exit;
}

$stmt = $conn->prepare("CALL kuluplerHepsi()");
$stmt->execute();
$kulupler = $stmt->get_result();
$conn->next_result();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>Öğrenci Paneli</title>
<style>
    body {
        background: #dcd7c8;
        font-family: Arial;
        margin: 0;
        padding: 0;
    }
    .ust {
        background: #0b006b;
        color: white;
        padding: 10px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .icerik {
        display: flex;
        gap: 20px;
        padding: 20px;
    }
    .kutu {
        background: white;
        flex: 1;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 0 5px rgba(0,0,0,0.2);
    }
    h3 { margin-top: 0; }
    a { color: #007bff; text-decoration: none; }
    a:hover { text-decoration: underline; }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }
    th, td {
        border: 1px solid #ccc;
        padding: 6px;
        font-size: 13px;
        text-align: center;
    }
    th { background: #f0f0f0; }
    .cikis {
        background: #dc3545;
        color: white;
        padding: 6px 12px;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
    }
</style>
</head>
<body>

<div class="ust">
    <div>Hoşgeldin, <?php echo $_SESSION["ogrenci_ad"] ?? "Öğrenci"; ?></div>
    <a href="cikis.php" class="cikis">Çıkış</a>
</div>

<div class="icerik">
    
    <div class="kutu">
        <h3>Kulüpler</h3>
        <?php
        
        $stmt = $conn->prepare("CALL kuluplerHepsi()");
        $stmt->execute();
        $kulupler = $stmt->get_result();
        $conn->next_result();

        while ($k = $kulupler->fetch_assoc()) {
            echo "<div><a href='kulup_sayfa.php?kulup_id=".$k['kulup_id']."'>".$k['kulup_adi']."</a></div>";
        }
        ?>
    </div>

    
    <div class="kutu">
        <h3>Başvurularım</h3>
        <?php
        $ogrenci_id = $_SESSION["ogrenci_id"];

        $stmt2 = $conn->prepare("CALL ogrenciBasvurularim(?)");
        $stmt2->bind_param("s", $ogrenci_id);
        $stmt2->execute();
        $conn->next_result();

        
        $stmt2->store_result();
        $stmt2->bind_result($basvuru_id, $basvuru_tarihi, $durum, $kulup_adi);
        ?>
        <table>
            <tr>
                <th>Kulüp</th>
                <th>Tarih</th>
                <th>Durum</th>
            </tr>
            <?php
            $satir_var = false;
            while ($stmt2->fetch()) {
                $satir_var = true;
                echo "<tr>
                        <td>$kulup_adi</td>
                        <td>$basvuru_tarihi</td>
                        <td>$durum</td>
                      </tr>";
            }
            if (!$satir_var) {
                echo "<tr><td colspan='3'>Henüz başvurun yok.</td></tr>";
            }
            ?>
        </table>
    </div>
</div>


</body>
</html>


