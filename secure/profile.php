<?php
session_start();
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
  die("Akses ditolak!");
}
echo "Halo ".$_SESSION['role'].", ini halaman profil admin.";
?>
