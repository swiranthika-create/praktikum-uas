<?php
session_start();
if(!isset($_SESSION['user'])) { header("Location: login.php"); exit; }
require_once 'classes.php';

if (isset($_GET['id'])) {
    $inventaris = new BarangKelontong();
    $inventaris->hapusBarang($_GET['id']);
}

header("Location: index.php");
exit;
?>