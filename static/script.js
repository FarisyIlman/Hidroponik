// API Base URL
const API_BASE = 'api';

// Show notification
function showNotification(message, type = 'success') {
    const notification = document.getElementById('notification');
    const messageEl = document.getElementById('notificationMessage');
    const icon = notification.querySelector('i');
    
    messageEl.textContent = message;
    notification.className = `notification ${type}`;
    
    if (type === 'success') {
        icon.className = 'fas fa-check-circle';
        notification.style.background = 'linear-gradient(135deg, #10b981, #059669)';
    } else if (type === 'error') {
        icon.className = 'fas fa-exclamation-circle';
        notification.style.background = 'linear-gradient(135deg, #ef4444, #dc2626)';
    } else if (type === 'warning') {
        icon.className = 'fas fa-exclamation-triangle';
        notification.style.background = 'linear-gradient(135deg, #f59e0b, #d97706)';
    }
    
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 4000);
}

// Loading spinner
function showLoading() {
    document.getElementById('loadingSpinner').style.display = 'flex';
}

function hideLoading() {
    document.getElementById('loadingSpinner').style.display = 'none';
}

// Fungsi memuat semua data sensor
async function loadSensorData() {
    showLoading();
    try {
        const response = await fetch(`${API_BASE}/sensor.php`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.status === 'success') {
            displayDataTable(result.data);
            updateCurrentReadings(result.data);
            updateChart(result.data);
            showNotification('Data sensor berhasil dimuat', 'success');
        } else {
            throw new Error(result.message || 'Gagal memuat data');
        }
    } catch (error) {
        console.error('Error loading sensor data:', error);
        showNotification(`Error: ${error.message}`, 'error');
        displayDataTable([]); // Clear table
    } finally {
        hideLoading();
    }
}

// Update current readings di quick stats
function updateCurrentReadings(data) {
    if (data && data.length > 0) {
        const latest = data[0];
        document.getElementById('currentTemp').textContent = `${latest.suhu}°C`;
        document.getElementById('currentHumidity').textContent = `${latest.humidity}%`;
        document.getElementById('currentLux').textContent = `${latest.lux} lux`;
    }
}

// Tampilkan data dalam tabel
function displayDataTable(data) {
    const tbody = document.getElementById('dataTable');
    
    if (!data || data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="5" style="text-align: center; padding: 2rem; color: var(--text-muted);">
                    <i class="fas fa-database" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                    Tidak ada data sensor yang tersedia
                </td>
            </tr>
        `;
        return;
    }
    
    let html = '';
    
    data.slice(0, 10).forEach(item => {
        const timestamp = new Date(item.timestamp);
        const timeString = timestamp.toLocaleTimeString('id-ID', { 
            hour: '2-digit', 
            minute: '2-digit' 
        });
        const dateString = timestamp.toLocaleDateString('id-ID');
        
        // Determine status based on temperature
        let status = 'optimal';
        let statusText = 'Optimal';
        if (item.suhu > 35) {
            status = 'critical';
            statusText = 'Panas';
        } else if (item.suhu > 30) {
            status = 'warning';
            statusText = 'Hangat';
        }
        
        html += `
            <tr>
                <td>
                    <div style="font-weight: 600;">${timeString}</div>
                    <div style="font-size: 0.75rem; color: var(--text-muted);">${dateString}</div>
                </td>
                <td style="font-weight: 700; color: ${item.suhu > 35 ? '#ef4444' : item.suhu > 30 ? '#f59e0b' : '#10b981'};">${item.suhu}°C</td>
                <td>${item.humidity}%</td>
                <td>${item.lux} lux</td>
                <td><span class="status-badge ${status}">${statusText}</span></td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

// Fungsi memuat statistik
async function loadStatistics() {
    try {
        const response = await fetch(`${API_BASE}/statistics.php`);
        
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        
        const result = await response.json();
        
        if (result.status === 'success') {
            document.getElementById('subumax').textContent = result.subumax + '°C';
            document.getElementById('subumin').textContent = result.subumin + '°C';
            document.getElementById('suburata').textContent = result.suburata.toFixed(2) + '°C';
            
            // Tampilkan data maksimum
            displayMaxData(result.nilai_subu_max_humid_max);
        } else {
            throw new Error(result.message || 'Gagal memuat statistik');
        }
    } catch (error) {
        console.error('Error loading statistics:', error);
        showNotification(`Error statistik: ${error.message}`, 'error');
    }
}

// Tampilkan data maksimum
function displayMaxData(data) {
    const container = document.getElementById('maxData');
    
    if (!data || data.length === 0) {
        container.innerHTML = `
            <div style="text-align: center; padding: 2rem; color: var(--text-muted);">
                <i class="fas fa-trophy" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
                <p>Tidak ada data rekor tersedia</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    
    data.forEach((item, index) => {
        const timestamp = new Date(item.timestamp);
        const dateString = timestamp.toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
        const timeString = timestamp.toLocaleTimeString('id-ID');
        
        html += `
            <div class="peak-record">
                <div class="peak-record-icon">
                    <i class="fas fa-fire"></i>
                </div>
                <div class="peak-record-content">
                    <div class="peak-record-value">${item.subun}°C & ${item.humid}% Humidity</div>
                    <div class="peak-record-details">
                        <div>Brightness: ${item.kecerahan} lux</div>
                        <div>${dateString} ${timeString}</div>
                    </div>
                </div>
                <div class="peak-record-badge">Record</div>
            </div>
        `;
    });
    
    container.innerHTML = html;
}

// Inisialisasi chart
let sensorChart;
function updateChart(data) {
    const ctx = document.getElementById('sensorChart').getContext('2d');
    
    if (!data || data.length === 0) {
        // Show placeholder if no data
        if (sensorChart) {
            sensorChart.destroy();
        }
        
        ctx.fillStyle = 'var(--text-muted)';
        ctx.font = '16px Inter';
        ctx.textAlign = 'center';
        ctx.fillText('Tidak ada data untuk ditampilkan', 200, 100);
        return;
    }
    
    // Batasi data untuk chart (15 data terbaru)
    const chartData = data.slice(0, 15).reverse();
    
    const labels = chartData.map(item => 
        new Date(item.timestamp).toLocaleTimeString('id-ID', {
            hour: '2-digit',
            minute: '2-digit'
        })
    );
    
    if (sensorChart) {
        sensorChart.destroy();
    }
    
    sensorChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Suhu (°C)',
                    data: chartData.map(item => item.suhu),
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y',
                },
                {
                    label: 'Kelembapan (%)',
                    data: chartData.map(item => item.humidity),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    yAxisID: 'y',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index',
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: 'var(--text-primary)',
                        usePointStyle: true,
                        padding: 20,
                    }
                },
                tooltip: {
                    backgroundColor: 'var(--bg-card)',
                    titleColor: 'var(--text-primary)',
                    bodyColor: 'var(--text-primary)',
                    borderColor: 'var(--border)',
                    borderWidth: 1,
                    usePointStyle: true,
                }
            },
            scales: {
                x: {
                    grid: {
                        color: 'var(--border)',
                    },
                    ticks: {
                        color: 'var(--text-secondary)',
                    }
                },
                y: {
                    beginAtZero: false,
                    grid: {
                        color: 'var(--border)',
                    },
                    ticks: {
                        color: 'var(--text-secondary)',
                    }
                }
            }
        }
    });
}

// Handle form submission
document.getElementById('sensorForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = {
        suhu: parseFloat(document.getElementById('suhu').value),
        humidity: parseFloat(document.getElementById('humidity').value),
        lux: parseFloat(document.getElementById('lux').value)
    };
    
    // Validation
    if (isNaN(formData.suhu) || isNaN(formData.humidity) || isNaN(formData.lux)) {
        showNotification('Harap isi semua field dengan angka yang valid', 'warning');
        return;
    }
    
    showLoading();
    
    try {
        const response = await fetch(`${API_BASE}/store.php`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData)
        });
        
        const result = await response.json();
        
        if (result.status === 'success') {
            showNotification('Data sensor berhasil disimpan!', 'success');
            // Reset form
            document.getElementById('sensorForm').reset();
            // Reload data
            await loadSensorData();
            await loadStatistics();
        } else {
            throw new Error(result.message || 'Gagal menyimpan data');
        }
    } catch (error) {
        console.error('Error saving data:', error);
        showNotification(`Gagal menyimpan data: ${error.message}`, 'error');
    } finally {
        hideLoading();
    }
});

// Clear form
document.getElementById('clearForm').addEventListener('click', function(e) {
    e.preventDefault();
    document.getElementById('sensorForm').reset();
    showNotification('Form telah dibersihkan', 'warning');
});

// Refresh data
document.getElementById('refreshData').addEventListener('click', function() {
    loadSensorData();
    loadStatistics();
    showNotification('Data diperbarui', 'success');
});

// Chart period controls
document.querySelectorAll('.chart-controls .btn-sm').forEach(button => {
    button.addEventListener('click', function() {
        document.querySelectorAll('.chart-controls .btn-sm').forEach(btn => {
            btn.classList.remove('active');
        });
        this.classList.add('active');
        // Implement period filtering here if needed
        showNotification(`Period changed to ${this.textContent}`, 'warning');
    });
});

// Theme Toggle
const themeToggle = document.getElementById('themeToggle');
const themeIcon = themeToggle.querySelector('i');

themeToggle.addEventListener('click', () => {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    if (currentTheme === 'dark') {
        document.documentElement.removeAttribute('data-theme');
        themeIcon.className = 'fas fa-moon';
        localStorage.setItem('theme', 'light');
        showNotification('Light mode diaktifkan', 'success');
    } else {
        document.documentElement.setAttribute('data-theme', 'dark');
        themeIcon.className = 'fas fa-sun';
        localStorage.setItem('theme', 'dark');
        showNotification('Dark mode diaktifkan', 'success');
    }
});

// Load saved theme
const savedTheme = localStorage.getItem('theme');
if (savedTheme === 'dark') {
    document.documentElement.setAttribute('data-theme', 'dark');
    themeIcon.className = 'fas fa-sun';
}

// Update current time
function updateTime() {
    const now = new Date();
    document.getElementById('currentTime').textContent = 
        now.toLocaleTimeString('id-ID', { 
            hour: '2-digit', 
            minute: '2-digit',
            second: '2-digit'
        });
}
setInterval(updateTime, 1000);
updateTime();

// Auto-refresh data every 30 seconds
setInterval(() => {
    loadSensorData();
}, 30000);

// Load data saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    loadSensorData();
    loadStatistics();
    showNotification('Sistem monitoring siap!', 'success');
});