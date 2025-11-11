<?php
require_once 'config/database.php';

// Include phpMQTT library
require_once 'lib/phpMQTT/phpMQTT.php';

$server = 'broker.hivemq.com';
$port = 1883;
$client_id = 'php-mqtt-listener-' . uniqid();
$username = '';
$password = '';

// Topics yang akan di-subscribe
$topics = [
    'hidroponik_itenas/database' => ['qos' => 0, 'function' => 'saveToDatabase'],
    'hidroponik_itenas/sensor' => ['qos' => 0, 'function' => 'logSensorData']
];

echo "==========================================\n";
echo "MQTT Listener for Hydroponic System\n";
echo "==========================================\n";
echo "Server: $server:$port\n";
echo "Client ID: $client_id\n";
echo "Topics: " . implode(', ', array_keys($topics)) . "\n";
echo "Listening for messages...\n";
echo "Press Ctrl+C to stop\n";
echo "==========================================\n";

$mqtt = new Bluerhinos\phpMQTT($server, $port, $client_id);

if (!$mqtt->connect(true, NULL, $username, $password)) {
    echo "Failed to connect to MQTT broker!\n";
    exit(1);
}

echo "✅ Connected to MQTT broker successfully!\n";

// Subscribe ke topics
foreach ($topics as $topic => $details) {
    $mqtt->subscribe([$topic => $details], 0);
    echo "✅ Subscribed to: $topic\n";
}

echo "🚀 Listener is now running...\n\n";

// Main loop
while ($mqtt->proc()) {
    // Optional: Add small delay to prevent high CPU usage
    usleep(100000); // 100ms
}

$mqtt->close();

function saveToDatabase($topic, $message) {
    global $pdo;
    
    $timestamp = date('Y-m-d H:i:s');
    echo "[$timestamp] 📥 Received data for database: " . $message . "\n";
    
    try {
        $data = json_decode($message, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            echo "❌ JSON decode error: " . json_last_error_msg() . "\n";
            return;
        }
        
        $suhu = floatval($data['temperature'] ?? 0);
        $humidity = floatval($data['humidity'] ?? 0);
        $lux = floatval($data['lux'] ?? 100);
        $device_id = $data['device_id'] ?? 'hidroponik_001';
        $pump_status = $data['pump_status'] ?? 0;
        
        $stmt = $pdo->prepare("
            INSERT INTO data_sensor (suhu, humidity, lux, timestamp, device_id, pump_status) 
            VALUES (?, ?, ?, NOW(), ?, ?)
        ");
        
        $result = $stmt->execute([$suhu, $humidity, $lux, $device_id, $pump_status]);
        
        if ($result) {
            echo "✅ Data saved to database: {$suhu}°C, {$humidity}%, {$lux}lux\n";
        } else {
            echo "❌ Failed to save data to database\n";
        }
        
    } catch (Exception $e) {
        echo "❌ Error saving to database: " . $e->getMessage() . "\n";
    }
}

function logSensorData($topic, $message) {
    $timestamp = date('Y-m-d H:i:s');
    echo "[$timestamp] 📊 Sensor data: " . $message . "\n";
}
?>