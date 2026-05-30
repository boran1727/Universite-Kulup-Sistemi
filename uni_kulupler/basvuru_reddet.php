<?php
include "baglanti.php";

$id = $_GET["id"];

$stmt = $conn->prepare("CALL basvuruReddet(?)");
$stmt->bind_param("s", $id);
$stmt->execute();

$stmt->close();
$conn->next_result();

header("Location: yonetici_panel.php");
exit;
?>
