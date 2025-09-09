<?php
$host = 'sql303.infinityfree.com'; // Sesuaikan dengan host database
$dbname = 'if0_38249336_secret_notepad'; // Nama database
$username = 'if0_38249336'; // Username database
$password = '0zGoLnVomos3'; // Password database

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
