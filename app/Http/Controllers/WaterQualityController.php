<?php
// app/Http/Controllers/WaterQualityController.php

namespace App\Http\Controllers;

use App\Models\WaterQualityData;
use Illuminate\Http\Request;
use Carbon\Carbon;

class WaterQualityController extends Controller
{
    // Get latest sensor data
    public function getLatestData()
    {
        $latestData = WaterQualityData::latest()->first();
        
        if (!$latestData) {
            return response()->json([
                'success' => false,
                'message' => 'No data available',
                'data' => $this->getDummyData()
            ]);
        }
        
        return response()->json([
            'success' => true,
            'data' => $latestData,
            'timestamp' => now()->toISOString()
        ]);
    }
    
    // Get historical data for chart
    public function getHistoricalData(Request $request)
    {
        $timeRange = $request->input('range', '24h');
        
        // Untuk demo, return dummy data
        return response()->json([
            'success' => true,
            'data' => $this->generateDummyChartData($timeRange)
        ]);
    }
    
    // Get averages for header stats
    public function getAverages()
    {
        $latestData = WaterQualityData::latest()->first();
        
        if (!$latestData) {
            $latestData = (object) $this->getDummyData();
        }
        
        return response()->json([
            'success' => true,
            'averages' => [
                'ph' => round($latestData->ph, 1),
                'turbidity' => round($latestData->turbidity, 1),
                'temperature' => round($latestData->temperature, 1),
                'depth' => round($latestData->depth, 1)
            ],
            'current' => $latestData
        ]);
    }
    
    // Store new sensor data (from drone)
    public function storeSensorData(Request $request)
    {
        $validated = $request->validate([
            'ph' => 'required|numeric|between:0,14',
            'turbidity' => 'required|numeric|min:0',
            'temperature' => 'required|numeric|between:-10,50',
            'dissolved_oxygen' => 'required|numeric|min:0',
            'depth' => 'required|numeric|min:0',
            'conductivity' => 'nullable|numeric|min:0',
            'tds' => 'nullable|numeric|min:0',
            'salinity' => 'nullable|numeric|min:0',
            'battery_level' => 'required|numeric|between:0,100',
            'distance_from_base' => 'required|numeric|min:0',
            'water_pressure' => 'required|numeric|min:0',
            'drone_status' => 'required|string|in:active,warning,critical,offline',
            'gps_latitude' => 'nullable|numeric',
            'gps_longitude' => 'nullable|numeric'
        ]);
        
        $gpsCoordinates = null;
        if ($request->has('gps_latitude') && $request->has('gps_longitude')) {
            $gpsCoordinates = [
                'latitude' => $validated['gps_latitude'],
                'longitude' => $validated['gps_longitude']
            ];
        }
        
        $waterData = WaterQualityData::create([
            'ph' => $validated['ph'],
            'turbidity' => $validated['turbidity'],
            'temperature' => $validated['temperature'],
            'dissolved_oxygen' => $validated['dissolved_oxygen'],
            'depth' => $validated['depth'],
            'conductivity' => $validated['conductivity'] ?? null,
            'tds' => $validated['tds'] ?? null,
            'salinity' => $validated['salinity'] ?? null,
            'battery_level' => $validated['battery_level'],
            'distance_from_base' => $validated['distance_from_base'],
            'water_pressure' => $validated['water_pressure'],
            'drone_status' => $validated['drone_status'],
            'gps_coordinates' => $gpsCoordinates
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Data stored successfully',
            'data' => $waterData
        ]);
    }
    
    // Helper: Generate dummy data for demo
    private function getDummyData()
    {
        return [
            'ph' => 7.2,
            'turbidity' => 5.2,
            'temperature' => 24.5,
            'dissolved_oxygen' => 6.8,
            'depth' => 12.5,
            'battery_level' => 87,
            'distance_from_base' => 150,
            'water_pressure' => 1.25,
            'drone_status' => 'active'
        ];
    }
    
    // Helper: Generate dummy chart data
    private function generateDummyChartData($range)
    {
        $data = [];
        $hours = $range === '6h' ? 6 : ($range === '24h' ? 24 : 168);
        
        for ($i = 0; $i < 7; $i++) {
            $time = Carbon::now()->subHours($hours - ($i * ($hours / 6)));
            
            $data[] = [
                'time' => $time->format('H:i'),
                'ph' => 7.0 + (rand(-20, 20) / 100),
                'turbidity' => 5.0 + (rand(-10, 10) / 10),
                'temperature' => 24.0 + (rand(-10, 10) / 10),
                'oxygen' => 6.5 + (rand(-15, 15) / 10),
                'depth' => 12.0 + (rand(-10, 10) / 10)
            ];
        }
        
        return $data;
    }
}