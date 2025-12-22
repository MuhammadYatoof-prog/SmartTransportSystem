<?php

namespace App\Libraries;

use Dompdf\Dompdf;
use Dompdf\Options;

class PdfGenerator
{
    protected $dompdf;
    protected $options;

    public function __construct()
    {
        $this->options = new Options();
        $this->options->set('isHtml5ParserEnabled', true);
        $this->options->set('isRemoteEnabled', true);
        $this->options->set('defaultFont', 'Arial');
        
        $this->dompdf = new Dompdf($this->options);
    }

    /**
     * Generate Route PDF Report with stations and km calculations
     */
    public function generateRoutePDF($routeData, $stationsData, $vehicleData = null, $driverData = null)
    {
        $html = $this->buildRouteHTML($routeData, $stationsData, $vehicleData, $driverData);
        
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();
        
        return $this->dompdf;
    }

    /**
     * Generate Monthly Fuel Consumption Report
     */
    public function generateMonthlyFuelPDF($vehicleData, $fuelData, $month, $year)
    {
        $html = $this->buildMonthlyFuelHTML($vehicleData, $fuelData, $month, $year);
        
        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();
        
        return $this->dompdf;
    }

    /**
     * Build HTML for Route Report
     */
    private function buildRouteHTML($route, $stations, $vehicle, $driver)
    {
        // Calculate total distance
        $totalDistance = $this->calculateTotalDistance($stations);
        
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .letterhead {
            text-align: center;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .letterhead h1 {
            margin: 0;
            color: #2c3e50;
            font-size: 24px;
        }
        .letterhead p {
            margin: 5px 0;
            color: #7f8c8d;
        }
        .route-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .route-info h2 {
            margin-top: 0;
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
        }
        .info-row {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }
        .info-label {
            display: table-cell;
            width: 30%;
            font-weight: bold;
            color: #34495e;
        }
        .info-value {
            display: table-cell;
            width: 70%;
            color: #2c3e50;
        }
        .total-distance {
            background: #3498db;
            color: white;
            padding: 10px;
            text-align: center;
            border-radius: 5px;
            margin: 20px 0;
            font-size: 18px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background: #34495e;
            color: white;
            padding: 12px;
            text-align: left;
            font-weight: bold;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        .signatures {
            margin-top: 50px;
            display: table;
            width: 100%;
        }
        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 20px;
        }
        .signature-line {
            border-top: 2px solid #333;
            margin-top: 60px;
            padding-top: 10px;
            font-weight: bold;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #7f8c8d;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <!-- Letterhead -->
    <div class="letterhead">
        <h1>University of Gujrat</h1>
        <p>Transport Management System</p>
        <p>Route Report</p>
    </div>

    <!-- Route Information -->
    <div class="route-info">
        <h2>Route Details</h2>
        <div class="info-row">
            <div class="info-label">Route Code:</div>
            <div class="info-value">' . ($route['code'] ?? 'N/A') . '</div>
        </div>
        <div class="info-row">
            <div class="info-label">Route Name:</div>
            <div class="info-value">' . ($route['name'] ?? 'N/A') . '</div>
        </div>
        <div class="info-row">
            <div class="info-label">Description:</div>
            <div class="info-value">' . ($route['description'] ?? 'N/A') . '</div>
        </div>
    </div>';

        // Vehicle Information
        if ($vehicle) {
            $html .= '
    <div class="route-info">
        <h2>Vehicle Details</h2>
        <div class="info-row">
            <div class="info-label">Vehicle Number:</div>
            <div class="info-value">' . ($vehicle['VehicleNo'] ?? 'N/A') . '</div>
        </div>
        <div class="info-row">
            <div class="info-label">Model:</div>
            <div class="info-value">' . ($vehicle['VehicleName'] ?? 'N/A') . '</div>
        </div>
        <div class="info-row">
            <div class="info-label">Capacity:</div>
            <div class="info-value">' . ($vehicle['Capacity'] ?? 'N/A') . ' passengers</div>
        </div>
        <div class="info-row">
            <div class="info-label">Driver:</div>
            <div class="info-value">' . ($vehicle['DriverCode'] ?? 'N/A') . '</div>
        </div>
    </div>';
        }

        // Total Distance
        $html .= '
    <div class="total-distance">
        Total Route Distance: ' . number_format($totalDistance, 2) . ' KM
    </div>

    <!-- Stations Table -->
    <h2 style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;">Route Stations</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Station Name</th>
                <th>Coordinates</th>
                <th>Distance from Previous (KM)</th>
            </tr>
        </thead>
        <tbody>';

        $previousCoords = null;
        $cumulativeDistance = 0;
        
        foreach ($stations as $index => $station) {
            $coords = $this->parseCoordinates($station['LangLate'] ?? '');
            $distance = 0;
            
            if ($previousCoords && $coords) {
                $distance = $this->haversineDistance(
                    $previousCoords['lat'], $previousCoords['lng'],
                    $coords['lat'], $coords['lng']
                );
                $cumulativeDistance += $distance;
            }
            
            $html .= '
            <tr>
                <td>' . ($index + 1) . '</td>
                <td>' . ($station['StationName'] ?? 'N/A') . '</td>
                <td>' . ($station['LangLate'] ?? 'N/A') . '</td>
                <td>' . ($index > 0 ? number_format($distance, 2) : '0.00') . '</td>
            </tr>';
            
            $previousCoords = $coords;
        }

        $html .= '
        </tbody>
    </table>

    <!-- Signatures -->
    <div class="signatures">
        <div class="signature-box">
            <div class="signature-line">Transport Officer</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">Administrator</div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Generated on: ' . date('d-m-Y H:i:s') . '</p>
        <p>University of Gujrat - Transport Management System</p>
    </div>
</body>
</html>';

        return $html;
    }

    /**
     * Build HTML for Monthly Fuel Report
     */
    private function buildMonthlyFuelHTML($vehicle, $fuelData, $month, $year)
    {
        $monthName = date('F', mktime(0, 0, 0, $month, 1));
        
        $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .letterhead {
            text-align: center;
            border-bottom: 3px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .letterhead h1 {
            margin: 0;
            color: #2c3e50;
            font-size: 24px;
        }
        .letterhead p {
            margin: 5px 0;
            color: #7f8c8d;
        }
        .summary-box {
            background: #3498db;
            color: white;
            padding: 20px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .summary-item {
            margin: 10px 0;
            font-size: 16px;
        }
        .summary-label {
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        th {
            background: #34495e;
            color: white;
            padding: 12px;
            text-align: left;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:nth-child(even) {
            background: #f8f9fa;
        }
        .signatures {
            margin-top: 50px;
            display: table;
            width: 100%;
        }
        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
            padding: 20px;
        }
        .signature-line {
            border-top: 2px solid #333;
            margin-top: 60px;
            padding-top: 10px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="letterhead">
        <h1>University of Gujrat</h1>
        <p>Transport Management System</p>
        <p>Monthly Fuel Consumption Report</p>
        <p>' . $monthName . ' ' . $year . '</p>
    </div>

    <h2>Vehicle: ' . ($vehicle['VehicleNo'] ?? 'N/A') . ' - ' . ($vehicle['VehicleName'] ?? 'N/A') . '</h2>

    <div class="summary-box">
        <div class="summary-item">
            <span class="summary-label">Total Fuel Consumed:</span> ' . number_format($fuelData['total_quantity'] ?? 0, 2) . ' Liters
        </div>
        <div class="summary-item">
            <span class="summary-label">Total Cost:</span> Rs. ' . number_format($fuelData['total_cost'] ?? 0, 2) . '
        </div>
        <div class="summary-item">
            <span class="summary-label">Average Efficiency:</span> ' . number_format($fuelData['avg_efficiency'] ?? 0, 2) . ' km/L
        </div>
        <div class="summary-item">
            <span class="summary-label">Total Entries:</span> ' . ($fuelData['total_entries'] ?? 0) . '
        </div>
    </div>

    <div class="signatures">
        <div class="signature-box">
            <div class="signature-line">Transport Officer</div>
        </div>
        <div class="signature-box">
            <div class="signature-line">Administrator</div>
        </div>
    </div>

    <div style="text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #ddd; color: #7f8c8d; font-size: 12px;">
        <p>Generated on: ' . date('d-m-Y H:i:s') . '</p>
    </div>
</body>
</html>';

        return $html;
    }

    /**
     * Calculate total distance from stations
     */
    private function calculateTotalDistance($stations)
    {
        if (count($stations) < 2) {
            return 0;
        }
        
        $totalDistance = 0;
        $previousCoords = null;
        
        foreach ($stations as $station) {
            $coords = $this->parseCoordinates($station['LangLate'] ?? '');
            
            if ($previousCoords && $coords) {
                $totalDistance += $this->haversineDistance(
                    $previousCoords['lat'], $previousCoords['lng'],
                    $coords['lat'], $coords['lng']
                );
            }
            
            $previousCoords = $coords;
        }
        
        return $totalDistance;
    }

    /**
     * Parse coordinates from string
     */
    private function parseCoordinates($coordString)
    {
        if (empty($coordString)) {
            return null;
        }
        
        $parts = explode(',', $coordString);
        if (count($parts) !== 2) {
            return null;
        }
        
        return [
            'lat' => floatval(trim($parts[0])),
            'lng' => floatval(trim($parts[1]))
        ];
    }

    /**
     * Calculate distance using Haversine formula
     */
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }

    /**
     * Output PDF to browser
     */
    public function stream($filename = 'document.pdf')
    {
        return $this->dompdf->stream($filename, ['Attachment' => false]);
    }

    /**
     * Download PDF
     */
    public function download($filename = 'document.pdf')
    {
        return $this->dompdf->stream($filename, ['Attachment' => true]);
    }
}
