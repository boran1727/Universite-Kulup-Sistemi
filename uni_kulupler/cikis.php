<?php
session_start();
session_unset();
session_destroy();
header("Location: ogrenci_giris.php");
exit;
?>
