<?php
header('Content-Type: text/plain');
echo "Testing PHP...\n";

// Test database connection
$host = 'localhost';
$dbname = 'hidroponik';
$username = 'root';
$password = '1234';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    echo "✓ Database connected\n";
    
    // Test query
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM data_sensor");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✓ Total data: " . $result['total'] . "\n";
    
    // Test data
    $stmt = $pdo->query("SELECT * FROM data_sensor ORDER BY timestamp DESC LIMIT 5");
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "✓ Sample data:\n";
    print_r($data);
    
} catch(PDOException $e) {
    echo "✗ Database error: " . $e->getMessage() . "\n";
}
?>