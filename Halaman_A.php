<?php
session_start();
if($_SESSION['urutan'] != 0) header("Location: index.php");
echo "<h1>Selamat Datang di Halaman Admin</h1>";
echo "Halo, " . $_SESSION['username'];
?>