<?php
// Pastikan tidak ada spasi/karakter sebelum <?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

try {
    $stmt = $pdo->query("
        SELECT id, suhu, humidity, lux, timestamp 
        FROM data_sensor 
        ORDER BY timestamp DESC
    ");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'status' => 'success',
        'data' => $data
    ], JSON_NUMERIC_CHECK); // Tambahkan JSON_NUMERIC_CHECK
    
} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal mengambil data: ' . $e->getMessage()
    ]);
}
