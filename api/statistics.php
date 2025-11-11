<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once '../config/database.php';

try {
    // Statistik dasar
    $stats = $pdo->query("
        SELECT 
            MAX(suhu) as subumax,
            MIN(suhu) as subumin,
            AVG(suhu) as suburata,
            MAX(humidity) as humidmax,
            MIN(humidity) as humidmin,
            AVG(humidity) as humidrata,
            MAX(lux) as luxmax,
            MIN(lux) as luxmin,
            AVG(lux) as luxrata
        FROM data_sensor
    ")->fetch(PDO::FETCH_ASSOC);

    // Data dengan suhu dan kelembapan maksimum
    $nilaiSubuMaxHumidMax = $pdo->query("
        SELECT id as idx, suhu as subun, humidity as humid, lux as kecerahan, timestamp
        FROM data_sensor 
        WHERE suhu = (SELECT MAX(suhu) FROM data_sensor)
        AND humidity = (SELECT MAX(humidity) FROM data_sensor)
    ")->fetchAll(PDO::FETCH_ASSOC);

    // Bulan dan tahun dengan data maksimum
    $monthYearMax = $pdo->query("
        SELECT 
            CONCAT(MONTH(timestamp), '-', YEAR(timestamp)) as month_year,
            MAX(suhu) as max_suhu
        FROM data_sensor 
        GROUP BY YEAR(timestamp), MONTH(timestamp) 
        ORDER BY max_suhu DESC 
        LIMIT 2
    ")->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'subumax' => floatval($stats['subumax']),
        'subumin' => floatval($stats['subumin']),
        'suburata' => floatval($stats['suburata']),
        'humidmax' => floatval($stats['humidmax']),
        'humidmin' => floatval($stats['humidmin']),
        'humiddrata' => floatval($stats['humiddrata']),
        'luxmax' => floatval($stats['luxmax']),
        'luxmin' => floatval($stats['luxmin']),
        'luxrata' => floatval($stats['luxrata']),
        'nilai_subu_max_humid_max' => $nilaiSubuMaxHumidMax,
        'month_year_max' => $monthYearMax
    ], JSON_NUMERIC_CHECK);

} catch(PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Gagal mengambil statistik: ' . $e->getMessage()
    ]);
}
