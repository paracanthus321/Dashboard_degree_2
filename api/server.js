// api/server.js
const express = require('express');
const WebSocket = require('ws');
const cors = require('cors');
const app = express();
const PORT = 3000;

app.use(cors());
app.use(express.json());

// Simpan data sensor terakhir
let latestSensorData = {
    pH: 7.2,
    turbidity: 5.5,
    temperature: 24.8,
    dissolved_oxygen: 6.9,
    depth: 12.3,
    battery_level: 87,
    distance_from_base: 145,
    conductivity: 450,
    tds: 320,
    salinity: 0.8,
    orp: 210,
    timestamp: new Date().toISOString()
};

// Endpoint untuk dashboard HTTP polling
app.get('/api/sensor-data/latest', (req, res) => {
    res.json(latestSensorData);
});

// Endpoint untuk menerima data dari drone
app.post('/api/sensor-data', (req, res) => {
    const droneData = req.body;
    latestSensorData = {
        ...droneData,
        timestamp: new Date().toISOString()
    };
    
    // Broadcast ke semua connected WebSocket clients
    broadcastToWebSockets(latestSensorData);
    
    res.json({ success: true, message: 'Data received' });
});

// WebSocket Server
const wss = new WebSocket.Server({ port: 8080 });
const connectedClients = new Set();

wss.on('connection', (ws) => {
    console.log('New WebSocket connection');
    connectedClients.add(ws);
    
    // Send latest data immediately
    ws.send(JSON.stringify(latestSensorData));
    
    ws.on('message', (message) => {
        try {
            const data = JSON.parse(message);
            console.log('Received from client:', data);
            
            // Handle subscriptions/commands
            if (data.type === 'subscribe') {
                console.log(`Client subscribed to drone: ${data.droneId}`);
            }
        } catch (error) {
            console.error('Error parsing message:', error);
        }
    });
    
    ws.on('close', () => {
        console.log('WebSocket disconnected');
        connectedClients.delete(ws);
    });
});

function broadcastToWebSockets(data) {
    const message = JSON.stringify(data);
    connectedClients.forEach(client => {
        if (client.readyState === WebSocket.OPEN) {
            client.send(message);
        }
    });
}

app.listen(PORT, () => {
    console.log(`API Server running on http://localhost:${PORT}`);
    console.log(`WebSocket Server running on ws://localhost:8080`);
});