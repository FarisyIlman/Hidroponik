<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MQTT Hydroponic Dashboard</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/paho-mqtt/1.1.0/paho-mqtt.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .card { background: white; padding: 20px; margin: 10px 0; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; }
        .status { padding: 10px; border-radius: 5px; margin: 5px 0; }
        .online { background: #d4edda; color: #155724; }
        .offline { background: #f8d7da; color: #721c24; }
        button { padding: 10px 15px; margin: 5px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-on { background: #28a745; color: white; }
        .btn-off { background: #dc3545; color: white; }
        .sensor-value { font-size: 24px; font-weight: bold; color: #2c5aa0; }
    </style>
</head>
<body>
    <h1>🌿 MQTT Hydroponic Monitoring - REAL TIME</h1>
    
    <div class="card">
        <h2>MQTT Connection Status</h2>
        <div id="connectionStatus" class="status offline">Disconnected</div>
        <button onclick="connectMQTT()">Connect MQTT</button>
        <button onclick="startMQTTListener()">Start Database Listener</button>
    </div>

    <div class="grid">
        <div class="card">
            <h2>📊 Real-time Sensor Data</h2>
            <div id="sensorData">
                <p>Temperature: <span class="sensor-value" id="tempValue">--</span> °C</p>
                <p>Humidity: <span class="sensor-value" id="humidityValue">--</span> %</p>
                <p>Pump: <span id="pumpStatus">--</span></p>
                <p>Last Update: <span id="lastUpdate">--</span></p>
            </div>
        </div>

        <div class="card">
            <h2>🎛️ Device Control</h2>
            <div>
                <button class="btn-on" onclick="controlDevice('pump', true)">Pompa ON</button>
                <button class="btn-off" onclick="controlDevice('pump', false)">Pompa OFF</button>
            </div>
            <div>
                <button class="btn-on" onclick="controlDevice('buzzer', true)">Buzzer ON</button>
                <button class="btn-off" onclick="controlDevice('buzzer', false)">Buzzer OFF</button>
            </div>
        </div>

        <div class="card">
            <h2>📈 Real-time Chart</h2>
            <canvas id="sensorChart" width="400" height="200"></canvas>
        </div>
    </div>

    <div class="card">
        <h2>📋 Message Log</h2>
        <div id="messageLog" style="height: 200px; overflow-y: scroll; border: 1px solid #ddd; padding: 10px; background: #f8f9fa;"></div>
    </div>

    <script>
        let client;
        const broker = "broker.hivemq.com";
        const port = 8084; // WebSocket port untuk browser
        const topicSensor = "hidroponik_itenas/sensor";
        const topicControl = "hidroponik_itenas/control";
        const topicDatabase = "hidroponik_itenas/database";

        let chart;
        let temperatureData = [];
        let humidityData = [];
        let labels = [];

        function connectMQTT() {
            const clientId = "web-dashboard-" + Math.random().toString(16).substr(2, 8);
            
            client = new Paho.MQTT.Client(broker, port, clientId);
            
            client.onConnectionLost = onConnectionLost;
            client.onMessageArrived = onMessageArrived;
            
            const options = {
                timeout: 3,
                onSuccess: onConnect,
                onFailure: onFailure,
                useSSL: true
            };
            
            client.connect(options);
        }

        function onConnect() {
            logMessage("✅ Connected to MQTT broker");
            document.getElementById("connectionStatus").className = "status online";
            document.getElementById("connectionStatus").textContent = "Connected to HiveMQ";
            
            client.subscribe(topicSensor);
            client.subscribe(topicDatabase);
            logMessage("Subscribed to topics: " + topicSensor + ", " + topicDatabase);
        }

        function onFailure(message) {
            logMessage("❌ Connection failed: " + message.errorMessage);
            document.getElementById("connectionStatus").className = "status offline";
            document.getElementById("connectionStatus").textContent = "Connection Failed";
        }

        function onConnectionLost(responseObject) {
            if (responseObject.errorCode !== 0) {
                logMessage("⚠️ Connection lost: " + responseObject.errorMessage);
                document.getElementById("connectionStatus").className = "status offline";
                document.getElementById("connectionStatus").textContent = "Disconnected";
            }
        }

        function onMessageArrived(message) {
            logMessage("📨 Received: " + message.payloadString);
            
            try {
                const data = JSON.parse(message.payloadString);
                updateSensorData(data);
                updateChart(data);
            } catch (e) {
                console.error("Error parsing message:", e);
            }
        }

        function updateSensorData(data) {
            document.getElementById("tempValue").textContent = data.temperature.toFixed(1);
            document.getElementById("humidityValue").textContent = data.humidity.toFixed(1);
            document.getElementById("pumpStatus").textContent = data.pump_status ? "ON 🟢" : "OFF 🔴";
            document.getElementById("lastUpdate").textContent = new Date().toLocaleString();
            
            // Update color based on temperature
            const tempElement = document.getElementById("tempValue");
            if (data.temperature > 35) {
                tempElement.style.color = '#dc3545';
            } else if (data.temperature > 30) {
                tempElement.style.color = '#ffc107';
            } else {
                tempElement.style.color = '#28a745';
            }
        }

        function controlDevice(device, state) {
            const message = JSON.stringify({ [device]: state });
            sendMessage(topicControl, message);
            logMessage(`Sent ${device} control: ${state ? 'ON' : 'OFF'}`);
        }

        function sendMessage(topic, message) {
            if (client && client.isConnected()) {
                const mqttMessage = new Paho.MQTT.Message(message);
                mqttMessage.destinationName = topic;
                client.send(mqttMessage);
                logMessage(`📤 Sent to ${topic}: ${message}`);
            } else {
                logMessage("❌ Cannot send message - not connected");
            }
        }

        function updateChart(data) {
            const now = new Date();
            const timeString = now.toLocaleTimeString();
            
            labels.push(timeString);
            temperatureData.push(data.temperature);
            humidityData.push(data.humidity);
            
            // Keep only last 10 data points
            if (labels.length > 10) {
                labels.shift();
                temperatureData.shift();
                humidityData.shift();
            }
            
            if (!chart) {
                initializeChart();
            } else {
                chart.update();
            }
        }

        function initializeChart() {
            const ctx = document.getElementById('sensorChart').getContext('2d');
            chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Temperature (°C)',
                            data: temperatureData,
                            borderColor: 'rgb(255, 99, 132)',
                            backgroundColor: 'rgba(255, 99, 132, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                        },
                        {
                            label: 'Humidity (%)',
                            data: humidityData,
                            borderColor: 'rgb(54, 162, 235)',
                            backgroundColor: 'rgba(54, 162, 235, 0.1)',
                            borderWidth: 2,
                            tension: 0.4,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    scales: {
                        y: {
                            beginAtZero: false
                        }
                    }
                }
            });
        }

        function logMessage(message) {
            const log = document.getElementById('messageLog');
            const timestamp = new Date().toLocaleTimeString();
            log.innerHTML = `<div><small>[${timestamp}]</small> ${message}</div>` + log.innerHTML;
            
            // Auto scroll to top
            log.scrollTop = 0;
        }

        function startMQTTListener() {
            fetch('run-mqtt-listener.php')
                .then(response => response.text())
                .then(data => {
                    logMessage("🔄 Starting PHP MQTT Listener...");
                    logMessage(data);
                })
                .catch(error => {
                    logMessage("❌ Error starting listener: " + error);
                });
        }

        // Auto connect on page load
        window.onload = connectMQTT;
    </script>
</body>
</html>