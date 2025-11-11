<?php
header('Content-Type: application/json');
require_once '../config/database.php';

// Simulasi penerimaan data dari MQTT
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $suhu = floatval($input['suhu'] ?? 0);
    $humidity = floatval($input['humidity'] ?? 0);
    $lux = floatval($input['lux'] ?? 100); // Default value
    
    try {
        $stmt = $pdo->prepare("INSERT INTO data_sensor (suhu, humidity, lux, timestamp) VALUES (?, ?, ?, NOW())");
        $stmt->execute([$suhu, $humidity, $lux]);
        
        echo json_encode([
            'status' => 'success',
            'message' => 'Data dari MQTT berhasil disimpan',
            'data' => [
                'id' => $pdo->lastInsertId(),
                'suhu' => $suhu,
                'humidity' => $humidity,
                'lux' => $lux
            ]
        ]);
        
    } catch(PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Gagal menyimpan data: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Method tidak diizinkan'
    ]);
}
?>