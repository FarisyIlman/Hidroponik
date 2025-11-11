<?php
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Real-time Hydroponic Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .dashboard { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .stat { text-align: center; padding: 15px; }
        .stat-value { font-size: 24px; font-weight: bold; margin: 10px 0; }
        .stat-label { color: #666; font-size: 14px; }
        .online { color: green; }
        .offline { color: red; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background: #f8f9fa; }
    </style>
</head>
<body>
    <h1>🌿 Real-time Hydroponic Monitoring</h1>
    
    <div class="dashboard">
        <!-- Status -->
        <div class="card">
            <h3>System Status</h3>
            <div class="stat">
                <div class="stat-label">MQTT Listener</div>
                <div class="stat-value online">● RUNNING</div>
                <div class="stat-label">Receiving data from Wokwi</div>
            </div>
        </div>

        <!-- Latest Data -->
        <div class="card">
            <h3>Latest Sensor Data</h3>
            <?php
            $stmt = $pdo->query("SELECT * FROM data_sensor ORDER BY timestamp DESC LIMIT 1");
            $latest = $stmt->fetch();
            
            if ($latest) {
                echo "
                <div class='stat'>
                    <div class='stat-label'>Temperature</div>
                    <div class='stat-value' style='color: " . ($latest['suhu'] > 35 ? 'red' : ($latest['suhu'] > 30 ? 'orange' : 'green')) . "'>
                        {$latest['suhu']}°C
                    </div>
                    
                    <div class='stat-label'>Humidity</div>
                    <div class='stat-value' style='color: blue;'>
                        {$latest['humidity']}%
                    </div>
                    
                    <div class='stat-label'>Brightness</div>
                    <div class='stat-value'>
                        {$latest['lux']} lux
                    </div>
                    
                    <div class='stat-label'>Pump Status</div>
                    <div class='stat-value' style='color: " . ($latest['pump_status'] ? 'green' : 'red') . ";'>
                        " . ($latest['pump_status'] ? 'ON' : 'OFF') . "
                    </div>
                </div>
                ";
            } else {
                echo "<p>No data received yet</p>";
            }
            ?>
        </div>

        <!-- Statistics -->
        <div class="card">
            <h3>Statistics</h3>
            <?php
            $stats = $pdo->query("
                SELECT 
                    COUNT(*) as total_records,
                    MAX(suhu) as max_temp,
                    MIN(suhu) as min_temp,
                    AVG(suhu) as avg_temp,
                    MAX(timestamp) as last_update
                FROM data_sensor
            ")->fetch();
            ?>
            <div class='stat'>
                <div class='stat-label'>Total Records</div>
                <div class='stat-value'><?= $stats['total_records'] ?></div>
                
                <div class='stat-label'>Max Temperature</div>
                <div class='stat-value'><?= number_format($stats['max_temp'], 1) ?>°C</div>
                
                <div class='stat-label'>Min Temperature</div>
                <div class='stat-value'><?= number_format($stats['min_temp'], 1) ?>°C</div>
                
                <div class='stat-label'>Last Update</div>
                <div class='stat-value' style='font-size: 14px;'>
                    <?= $stats['last_update'] ? date('H:i:s', strtotime($stats['last_update'])) : 'Never' ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Data Table -->
    <div class="card" style="margin-top: 20px;">
        <h3>Recent Data (Last 10 records)</h3>
        <table>
            <thead>
                <tr>
                    <th>Time</th>
                    <th>Temperature</th>
                    <th>Humidity</th>
                    <th>Brightness</th>
                    <th>Pump</th>
                    <th>Device</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("
                    SELECT * FROM data_sensor 
                    ORDER BY timestamp DESC 
                    LIMIT 10
                ");
                
                while ($row = $stmt->fetch()) {
                    echo "
                    <tr>
                        <td>" . date('H:i:s', strtotime($row['timestamp'])) . "</td>
                        <td style='color: " . ($row['suhu'] > 35 ? 'red' : ($row['suhu'] > 30 ? 'orange' : 'green')) . "'>
                            {$row['suhu']}°C
                        </td>
                        <td>{$row['humidity']}%</td>
                        <td>{$row['lux']} lux</td>
                        <td style='color: " . ($row['pump_status'] ? 'green' : 'red') . "'>
                            " . ($row['pump_status'] ? 'ON' : 'OFF') . "
                        </td>
                        <td>{$row['device_id']}</td>
                    </tr>
                    ";
                }
                ?>
            </tbody>
        </table>
    </div>

    <!-- Auto refresh -->
    <script>
        // Auto refresh every 5 seconds
        setTimeout(() => {
            location.reload();
        }, 5000);
        
        console.log("Dashboard auto-refresh enabled");
    </script>
</body>
</html>