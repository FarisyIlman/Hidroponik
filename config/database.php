<?php
$host = 'localhost';
$dbname = 'hidroponik';
$username = 'root';
$password = '1234';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // HAPUS BARIS INI: echo "<!-- Database connected successfully -->";
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
