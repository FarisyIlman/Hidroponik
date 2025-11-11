<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid JSON data'
        ]);
        exit;
    }
    
    $suhu = floatval($input['suhu'] ?? 0);
    $humidity = floatval($input['humidity'] ?? 0);
    $lux = floatval($input['lux'] ?? 0);
    $timestamp = $input['timestamp'] ?? date('Y-m-d H:i:s');
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO data_sensor (suhu, humidity, lux, timestamp) 
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$suhu, $humidity, $lux, $timestamp]);
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Data berhasil disimpan',
            'data' => [
                'id' => $pdo->lastInsertId(),
                'suhu' => $suhu,
                'humidity' => $humidity,
                'lux' => $lux,
                'timestamp' => $timestamp
            ]
        ], JSON_NUMERIC_CHECK);
        
    } catch(PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menyimpan data: ' . $e->getMessage()
        ]);
    }
} else {
    http_response_code(405);
    echo json_encode([
        'status' => 'error',
        'message' => 'Method tidak diizinkan'
    ]);
}
