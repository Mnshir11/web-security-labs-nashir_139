<?php
$conn = new mysqli("localhost", "root", "", "security_lab");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>