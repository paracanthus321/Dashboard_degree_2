<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Monitoring Kualitas Air - Underwater Drone</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #0a192f 0%, #112240 100%);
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
        
        /* Header Styles */
        .dashboard-header {
            background: linear-gradient(to right, #112240, #0a192f);
            color: white;
            padding: 25px 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
            display: flex;
            flex-direction: column;
            gap: 20px;
            border-left: 8px solid #64ffda;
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
            background: linear-gradient(to right, #64ffda, #a8b2d1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            line-height: 1.1;
        }
        
        .header-title h2 {
            font-size: 1.3rem;
            font-weight: 400;
            color: #64ffda;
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
            background-color: #64ffda;
            border-radius: 50%;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { opacity: 1; }
            50% { opacity: 0.5; }
            100% { opacity: 1; }
        }
        
        .last-update {
            color: #a8b2d1;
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
        
        .stat-icon.ph {
            background: rgba(33, 150, 243, 0.15);
            color: #2196f3;
        }
        
        .stat-icon.turbidity {
            background: rgba(76, 175, 80, 0.15);
            color: #4caf50;
        }
        
        .stat-icon.temperature {
            background: rgba(255, 152, 0, 0.15);
            color: #ff9800;
        }
        
        .stat-icon.depth {
            background: rgba(156, 39, 176, 0.15);
            color: #9c27b0;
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
            color: #a8b2d1;
            margin-top: 3px;
        }
        
        /* Main Content Layout */
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-template-rows: auto auto;
            gap: 25px;
        }
        
        /* Sensor Cards */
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
        
        .card-ph::before {
            background: linear-gradient(to right, #2196f3, #21cbf3);
        }
        
        .card-turbidity::before {
            background: linear-gradient(to right, #4caf50, #8bc34a);
        }
        
        .card-temperature::before {
            background: linear-gradient(to right, #ff9800, #ffb74d);
        }
        
        .card-oxygen::before {
            background: linear-gradient(to right, #f44336, #ef5350);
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
        
        .card-ph .sensor-icon {
            color: #2196f3;
        }
        
        .card-turbidity .sensor-icon {
            color: #4caf50;
        }
        
        .card-temperature .sensor-icon {
            color: #ff9800;
        }
        
        .card-oxygen .sensor-icon {
            color: #f44336;
        }
        
        .sensor-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        
        .card-ph .sensor-status {
            background: rgba(33, 150, 243, 0.15);
            color: #2196f3;
        }
        
        .card-turbidity .sensor-status {
            background: rgba(76, 175, 80, 0.15);
            color: #4caf50;
        }
        
        .card-temperature .sensor-status {
            background: rgba(255, 152, 0, 0.15);
            color: #ff9800;
        }
        
        .card-oxygen .sensor-status {
            background: rgba(244, 67, 54, 0.15);
            color: #f44336;
        }
        
        .sensor-value {
            font-size: 2.8rem;
            font-weight: 800;
            margin: 10px 0;
        }
        
        .card-ph .sensor-value {
            color: #2196f3;
        }
        
        .card-turbidity .sensor-value {
            color: #4caf50;
        }
        
        .card-temperature .sensor-value {
            color: #ff9800;
        }
        
        .card-oxygen .sensor-value {
            color: #f44336;
        }
        
        .sensor-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .sensor-subtitle {
            font-size: 0.9rem;
            color: #a8b2d1;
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
        
        .card-ph .quality-bar {
            background: linear-gradient(to right, #2196f3, #21cbf3);
        }
        
        .card-turbidity .quality-bar {
            background: linear-gradient(to right, #4caf50, #8bc34a);
        }
        
        .card-temperature .quality-bar {
            background: linear-gradient(to right, #ff9800, #ffb74d);
        }
        
        .card-oxygen .quality-bar {
            background: linear-gradient(to right, #f44336, #ef5350);
        }
        
        .quality-info {
            display: flex;
            justify-content: space-between;
            font-size: 0.85rem;
            color: #a8b2d1;
        }
        
        /* Chart Container */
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
            color: #64ffda;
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
            color: #a8b2d1;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .time-btn:hover {
            color: #ffffff;
        }
        
        .time-btn.active {
            background: rgba(100, 255, 218, 0.2);
            color: #64ffda;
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
            color: #64ffda;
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
            color: #a8b2d1;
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
            color: #f44336;
        }
        
        .trend-stable {
            color: #a8b2d1;
        }
        
        /* Drone Info Card */
        .drone-info {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.1);
            grid-column: span 2;
        }
        
        .drone-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .drone-header h2 {
            font-size: 1.6rem;
            color: #64ffda;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .drone-status {
            padding: 8px 16px;
            background: rgba(100, 255, 218, 0.15);
            color: #64ffda;
            border-radius: 20px;
            font-weight: 600;
        }
        
        .drone-metrics {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        
        .metric-item {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 12px;
            padding: 15px;
        }
        
        .metric-label {
            color: #a8b2d1;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }
        
        .metric-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: #64ffda;
        }
        
        /* Footer */
        .dashboard-footer {
            text-align: center;
            color: #a8b2d1;
            font-size: 0.9rem;
            padding: 20px;
            margin-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        /* Alert Styles */
        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin: 10px 0;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideIn 0.5s ease;
        }
        
        .alert-warning {
            background: rgba(255, 152, 0, 0.15);
            color: #ff9800;
            border-left: 4px solid #ff9800;
        }
        
        .alert-danger {
            background: rgba(244, 67, 54, 0.15);
            color: #f44336;
            border-left: 4px solid #f44336;
        }
        
        .alert-success {
            background: rgba(76, 175, 80, 0.15);
            color: #4caf50;
            border-left: 4px solid #4caf50;
        }
        
        @keyframes slideIn {
            from { transform: translateX(-100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        /* Responsive Design */
        @media (max-width: 1200px) {
            .dashboard-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .chart-container, .data-table-container, .drone-info {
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
            
            .chart-header, .table-header, .drone-header {
                flex-direction: column;
                gap: 20px;
                align-items: flex-start;
            }
            
            .time-selector {
                width: 100%;
                justify-content: space-between;
            }
            
            .drone-metrics {
                grid-template-columns: 1fr;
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
                    <h1>Dashboard Monitoring Kualitas Air</h1>
                    <h2>Underwater Drone - Real-time Water Quality Monitoring</h2>
                </div>
                
                <div class="header-controls">
                    <div class="connection-status">
                        <div class="status-indicator" id="connection-status"></div>
                        <span id="connection-text">Koneksi Drone: Stabil</span>
                    </div>
                    <div class="last-update">
                        Update: <strong id="last-update">--:--:--</strong>
                    </div>
                </div>
            </div>
            
            <div id="alerts-container">
                <!-- Alerts will be inserted here -->
            </div>
            
            <div class="header-stats">
                <div class="stat-card">
                    <div class="stat-icon ph">
                        <i class="fas fa-vial"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value" id="avg-ph">7.2</div>
                        <div class="stat-label">pH Rata-rata</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon turbidity">
                        <i class="fas fa-water"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value" id="avg-turbidity">5.2 NTU</div>
                        <div class="stat-label">Kekeruhan Air</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon temperature">
                        <i class="fas fa-thermometer-half"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value" id="avg-temperature">24.5°C</div>
                        <div class="stat-label">Suhu Air</div>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon depth">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <div class="stat-info">
                        <div class="stat-value" id="avg-depth">12.5 m</div>
                        <div class="stat-label">Kedalaman</div>
                    </div>
                </div>
            </div>
        </header>
        
        <!-- Main Content Grid -->
        <div class="dashboard-grid">
            <!-- Sensor Cards -->
            <div class="sensor-card card-ph">
                <div class="sensor-header">
                    <div class="sensor-icon">
                        <i class="fas fa-vial"></i>
                    </div>
                    <div class="sensor-status" id="ph-status">NORMAL</div>
                </div>
                <div class="sensor-value" id="ph-value">7.2</div>
                <div class="sensor-title">pH Air</div>
                <div class="sensor-subtitle">Skala 0-14</div>
                
                <div class="quality-indicator">
                    <div class="quality-bar" id="ph-bar" style="width: 65%;"></div>
                </div>
                
                <div class="quality-info">
                    <span>Asam: 0</span>
                    <span id="ph-percent">65%</span>
                    <span>Basa: 14</span>
                </div>
            </div>
            
            <div class="sensor-card card-turbidity">
                <div class="sensor-header">
                    <div class="sensor-icon">
                        <i class="fas fa-water"></i>
                    </div>
                    <div class="sensor-status" id="turbidity-status">JERNIH</div>
                </div>
                <div class="sensor-value" id="turbidity-value">5.2 NTU</div>
                <div class="sensor-title">Kekeruhan</div>
                <div class="sensor-subtitle">Nephelometric Units</div>
                
                <div class="quality-indicator">
                    <div class="quality-bar" id="turbidity-bar" style="width: 15%;"></div>
                </div>
                
                <div class="quality-info">
                    <span>Jernih: 0</span>
                    <span id="turbidity-percent">15%</span>
                    <span>Keruh: 100</span>
                </div>
            </div>
            
            <div class="sensor-card card-temperature">
                <div class="sensor-header">
                    <div class="sensor-icon">
                        <i class="fas fa-thermometer-half"></i>
                    </div>
                    <div class="sensor-status" id="temperature-status">IDEAL</div>
                </div>
                <div class="sensor-value" id="temperature-value">24.5°C</div>
                <div class="sensor-title">Suhu Air</div>
                <div class="sensor-subtitle">Celcius</div>
                
                <div class="quality-indicator">
                    <div class="quality-bar" id="temperature-bar" style="width: 45%;"></div>
                </div>
                
                <div class="quality-info">
                    <span>Min: 15°C</span>
                    <span id="temperature-percent">45%</span>
                    <span>Max: 35°C</span>
                </div>
            </div>
            
            <div class="sensor-card card-oxygen">
                <div class="sensor-header">
                    <div class="sensor-icon">
                        <i class="fas fa-lungs"></i>
                    </div>
                    <div class="sensor-status" id="oxygen-status">BAIK</div>
                </div>
                <div class="sensor-value" id="oxygen-value">6.8 mg/L</div>
                <div class="sensor-title">Oksigen Terlarut</div>
                <div class="sensor-subtitle">Dissolved Oxygen</div>
                
                <div class="quality-indicator">
                    <div class="quality-bar" id="oxygen-bar" style="width: 68%;"></div>
                </div>
                
                <div class="quality-info">
                    <span>Rendah: 0</span>
                    <span id="oxygen-percent">68%</span>
                    <span>Tinggi: 14</span>
                </div>
            </div>
            
            <!-- Chart Area -->
            <div class="chart-container">
                <div class="chart-header">
                    <h2><i class="fas fa-chart-line"></i> Parameter Kualitas Air 24 Jam</h2>
                    <div class="time-selector">
                        <button class="time-btn active" onclick="changeTimeRange('6h')">6 Jam</button>
                        <button class="time-btn" onclick="changeTimeRange('24h')">24 Jam</button>
                        <button class="time-btn" onclick="changeTimeRange('7d')">7 Hari</button>
                    </div>
                </div>
                
                <div class="chart-wrapper">
                    <canvas id="waterQualityChart"></canvas>
                </div>
            </div>
            
            <!-- Drone Info Card -->
            <div class="drone-info">
                <div class="drone-header">
                    <h2><i class="fas fa-robot"></i> Status Underwater Drone</h2>
                    <div class="drone-status" id="drone-active-status">AKTIF</div>
                </div>
                
                <div class="drone-metrics">
                    <div class="metric-item">
                        <div class="metric-label">Kedalaman Saat Ini</div>
                        <div class="metric-value" id="current-depth">12.5 m</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-label">Tekanan Air</div>
                        <div class="metric-value" id="water-pressure">1.25 atm</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-label">Baterai</div>
                        <div class="metric-value" id="battery-level">87%</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-label">Jarak dari Base</div>
                        <div class="metric-value" id="distance-from-base">150 m</div>
                    </div>
                </div>
            </div>
            
            <!-- Data Table -->
            <div class="data-table-container">
                <div class="table-header">
                    <h2><i class="fas fa-table"></i> Data Historis Monitoring</h2>
                    <div class="last-update">
                        Terakhir diperbarui: <strong id="table-update">--:--:--</strong>
                    </div>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>pH</th>
                            <th>Kekeruhan</th>
                            <th>Suhu</th>
                            <th>Oksigen</th>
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
            <p>Sistem Monitoring Kualitas Air - Underwater Drone © 2024 | Update Interval: 10 Detik</p>
        </div>
    </div>

    <script>
        // Konfigurasi Chart
        let waterQualityChart;
        
        // Inisialisasi data awal
        let sensorData = {
            ph: 7.2,
            turbidity: 5.2,
            temperature: 24.5,
            oxygen: 6.8,
            depth: 12.5,
            battery: 87,
            distance: 150
        };
        
        // History data for table
        let historyData = [];
        
        // Initialize Chart
        function initChart() {
            const ctx = document.getElementById('waterQualityChart').getContext('2d');
            
            waterQualityChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00', '00:00'],
                    datasets: [
                        {
                            label: 'pH Level',
                            data: [7.0, 7.1, 7.3, 7.2, 7.1, 7.0, 7.2],
                            borderColor: '#2196f3',
                            backgroundColor: 'rgba(33, 150, 243, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Kekeruhan (NTU)',
                            data: [4.8, 5.0, 5.3, 5.5, 5.2, 5.0, 5.2],
                            borderColor: '#4caf50',
                            backgroundColor: 'rgba(76, 175, 80, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Oksigen (mg/L)',
                            data: [6.5, 6.6, 6.8, 7.0, 6.9, 6.8, 6.8],
                            borderColor: '#f44336',
                            backgroundColor: 'rgba(244, 67, 54, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            labels: {
                                color: '#a8b2d1',
                                font: {
                                    size: 12
                                }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(17, 34, 64, 0.9)',
                            titleColor: '#64ffda',
                            bodyColor: '#ffffff',
                            borderColor: '#64ffda',
                            borderWidth: 1
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(168, 178, 209, 0.1)'
                            },
                            ticks: {
                                color: '#a8b2d1'
                            }
                        },
                        y: {
                            grid: {
                                color: 'rgba(168, 178, 209, 0.1)'
                            },
                            ticks: {
                                color: '#a8b2d1'
                            },
                            beginAtZero: false
                        }
                    }
                }
            });
        }
        
        // Time selector functionality
        function changeTimeRange(range) {
            const timeBtns = document.querySelectorAll('.time-btn');
            timeBtns.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            // Update chart based on range (simulated)
            const newLabels = range === '6h' 
                ? ['00:00', '01:00', '02:00', '03:00', '04:00', '05:00', '06:00']
                : range === '24h'
                ? ['00:00', '04:00', '08:00', '12:00', '16:00', '20:00', '00:00']
                : ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            
            waterQualityChart.data.labels = newLabels;
            waterQualityChart.update();
        }
        
        // Update last update time
        function updateLastUpdateTime() {
            const now = new Date();
            const timeString = now.toTimeString().substring(0, 8);
            const dateString = now.toLocaleDateString('id-ID');
            document.getElementById('last-update').textContent = `${timeString} ${dateString}`;
            document.getElementById('table-update').textContent = timeString;
        }
        
        // Simulate real-time sensor updates (dummy untuk development)
        async function updateSensorValues() {
            try {
                // Untuk development, kita gunakan data dummy
                // Untuk produksi, ganti dengan fetch ke API Laravel
                const dummyResponse = {
                    success: true,
                    data: {
                        ph: Math.max(6.5, Math.min(7.8, sensorData.ph + (Math.random() - 0.5) * 0.1)),
                        turbidity: Math.max(3, Math.min(15, sensorData.turbidity + (Math.random() - 0.5) * 0.5)),
                        temperature: Math.max(22, Math.min(27, sensorData.temperature + (Math.random() - 0.5) * 0.3)),
                        oxygen: Math.max(5.5, Math.min(8.5, sensorData.oxygen + (Math.random() - 0.5) * 0.2)),
                        depth: Math.max(10, Math.min(15, sensorData.depth + (Math.random() - 0.5) * 0.3)),
                        battery: Math.max(80, Math.min(100, sensorData.battery - 0.1)),
                        distance: Math.max(140, Math.min(160, sensorData.distance + (Math.random() - 0.5) * 2))
                    },
                    timestamp: new Date().toISOString()
                };
                
                // Update sensor data
                sensorData = { ...sensorData, ...dummyResponse.data };
                
                // Update display values
                updateDisplayValues();
                
                // Check for alerts
                checkAlerts();
                
                // Update last update time
                updateLastUpdateTime();
                
            } catch (error) {
                console.error('Error updating sensor values:', error);
                document.getElementById('connection-text').textContent = 'Koneksi Drone: Gangguan';
                document.getElementById('connection-status').style.backgroundColor = '#f44336';
            }
        }
        
        // Update display values
        function updateDisplayValues() {
            // Sensor Cards
            document.getElementById('ph-value').textContent = sensorData.ph.toFixed(1);
            document.getElementById('turbidity-value').textContent = sensorData.turbidity.toFixed(1) + ' NTU';
            document.getElementById('temperature-value').textContent = sensorData.temperature.toFixed(1) + '°C';
            document.getElementById('oxygen-value').textContent = sensorData.oxygen.toFixed(1) + ' mg/L';
            
            // Header Stats
            document.getElementById('avg-ph').textContent = sensorData.ph.toFixed(1);
            document.getElementById('avg-turbidity').textContent = sensorData.turbidity.toFixed(1) + ' NTU';
            document.getElementById('avg-temperature').textContent = sensorData.temperature.toFixed(1) + '°C';
            document.getElementById('avg-depth').textContent = sensorData.depth.toFixed(1) + ' m';
            
            // Drone Status
            document.getElementById('current-depth').textContent = sensorData.depth.toFixed(1) + ' m';
            document.getElementById('water-pressure').textContent = (sensorData.depth / 10).toFixed(2) + ' atm';
            document.getElementById('battery-level').textContent = Math.round(sensorData.battery) + '%';
            document.getElementById('distance-from-base').textContent = Math.round(sensorData.distance) + ' m';
            
            // Progress Bars
            updateProgressBars();
            
            // Status Indicators
            updateStatusIndicators();
            
            // Update history table
            updateHistoryTable();
        }
        
        // Update progress bars
        function updateProgressBars() {
            // pH: 0-14 scale, ideal 6.5-8.5
            const phPercent = ((sensorData.ph - 4) / 6) * 100;
            document.getElementById('ph-bar').style.width = Math.min(100, Math.max(0, phPercent)) + '%';
            document.getElementById('ph-percent').textContent = Math.round(phPercent) + '%';
            
            // Turbidity: 0-100 NTU, lower is better
            const turbidityPercent = (sensorData.turbidity / 50) * 100;
            document.getElementById('turbidity-bar').style.width = Math.min(100, Math.max(0, turbidityPercent)) + '%';
            document.getElementById('turbidity-percent').textContent = Math.round(turbidityPercent) + '%';
            
            // Temperature: 15-35°C scale
            const tempPercent = ((sensorData.temperature - 15) / 20) * 100;
            document.getElementById('temperature-bar').style.width = Math.min(100, Math.max(0, tempPercent)) + '%';
            document.getElementById('temperature-percent').textContent = Math.round(tempPercent) + '%';
            
            // Oxygen: 0-14 mg/L scale
            const oxygenPercent = (sensorData.oxygen / 10) * 100;
            document.getElementById('oxygen-bar').style.width = Math.min(100, Math.max(0, oxygenPercent)) + '%';
            document.getElementById('oxygen-percent').textContent = Math.round(oxygenPercent) + '%';
        }
        
        // Update status indicators
        function updateStatusIndicators() {
            // pH Status
            let phStatus = '';
            if (sensorData.ph < 6.5) phStatus = 'ASAM';
            else if (sensorData.ph > 8.5) phStatus = 'BASA';
            else phStatus = 'NORMAL';
            document.getElementById('ph-status').textContent = phStatus;
            
            // Turbidity Status
            let turbidityStatus = '';
            if (sensorData.turbidity < 5) turbidityStatus = 'JERNIH';
            else if (sensorData.turbidity < 10) turbidityStatus = 'SEDANG';
            else turbidityStatus = 'KERUH';
            document.getElementById('turbidity-status').textContent = turbidityStatus;
            
            // Temperature Status
            let tempStatus = '';
            if (sensorData.temperature < 20) tempStatus = 'DINGIN';
            else if (sensorData.temperature > 26) tempStatus = 'HANGAT';
            else tempStatus = 'IDEAL';
            document.getElementById('temperature-status').textContent = tempStatus;
            
            // Oxygen Status
            let oxygenStatus = '';
            if (sensorData.oxygen < 5) oxygenStatus = 'RENDAH';
            else if (sensorData.oxygen < 6.5) oxygenStatus = 'CUKUP';
            else oxygenStatus = 'BAIK';
            document.getElementById('oxygen-status').textContent = oxygenStatus;
            
            // Drone Status
            document.getElementById('drone-active-status').textContent = 
                sensorData.battery > 20 ? 'AKTIF' : 'PERINGATAN';
        }
        
        // Check for alerts
        function checkAlerts() {
            const alertsContainer = document.getElementById('alerts-container');
            alertsContainer.innerHTML = '';
            
            // Check pH
            if (sensorData.ph < 6.0 || sensorData.ph > 9.0) {
                addAlert('pH air di luar batas normal!', 'danger');
            }
            
            // Check turbidity
            if (sensorData.turbidity > 20) {
                addAlert('Kekeruhan air sangat tinggi!', 'warning');
            }
            
            // Check oxygen
            if (sensorData.oxygen < 4) {
                addAlert('Kadar oksigen sangat rendah!', 'danger');
            }
            
            // Check battery
            if (sensorData.battery < 20) {
                addAlert('Baterai drone rendah!', 'warning');
            }
        }
        
        // Add alert
        function addAlert(message, type) {
            const alertsContainer = document.getElementById('alerts-container');
            const alertDiv = document.createElement('div');
            
            alertDiv.className = `alert alert-${type}`;
            alertDiv.innerHTML = `
                <i class="fas fa-exclamation-triangle"></i>
                ${message}
            `;
            
            alertsContainer.appendChild(alertDiv);
        }
        
        // Update history table
        function updateHistoryTable() {
            const now = new Date();
            const timeString = now.toTimeString().substring(0, 5);
            
            // Add new data point
            historyData.unshift({
                time: timeString,
                ph: sensorData.ph.toFixed(1),
                turbidity: sensorData.turbidity.toFixed(1),
                temperature: sensorData.temperature.toFixed(1),
                oxygen: sensorData.oxygen.toFixed(1),
                depth: sensorData.depth.toFixed(1)
            });
            
            // Keep only last 6 entries
            if (historyData.length > 6) {
                historyData.pop();
            }
            
            // Update table
            const tableBody = document.getElementById('sensor-history');
            tableBody.innerHTML = '';
            
            historyData.forEach((data, index) => {
                const row = document.createElement('tr');
                
                // Determine trends
                const phTrend = getTrend(index, 'ph');
                const turbidityTrend = getTrend(index, 'turbidity');
                const tempTrend = getTrend(index, 'temperature');
                const oxygenTrend = getTrend(index, 'oxygen');
                
                row.innerHTML = `
                    <td>${data.time}</td>
                    <td><span class="${phTrend}">${data.ph}</span></td>
                    <td><span class="${turbidityTrend}">${data.turbidity} NTU</span></td>
                    <td><span class="${tempTrend}">${data.temperature}°C</span></td>
                    <td><span class="${oxygenTrend}">${data.oxygen} mg/L</span></td>
                    <td><span class="trend-stable">AKTIF</span></td>
                `;
                
                tableBody.appendChild(row);
            });
        }
        
        // Helper function to determine trend
        function getTrend(currentIndex, parameter) {
            if (currentIndex >= historyData.length - 1) return 'trend-stable';
            
            const currentValue = parseFloat(historyData[currentIndex][parameter]);
            const prevValue = parseFloat(historyData[currentIndex + 1][parameter]);
            
            if (parameter === 'turbidity') {
                // For turbidity, lower is better
                return currentValue < prevValue ? 'trend-up' : 
                       currentValue > prevValue ? 'trend-down' : 'trend-stable';
            }
            
            // For other parameters, higher is better (within normal range)
            return currentValue > prevValue ? 'trend-up' : 
                   currentValue < prevValue ? 'trend-down' : 'trend-stable';
        }
        
        // Initialize everything
        document.addEventListener('DOMContentLoaded', function() {
            initChart();
            updateSensorValues();
            updateLastUpdateTime();
            
            // Update sensor values every 10 seconds
            setInterval(updateSensorValues, 10000);
            
            // Update time every second
            setInterval(updateLastUpdateTime, 1000);
        });
    </script>
</body>
</html>
