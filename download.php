<?php
require 'config.php'; // Koneksi database

if (!isset($_GET['id'])) {
    die("Error: ID file tidak diberikan.");
}

$id = intval($_GET['id']);
$stmt = $pdo->prepare("SELECT * FROM files WHERE id = ?");
$stmt->execute([$id]);
$file = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$file) {
    die("Error: File tidak ditemukan.");
}

// Cek apakah file telah kedaluwarsa
if (strtotime($file['expiry']) < time()) {
    die("Error: File telah kedaluwarsa.");
}

// Jika file memiliki password, minta pengguna memasukkan password
if ($file['password']) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!password_verify($_POST['password'], $file['password'])) {
            die("Error: Password salah.");
        }
    } else {
        echo '<form method="POST">
                <label>Masukkan Password:</label>
                <input type="password" name="password" required>
                <button type="submit">Akses</button>
              </form>';
        exit;
    }
}

// Kirim file ke pengguna
$filePath = 'uploads/' . $file['path'];
if (!file_exists($filePath)) {
    die("Error: File tidak ditemukan di server.");
}

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . basename($file['name']) . '"');
header('Expires: 0');
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Content-Length: ' . filesize($filePath));
readfile($filePath);
exit;
