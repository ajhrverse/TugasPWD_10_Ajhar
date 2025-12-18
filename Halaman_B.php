<?php
session_start();
if($_SESSION['urutan'] != 1) header("Location: index.php");
echo "<h1>Selamat Datang di Halaman User</h1>";
echo "Halo, " . $_SESSION['username'];
?>