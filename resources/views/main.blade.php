<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Monitoring Suhu & Lingkungan</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #0c1a2d 0%, #152642 100%);
            color: #ffffff;
            min-height: 100vh;
            padding: 20px;
        }
        
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 25px;
        }
        
        /* Header Styles - Layout Baru */
        .dashboard-header {
            background: linear-gradient(to right, #1b263b, #0d1b2a);
            color: white;
            padding: 25px 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            display: flex;
            flex-direction: column;
            gap: 20px;
            border-left: 8px solid #4361ee;
            position: relative;
            overflow: hidden;
        }
        
        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header-title h1 {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(to right, #ffffff, #a0aec0);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            line-height: 1.1;
        }
        
        .header-title h2 {
            font-size: 1.3rem;
            font-weight: 400;
            color: #4cc9f0;
            margin-top: 5px;
        }
        
        .header-controls {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .connection-status {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, 0.05);
            padding: 10px 20px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .status-indicator {
            width: 12px;
            height: 12px;
            background-color: #4caf50;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        
        .last-update {
            color: #a0aec0;
            font-size: 0.9rem;
        }
        
        .header-stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 10px;
        }
        
        .stat-card {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            background: rgba(255, 255, 255, 0.05);
            transform: translateY(-3px);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .stat-icon.temperature {
            background: rgba(33, 150, 243, 0.15);
            color: #2196f3;
        }
        
        .stat-icon.humidity {
            background: rgba(76, 175, 80, 0.15);
            color: #4caf50;
        }
        
        .stat-icon.air {
            background: rgba(255, 152, 0, 0.15);
            color: #ff9800;
        }
        
        .stat-icon.power {
            background: rgba(255, 87, 34, 0.15);
            color: #ff5722;
        }
        
        .stat-info {
            flex: 1;
        }
        
        .stat-value {
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .stat-label {
            font-size: 0.9rem;
            color: #a0aec0;
            margin-top: 3px;
        }
        
        /* Main Content Layout - Grid Baru */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: auto auto;
            gap: 25px;
        }
        
        /* Sensor Cards - Layout Grid */
        .sensor-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .sensor-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
        }
        
        .sensor-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 6px;
        }
        
        .card-temperature::before {
            background: linear-gradient(to right, #2196f3, #21cbf3);
        }
        
        .card-humidity::before {
            background: linear-gradient(to right, #4caf50, #8bc34a);
        }
        
        .card-air::before {
            background: linear-gradient(to right, #ff9800, #ffb74d);
        }
        
        .card-power::before {
            background: linear-gradient(to right, #ff5722, #ff8a65);
        }
        
        .sensor-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
        }
        
        .sensor-icon {
            font-size: 2.2rem;
        }
        
        .card-temperature .sensor-icon {
            color: #2196f3;
        }
        
        .card-humidity .sensor-icon {
            color: #4caf50;
        }
        
        .card-air .sensor-icon {
            color: #ff9800;
        }
        
        .card-power .sensor-icon {
            color: #ff5722;
        }
        
        .sensor-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .card-temperature .sensor-status {
            background: rgba(33, 150, 243, 0.15);
            color: #2196f3;
        }
        
        .card-humidity .sensor-status {
            background: rgba(76, 175, 80, 0.15);
            color: #4caf50;
        }
        
        .card-air .sensor-status {
            background: rgba(255, 152, 0, 0.15);
            color: #ff9800;
        }
        
        .card-power .sensor-status {
            background: rgba(255, 87, 34, 0.15);
            color: #ff5722;
        }
        
        .sensor-value {
            font-size: 2.8rem;
            font-weight: 800;
            margin: 10px 0;
        }
        
        .card-temperature .sensor-value {
            color: #2196f3;
        }
        
        .card-humidity .sensor-value {
            color: #4caf50;
        }
        
        .card-air .sensor-value {
            color: #ff9800;
        }
        
        .card-power .sensor-value {
            color: #ff5722;
        }
        
        .sensor-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .sensor-subtitle {
            font-size: 0.9rem;
            color: #a0aec0;
        }
        
        .quality-indicator {
            width: 100%;
            height: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
            margin: 20px 0 15px 0;
            overflow: hidden;
        }
        
        .quality-bar {
            height: 100%;
            border-radius: 4px;
        }
        
        .card-temperature .quality-bar {
            background: linear-gradient(to right, #2196f3, #21cbf3);
        }
        
        .card-humidity .quality-bar {
            background: linear-gradient(to right, #4caf50, #8bc34a);
        }
        
        .card-air .quality-bar {
            background: linear-gradient(to right, #ff9800, #ffb74d);
        }
        
        .card-power .quality-bar {
            background: linear-gradient(to right, #ff5722, #ff8a65);
        }
        
        .quality-info {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: #a0aec0;
        }
        
        /* Chart Container - Span 2 Kolom */
        .chart-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            grid-column: span 2;
            display: flex;
            flex-direction: column;
        }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        
        .chart-header h2 {
            font-size: 1.6rem;
            color: #4cc9f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .time-selector {
            display: flex;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            padding: 5px;
        }
        
        .time-btn {
            padding: 8px 16px;
            background: transparent;
            border: none;
            color: #a0aec0;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .time-btn:hover {
            color: #ffffff;
        }
        
        .time-btn.active {
            background: rgba(76, 201, 240, 0.2);
            color: #4cc9f0;
        }
        
        /* Chart Styles */
        .chart {
            flex-grow: 1;
            position: relative;
            height: 250px;
        }
        
        .chart-grid {
            position: absolute;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        
        .grid-line {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            height: 1px;
        }
        
        .chart-content {
            position: absolute;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .y-axis {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 10px 0;
            width: 40px;
            text-align: right;
        }
        
        .y-label {
            color: #a0aec0;
            font-weight: 600;
            font-size: 0.8rem;
        }
        
        .x-axis {
            position: absolute;
            bottom: 0;
            left: 40px;
            width: calc(100% - 40px);
            display: flex;
            justify-content: space-between;
            padding-top: 20px;
        }
        
        .x-label {
            color: #a0aec0;
            font-size: 0.8rem;
            transform: rotate(-45deg);
            transform-origin: left top;
            width: 20px;
            text-align: center;
        }
        
        .chart-line {
            position: absolute;
            top: 0;
            left: 40px;
            width: calc(100% - 40px);
            height: calc(100% - 40px);
        }
        
        .line-path {
            fill: none;
            stroke-width: 3;
            stroke-linecap: round;
            filter: drop-shadow(0 5px 10px rgba(33, 150, 243, 0.3));
        }
        
        /* Data Table */
        .data-table-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            grid-column: span 2;
        }
        
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .table-header h2 {
            font-size: 1.6rem;
            color: #4cc9f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .data-table th {
            text-align: left;
            padding: 15px;
            color: #a0aec0;
            font-weight: 600;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .data-table td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        
        .data-table tr:hover {
            background: rgba(255, 255, 255, 0.03);
        }
        
        .trend-up {
            color: #4caf50;
        }
        
        .trend-down {
            color: #ff5722;
        }
        
        .trend-stable {
            color: #a0aec0;
        }
        
        /* Footer */
        .dashboard-footer {
            text-align: center;
            color: #718096;
            font-size: 0.9rem;
            padding: 20px;
            margin-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .chart-container, .data-table-container {
                grid-column: span 1;
            }
            
            .header-stats {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (max-width: 768px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            
            .header-top {
                flex-direction: column;
                gap: 20px;
                text-align: center;
            }
            
            .header-controls {
                flex-direction: column;
                align-items: center;
            }
            
            .header-stats {
                grid-template-columns: 1fr;
            }
            
            .chart-header {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }
            
            .time-selector {
                width: 100%;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-top">
                <div class="header-title">
                    <h1>Dashboard Monitoring Suhu & Lingkungan</h1>
                    <h2>Sistem Pemantauan Real-time Kualitas Lingkungan</h2>
                </div>
                
                <div class="header-controls">
                    <div class="connection-status">
                        <div class="status-indicator"></div>
                        <span>Koneksi Stabil - Real-time</span>
                    </div>
                    <div class="last-update">
                        Update: <strong id="last-update">08:00:54</strong>
                    </div>
                </div>
            </div>
            
            <div class="header-stats">
                <div class="stat-card">
                    <div class="stat-icon temperature">
                        <i class="fas fa-thermometer-half"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value" id="avg-temperature">26.5°C</div>
                        <div class="stat-label">Suhu Rata-rata</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon humidity">
                        <i class="fas fa-tint"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value" id="avg-humidity">68%</div>
                        <div class="stat-label">Kelembaban</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon air">
                        <i class="fas fa-wind"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value" id="avg-air">88 AQI</div>
                        <div class="stat-label">Kualitas Udara</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon power">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value" id="avg-power">245W</div>
                        <div class="stat-label">Konsumsi Daya</div>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Main Content Grid -->
        <div class="dashboard-grid">
            <!-- Sensor Cards -->
            <div class="sensor-card card-temperature">
                <div class="sensor-header">
                    <div class="sensor-icon">
                        <i class="fas fa-thermometer-half"></i>
                    </div>
                    <div class="sensor-status" id="temp-status">NORMAL</div>
                </div>
                <div class="sensor-value" id="temperature-value">26.5°C</div>
                <div class="sensor-title">Suhu Lingkungan</div>
                <div class="sensor-subtitle">Sensor DHT22</div>
                
                <div class="quality-indicator">
                    <div class="quality-bar" id="temp-bar" style="width: 65%;"></div>
                </div>
                
                <div class="quality-info">
                    <span>Min: 24°C</span>
                    <span id="temp-percent">65%</span>
                    <span>Max: 30°C</span>
                </div>
            </div>
            
            <div class="sensor-card card-humidity">
                <div class="sensor-header">
                    <div class="sensor-icon">
                        <i class="fas fa-tint"></i>
                    </div>
                    <div class="sensor-status" id="humidity-status">IDEAL</div>
                </div>
                <div class="sensor-value" id="humidity-value">68%</div>
                <div class="sensor-title">Kelembaban</div>
                <div class="sensor-subtitle">Relative Humidity</div>
                
                <div class="quality-indicator">
                    <div class="quality-bar" id="humidity-bar" style="width: 68%;"></div>
                </div>
                
                <div class="quality-info">
                    <span>Min: 40%</span>
                    <span id="humidity-percent">68%</span>
                    <span>Max: 80%</span>
                </div>
            </div>
            
            <div class="sensor-card card-air">
                <div class="sensor-header">
                    <div class="sensor-icon">
                        <i class="fas fa-wind"></i>
                    </div>
                    <div class="sensor-status" id="air-status">BAIK</div>
                </div>
                <div class="sensor-value" id="air-value">88 AQI</div>
                <div class="sensor-title">Kualitas Udara</div>
                <div class="sensor-subtitle">Air Quality Index</div>
                
                <div class="quality-indicator">
                    <div class="quality-bar" id="air-bar" style="width: 88%;"></div>
                </div>
                
                <div class="quality-info">
                    <span>Buruk: 150</span>
                    <span id="air-percent">88%</span>
                    <span>Baik: 50</span>
                </div>
            </div>
            
            <div class="sensor-card card-power">
                <div class="sensor-header">
                    <div class="sensor-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <div class="sensor-status" id="power-status">EFISIEN</div>
                </div>
                <div class="sensor-value" id="power-value">245W</div>
                <div class="sensor-title">Konsumsi Daya</div>
                <div class="sensor-subtitle">Total Watt</div>
                
                <div class="quality-indicator">
                    <div class="quality-bar" id="power-bar" style="width: 45%;"></div>
                </div>
                
                <div class="quality-info">
                    <span>Min: 200W</span>
                    <span id="power-percent">45%</span>
                    <span>Max: 280W</span>
                </div>
            </div>
            
            <!-- Chart Area -->
            <div class="chart-container">
                <div class="chart-header">
                    <h2><i class="fas fa-chart-line"></i> Tren Suhu & Kelembaban 24 Jam</h2>
                    <div class="time-selector">
                        <button class="time-btn active">6 Jam</button>
                        <button class="time-btn">24 Jam</button>
                        <button class="time-btn">7 Hari</button>
                    </div>
                </div>
                
                <div class="chart">
                    <!-- Grid Lines -->
                    <div class="chart-grid">
                        <div class="grid-line"></div>
                        <div class="grid-line"></div>
                        <div class="grid-line"></div>
                        <div class="grid-line"></div>
                        <div class="grid-line"></div>
                    </div>
                    
                    <!-- Y Axis Labels -->
                    <div class="y-axis">
                        <div class="y-label">40°C</div>
                        <div class="y-label">30°C</div>
                        <div class="y-label">20°C</div>
                        <div class="y-label">10°C</div>
                        <div class="y-label">0°C</div>
                    </div>
                    
                    <!-- X Axis Labels -->
                    <div class="x-axis">
                        <div class="x-label">00:00</div>
                        <div class="x-label">04:00</div>
                        <div class="x-label">08:00</div>
                        <div class="x-label">12:00</div>
                        <div class="x-label">16:00</div>
                        <div class="x-label">20:00</div>
                    </div>
                    
                    <!-- Chart Line -->
                    <div class="chart-line">
                        <svg viewBox="0 0 800 250" preserveAspectRatio="none">
                            <!-- Temperature Line -->
                            <path class="line-path" d="M0,150 L80,120 L160,135 L240,90 L320,105 L400,120 L480,75 L560,60 L640,45 L720,30" stroke="#2196f3">
                                <animate attributeName="d" dur="2s" to="M0,150 L80,120 L160,135 L240,90 L320,105 L400,120 L480,75 L560,60 L640,45 L720,30" fill="freeze" />
                            </path>
                            
                            <!-- Humidity Line (Dashed) -->
                            <path class="line-path" d="M0,200 L80,170 L160,185 L240,140 L320,155 L400,170 L480,125 L560,110 L640,95 L720,80" stroke="#4caf50" stroke-dasharray="5,5" stroke-width="2">
                                <animate attributeName="d" dur="2s" to="M0,200 L80,170 L160,185 L240,140 L320,155 L400,170 L480,125 L560,110 L640,95 L720,80" fill="freeze" />
                            </path>
                        </svg>
                    </div>
                </div>
            </div>
            
            <!-- Data Table -->
            <div class="data-table-container">
                <div class="table-header">
                    <h2><i class="fas fa-table"></i> Data Historis Sensor</h2>
                    <div class="last-update">
                        Terakhir diperbarui: <strong id="table-update">08:00:54</strong>
                    </div>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Suhu</th>
                            <th>Kelembaban</th>
                            <th>Kualitas Udara</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody id="sensor-history">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="dashboard-footer">
            <p>Sistem Monitoring Lingkungan IoT © 2023 | Data Sensor Real-time | Update Interval: 30 Detik</p>
        </div>
    </div>

    <script>
        // Inisialisasi data
        let sensorData = {
            temperature: 26.5,
            humidity: 68,
            airQuality: 88,
            power: 245
        };
        
        // Time selector functionality
        const timeBtns = document.querySelectorAll('.time-btn');
        timeBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                // Remove active class from all buttons
                timeBtns.forEach(b => b.classList.remove('active'));
                
                // Add active class to clicked button
                this.classList.add('active');
            });
        });
        
        // Update last update time
        function updateLastUpdateTime() {
            const now = new Date();
            const timeString = now.toTimeString().substring(0, 8);
            document.getElementById('last-update').textContent = timeString;
            document.getElementById('table-update').textContent = timeString;
        }
        
        // Simulate real-time sensor updates
        function updateSensorValues() {
            // Generate random changes
            const tempChange = (Math.random() - 0.5) * 0.8;
            const humidityChange = Math.floor(Math.random() * 3) - 1;
            const airChange = Math.floor(Math.random() * 5) - 2;
            const powerChange = Math.floor(Math.random() * 10) - 5;
            
            // Update sensor values with boundaries
            sensorData.temperature = Math.max(24, Math.min(30, sensorData.temperature + tempChange));
            sensorData.humidity = Math.max(60, Math.min(75, sensorData.humidity + humidityChange));
            sensorData.airQuality = Math.max(70, Math.min(95, sensorData.airQuality + airChange));
            sensorData.power = Math.max(200, Math.min(280, sensorData.power + powerChange));
            
            // Update display values
            document.getElementById('temperature-value').textContent = sensorData.temperature.toFixed(1) + '°C';
            document.getElementById('humidity-value').textContent = Math.round(sensorData.humidity) + '%';
            document.getElementById('air-value').textContent = Math.round(sensorData.airQuality) + ' AQI';
            document.getElementById('power-value').textContent = Math.round(sensorData.power) + 'W';
            
            // Update header stats
            document.getElementById('avg-temperature').textContent = sensorData.temperature.toFixed(1) + '°C';
            document.getElementById('avg-humidity').textContent = Math.round(sensorData.humidity) + '%';
            document.getElementById('avg-air').textContent = Math.round(sensorData.airQuality) + ' AQI';
            document.getElementById('avg-power').textContent = Math.round(sensorData.power) + 'W';
            
            // Update progress bars
            const tempPercent = ((sensorData.temperature - 24) / 6) * 100;
            const humidityPercent = ((sensorData.humidity - 40) / 40) * 100;
            const airPercent = ((150 - sensorData.airQuality) / 100) * 100;
            const powerPercent = ((sensorData.power - 200) / 80) * 100;
            
            document.getElementById('temp-bar').style.width = tempPercent + '%';
            document.getElementById('humidity-bar').style.width = humidityPercent + '%';
            document.getElementById('air-bar').style.width = airPercent + '%';
            document.getElementById('power-bar').style.width = powerPercent + '%';
            
            document.getElementById('temp-percent').textContent = Math.round(tempPercent) + '%';
            document.getElementById('humidity-percent').textContent = Math.round(humidityPercent) + '%';
            document.getElementById('air-percent').textContent = Math.round(airPercent) + '%';
            document.getElementById('power-percent').textContent = Math.round(powerPercent) + '%';
            
            // Update status indicators
            updateTemperatureStatus(sensorData.temperature);
            updateHumidityStatus(sensorData.humidity);
            updateAirStatus(sensorData.airQuality);
            updatePowerStatus(sensorData.power);
            
            // Update history table
            updateHistoryTable();
            
            // Update last update time
            updateLastUpdateTime();
        }
        
        function updateTemperatureStatus(temp) {
            const statusElement = document.getElementById('temp-status');
            let statusText = '';
            
            if (temp < 25) {
                statusText = 'DINGIN';
            } else if (temp < 27) {
                statusText = 'NORMAL';
            } else if (temp < 29) {
                statusText = 'HANGAT';
            } else {
                statusText = 'PANAS';
            }
            
            statusElement.textContent = statusText;
        }
        
        function updateHumidityStatus(humidity) {
            const statusElement = document.getElementById('humidity-status');
            let statusText = '';
            
            if (humidity < 50) {
                statusText = 'RENDAH';
            } else if (humidity < 70) {
                statusText = 'IDEAL';
            } else {
                statusText = 'TINGGI';
            }
            
            statusElement.textContent = statusText;
        }
        
        function updateAirStatus(air) {
            const statusElement = document.getElementById('air-status');
            let statusText = '';
            
            if (air < 50) {
                statusText = 'SANGAT BAIK';
            } else if (air < 100) {
                statusText = 'BAIK';
            } else if (air < 150) {
                statusText = 'SEDANG';
            } else {
                statusText = 'BURUK';
            }
            
            statusElement.textContent = statusText;
        }
        
        function updatePowerStatus(power) {
            const statusElement = document.getElementById('power-status');
            let statusText = '';
            
            if (power < 220) {
                statusText = 'EFISIEN';
            } else if (power < 260) {
                statusText = 'NORMAL';
            } else {
                statusText = 'TINGGI';
            }
            
            statusElement.textContent = statusText;
        }
        
        // History data for table
        let historyData = [];
        
        function updateHistoryTable() {
            const now = new Date();
            const timeString = now.toTimeString().substring(0, 5);
            
            // Add new data point
            historyData.unshift({
                time: timeString,
                temperature: sensorData.temperature.toFixed(1),
                humidity: Math.round(sensorData.humidity),
                airQuality: Math.round(sensorData.airQuality),
                power: Math.round(sensorData.power)
            });
            
            // Keep only last 5 entries
            if (historyData.length > 5) {
                historyData.pop();
            }
            
            // Update table
            const tableBody = document.getElementById('sensor-history');
            tableBody.innerHTML = '';
            
            historyData.forEach((data, index) => {
                const row = document.createElement('tr');
                
                // Determine trend
                const tempTrend = index < historyData.length - 1 ? 
                    (data.temperature > historyData[index + 1].temperature ? 'trend-up' : 
                     data.temperature < historyData[index + 1].temperature ? 'trend-down' : 'trend-stable') : 'trend-stable';
                
                const humidityTrend = index < historyData.length - 1 ? 
                    (data.humidity > historyData[index + 1].humidity ? 'trend-up' : 
                     data.humidity < historyData[index + 1].humidity ? 'trend-down' : 'trend-stable') : 'trend-stable';
                
                const airTrend = index < historyData.length - 1 ? 
                    (data.airQuality > historyData[index + 1].airQuality ? 'trend-up' : 
                     data.airQuality < historyData[index + 1].airQuality ? 'trend-down' : 'trend-stable') : 'trend-stable';
                
                row.innerHTML = `
                    <td>${data.time}</td>
                    <td><span class="${tempTrend}">${data.temperature}°C</span></td>
                    <td><span class="${humidityTrend}">${data.humidity}%</span></td>
                    <td><span class="${airTrend}">${data.airQuality} AQI</span></td>
                    <td><span class="trend-stable">AKTIF</span></td>
                `;
                
                tableBody.appendChild(row);
            });
        }
        
        // Initialize
        updateTemperatureStatus(sensorData.temperature);
        updateHumidityStatus(sensorData.humidity);
        updateAirStatus(sensorData.airQuality);
        updatePowerStatus(sensorData.power);
        updateHistoryTable();
        updateLastUpdateTime();
        
        // Update sensor values every 5 seconds
        setInterval(updateSensorValues, 5000);
        
        // Initial update
        updateSensorValues();
    </script>
</body>
</html>