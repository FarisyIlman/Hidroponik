<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🌿 Smart Hydroponic Monitor</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <i class="fas fa-leaf"></i>
                    <span>SmartHydro</span>
                </div>
                <nav class="nav">
                    <a href="#dashboard" class="nav-link active">Dashboard</a>
                    <a href="#data" class="nav-link">Data</a>
                    <a href="#analytics" class="nav-link">Analytics</a>
                </nav>
                <div class="header-actions">
                    <button class="btn-icon" id="themeToggle">
                        <i class="fas fa-moon"></i>
                    </button>
                    <div class="current-time" id="currentTime"></div>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <!-- Welcome Section -->
        <section class="welcome-section">
            <div class="welcome-card">
                <div class="welcome-content">
                    <h1>Smart Hydroponic Monitoring</h1>
                    <p>Monitor and analyze your hydroponic system in real-time with advanced sensors and analytics</p>
                    <div class="status-indicators">
                        <div class="status-item online">
                            <i class="fas fa-circle"></i>
                            <span>System Online</span>
                        </div>
                        <div class="status-item sensors">
                            <i class="fas fa-microchip"></i>
                            <span>3 Sensors Active</span>
                        </div>
                    </div>
                </div>
                <div class="welcome-graphic">
                    <i class="fas fa-seedling"></i>
                </div>
            </div>
        </section>

        <!-- Quick Stats -->
        <section class="quick-stats">
            <div class="stat-card temperature">
                <div class="stat-icon">
                    <i class="fas fa-thermometer-half"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Temperature</div>
                    <div class="stat-value" id="currentTemp">--°C</div>
                    <div class="stat-trend" id="tempTrend">
                        <i class="fas fa-arrow-up"></i>
                        <span>Stable</span>
                    </div>
                </div>
            </div>

            <div class="stat-card humidity">
                <div class="stat-icon">
                    <i class="fas fa-tint"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Humidity</div>
                    <div class="stat-value" id="currentHumidity">--%</div>
                    <div class="stat-trend" id="humidityTrend">
                        <i class="fas fa-arrow-right"></i>
                        <span>Normal</span>
                    </div>
                </div>
            </div>

            <div class="stat-card brightness">
                <div class="stat-icon">
                    <i class="fas fa-sun"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">Brightness</div>
                    <div class="stat-value" id="currentLux">-- lux</div>
                    <div class="stat-trend" id="luxTrend">
                        <i class="fas fa-arrow-down"></i>
                        <span>Optimal</span>
                    </div>
                </div>
            </div>

            <div class="stat-card health">
                <div class="stat-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <div class="stat-info">
                    <div class="stat-label">System Health</div>
                    <div class="stat-value">98%</div>
                    <div class="stat-trend positive">
                        <i class="fas fa-check-circle"></i>
                        <span>Excellent</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Content Grid -->
        <div class="main-grid">
            <!-- Left Column -->
            <div class="left-column">
                <!-- Add Data Form -->
                <div class="card form-card">
                    <div class="card-header">
                        <h3><i class="fas fa-plus-circle"></i> Add Sensor Data</h3>
                        <div class="card-actions">
                            <button class="btn-sm" id="clearForm">
                                <i class="fas fa-eraser"></i> Clear
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <form id="sensorForm" class="modern-form">
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-thermometer-half"></i>
                                    Temperature (°C)
                                </label>
                                <input type="number" step="0.1" id="suhu" class="form-input" placeholder="Enter temperature..." required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-tint"></i>
                                    Humidity (%)
                                </label>
                                <input type="number" step="0.1" id="humidity" class="form-input" placeholder="Enter humidity..." required>
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">
                                    <i class="fas fa-sun"></i>
                                    Brightness (lux)
                                </label>
                                <input type="number" step="0.1" id="lux" class="form-input" placeholder="Enter brightness..." required>
                            </div>
                            
                            <button type="submit" class="btn-primary btn-full">
                                <i class="fas fa-paper-plane"></i>
                                Submit Data
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="card stats-card">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-bar"></i> Statistics Overview</h3>
                    </div>
                    <div class="card-body">
                        <div class="stats-grid">
                            <div class="stat-item">
                                <div class="stat-item-label">Max Temperature</div>
                                <div class="stat-item-value" id="subumax">--°C</div>
                                <div class="stat-item-icon hot">
                                    <i class="fas fa-fire"></i>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-item-label">Min Temperature</div>
                                <div class="stat-item-value" id="subumin">--°C</div>
                                <div class="stat-item-icon cold">
                                    <i class="fas fa-snowflake"></i>
                                </div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-item-label">Average Temp</div>
                                <div class="stat-item-value" id="suburata">--°C</div>
                                <div class="stat-item-icon avg">
                                    <i class="fas fa-sliders-h"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="right-column">
                <!-- Chart -->
                <div class="card chart-card">
                    <div class="card-header">
                        <h3><i class="fas fa-chart-line"></i> Real-time Monitoring</h3>
                        <div class="chart-controls">
                            <button class="btn-sm active" data-period="1h">1H</button>
                            <button class="btn-sm" data-period="6h">6H</button>
                            <button class="btn-sm" data-period="24h">24H</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <canvas id="sensorChart" width="400" height="200"></canvas>
                    </div>
                </div>

                <!-- Recent Data -->
                <div class="card data-card">
                    <div class="card-header">
                        <h3><i class="fas fa-table"></i> Recent Data</h3>
                        <button class="btn-sm" id="refreshData">
                            <i class="fas fa-sync-alt"></i> Refresh
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="data-table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Time</th>
                                        <th>Temp</th>
                                        <th>Humidity</th>
                                        <th>Light</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody id="dataTable">
                                    <!-- Data will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Peak Performance Section -->
        <section class="peak-section">
            <div class="card peak-card">
                <div class="card-header">
                    <h3><i class="fas fa-trophy"></i> Peak Performance Records</h3>
                </div>
                <div class="card-body">
                    <div id="maxData" class="peak-records">
                        <!-- Peak data will be loaded here -->
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Loading Spinner -->
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner"></div>
    </div>

    <!-- Notification -->
    <div class="notification" id="notification">
        <div class="notification-content">
            <i class="fas fa-check-circle"></i>
            <span id="notificationMessage">Operation completed successfully</span>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>