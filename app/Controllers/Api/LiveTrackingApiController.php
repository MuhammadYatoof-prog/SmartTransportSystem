<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;

class LiveTrackingApiController extends BaseController
{
    public function getBusLocations()
    {
        try {
            // AlphaTrack API URL
            $apiUrl = 'http://live.alphatrack.pk/api/api.php?api=user&ver=1.0&key=30C9CD37CA76C269FACAB874908D1FB7&cmd=OBJECT_GET_LOCATIONS,*';
            
            // Initialize cURL
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $apiUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_HEADER, false);
            
            // Set headers to match browser request exactly
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/avif,image/webp,image/apng,*/*;q=0.8,application/signed-exchange;v=b3;q=0.7',
                'Accept-Encoding: gzip, deflate, br',
                'Accept-Language: en-US,en;q=0.9',
                'Connection: keep-alive',
                'Upgrade-Insecure-Requests: 1',
                'User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/145.0.0.0 Safari/537.36'
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            // Debug: Log to file for troubleshooting
            $logData = [
                'timestamp' => date('Y-m-d H:i:s'),
                'api_url' => $apiUrl,
                'http_code' => $httpCode,
                'curl_error' => $error,
                'response_length' => strlen($response),
                'response_preview' => substr($response, 0, 200)
            ];
            file_put_contents(WRITEPATH . 'logs/live_tracking_debug.log', json_encode($logData) . "\n", FILE_APPEND);
            
            if ($error) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'API request failed: ' . $error
                ]);
            }
            
            // Even if we get 500, if we have JSON data, return it
            if ($httpCode === 200 || $httpCode === 500) {
                $data = json_decode($response, true);
                
                if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
                    // Always return 200 OK to browser, even if AlphaTrack returned 500
                    return $this->response->setStatusCode(200)->setJSON([
                        'status' => 'success',
                        'data' => $data,
                        'http_code' => $httpCode,
                        'timestamp' => date('Y-m-d H:i:s')
                    ]);
                } else {
                    // Log JSON parse error
                    $logData = [
                        'timestamp' => date('Y-m-d H:i:s'),
                        'json_error' => json_last_error_msg(),
                        'response' => $response
                    ];
                    file_put_contents(WRITEPATH . 'logs/live_tracking_debug.log', json_encode($logData) . "\n", FILE_APPEND);
                }
            }
            
            // If we get here, there was an issue
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'API returned HTTP code: ' . $httpCode . ' and could not parse JSON',
                'http_code' => $httpCode,
                'response_preview' => substr($response, 0, 500)
            ]);
            
        } catch (\Exception $e) {
            // Log exception
            $logData = [
                'timestamp' => date('Y-m-d H:i:s'),
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ];
            file_put_contents(WRITEPATH . 'logs/live_tracking_debug.log', json_encode($logData) . "\n", FILE_APPEND);
            
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }
}
