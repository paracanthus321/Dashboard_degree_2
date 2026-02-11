<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Drone Underwater</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* CSS SIMPLE */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            background: #0f172a; 
            color: white; 
            font-family: Arial; 
            padding: 20px; 
        }
        .container { max-width: 1200px; margin: 0 auto; }
        .header { 
            background: #1e293b; 
            padding: 20px; 
            border-radius: 10px; 
            margin-bottom: 20px;
            text-align: center;
        }
        .sensors {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-bottom: 20px;
        }
        .sensor-card {
            background: #1e293b;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #3b82f6;
        }
        .sensor-value {
            font-size: 2.5rem;
            font-weight: bold;
            color: #3b82f6;
            margin: 10px 0;
        }
        .chart-box {
            background: #1e293b;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            height: 300px;
        }
        .status {
            background: #1e293b;
            padding: 15px;
            border-radius: 10px;
            display: flex;
            justify-content: space-between;
        }
        .connection {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .dot {
            width: 10px;
            height: 10px;
            background: #10b981;
            border-radius: 50%;
            animation: pulse 1s infinite;
        }
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        @media (min-width: 768px) {
            .sensors { grid-template-columns: repeat(4, 1fr); }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <div class="header">
            <h1><i class="fas fa-water"></i> Monitoring Kualitas Air</h1>
            <p>SE-PHONK_Dashboard</p>
            <div class="connection">
                <div class="dot"></div>
                <span id="status-text">Connected to Drone</span>
                <span style="margin-left: 20px;">Update: <span id="last-update">--:--:--</span></span>
            </div>
        </div>

        <!-- SENSOR CARDS -->
        <div class="sensors">
            <div class="sensor-card">
                <h3><i class="fas fa-vial"></i> pH Air</h3>
                <div class="sensor-value" id="ph-value">7.2</div>
                <div id="ph-status">Normal</div>
            </div>
            <div class="sensor-card">
                <h3><i class="fas fa-water"></i> Kekeruhan</h3>
                <div class="sensor-value" id="turbidity-value">5.2 NTU</div>
                <div id="turbidity-status">Jernih</div>
            </div>
            <div class="sensor-card">
                <h3><i class="fas fa-thermometer-half"></i> Suhu</h3>
                <div class="sensor-value" id="temperature-value">24.5°C</div>
                <div id="temperature-status">Ideal</div>
            </div>
            <div class="sensor-card">
                <h3><i class="fas fa-lungs"></i> Oksigen</h3>
                <div class="sensor-value" id="oxygen-value">6.8 mg/L</div>
                <div id="oxygen-status">Baik</div>
            </div>
        </div>

        <!-- CHART -->
        <div class="chart-box">
            <h3><i class="fas fa-chart-line"></i> Grafik 6 Jam Terakhir</h3>
            <canvas id="myChart"></canvas>
        </div>

        <!-- DRONE STATUS -->
        <div class="status">
            <div>
                <h4><i class="fas fa-robot"></i> Status Drone</h4>
                <div>Kedalaman: <span id="depth-value">12.5 m</span></div>
                <div>Baterai: <span id="battery-value">87%</span></div>
            </div>
            <div>
                <button onclick="takeSample()" style="
                    background: #3b82f6;
                    color: white;
                    border: none;
                    padding: 10px 20px;
                    border-radius: 5px;
                    cursor: pointer;
                ">
                    <i class="fas fa-flask"></i> Ambil Sample
                </button>
            </div>
        </div>
    </div>

    <script>
        // DATA AWAL
        let sensorData = {
            ph: 7.2,
            turbidity: 5.2,
            temperature: 24.5,
            oxygen: 6.8,
            depth: 12.5,
            battery: 87
        };

        // CHART
        let myChart;
        function initChart() {
            const ctx = document.getElementById('myChart').getContext('2d');
            myChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['-5h', '-4h', '-3h', '-2h', '-1h', 'Now'],
                    datasets: [{
                        label: 'pH',
                        data: [7.0, 7.1, 7.3, 7.2, 7.1, 7.2],
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { labels: { color: 'white' } }
                    },
                    scales: {
                        x: { ticks: { color: '#94a3b8' } },
                        y: { ticks: { color: '#94a3b8' } }
                    }
                }
            });
        }

        // UPDATE DATA
        function updateData() {
            // Data dummy (nanti ganti dengan data real)
            sensorData.ph = (6.5 + Math.random() * 1.5).toFixed(1);
            sensorData.turbidity = (3 + Math.random() * 10).toFixed(1);
            sensorData.temperature = (22 + Math.random() * 6).toFixed(1);
            sensorData.oxygen = (5 + Math.random() * 4).toFixed(1);
            sensorData.battery = Math.max(0, sensorData.battery - 0.1).toFixed(1);

            // Update tampilan
            document.getElementById('ph-value').textContent = sensorData.ph;
            document.getElementById('turbidity-value').textContent = sensorData.turbidity + ' NTU';
            document.getElementById('temperature-value').textContent = sensorData.temperature + '°C';
            document.getElementById('oxygen-value').textContent = sensorData.oxygen + ' mg/L';
            document.getElementById('battery-value').textContent = sensorData.battery + '%';

            // Update status
            updateStatus();
            
            // Update chart
            updateChart();
            
            // Update waktu
            const now = new Date();
            document.getElementById('last-update').textContent = 
                now.getHours().toString().padStart(2, '0') + ':' +
                now.getMinutes().toString().padStart(2, '0') + ':' +
                now.getSeconds().toString().padStart(2, '0');
        }

        function updateStatus() {
            // Update status text
            document.getElementById('ph-status').textContent = 
                sensorData.ph < 6.5 ? 'Asam' : sensorData.ph > 8.5 ? 'Basa' : 'Normal';
            document.getElementById('turbidity-status').textContent = 
                sensorData.turbidity < 5 ? 'Jernih' : sensorData.turbidity < 10 ? 'Sedang' : 'Keruh';
            document.getElementById('temperature-status').textContent = 
                sensorData.temperature < 20 ? 'Dingin' : sensorData.temperature > 26 ? 'Hangat' : 'Ideal';
            document.getElementById('oxygen-status').textContent = 
                sensorData.oxygen < 5 ? 'Rendah' : sensorData.oxygen < 6.5 ? 'Cukup' : 'Baik';
        }

        function updateChart() {
            // Tambah data baru ke chart
            myChart.data.datasets[0].data.push(sensorData.ph);
            myChart.data.datasets[0].data.shift(); // Hapus data terlama
            myChart.update();
        }

        function takeSample() {
            alert('Perintah dikirim: Ambil sample air');
            // Kirim perintah ke drone via API
            fetch('/api/take-sample', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ command: 'take_sample' })
            });
        }

        // JALANKAN SAAT HALAMAN LOAD
        document.addEventListener('DOMContentLoaded', function() {
            initChart();
            updateData();
            // Update setiap 5 detik
            setInterval(updateData, 5000);
        });
    </script>
</body>
</html>