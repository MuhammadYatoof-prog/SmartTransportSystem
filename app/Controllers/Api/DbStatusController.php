<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;

class DbStatusController extends BaseController
{
    /**
     * Simple endpoint to verify database connectivity.
     */
    public function index()
    {
        try {
            $db = \Config\Database::connect();

            // Attempt a lightweight query. Works for SQL Server and MySQL.
            $testQuery = $db->query('SELECT 1 AS connection_test');
            $row = $testQuery->getRowArray();

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Database connection successful.',
                // Basic connection info (avoid exposing credentials)
                'driver' => $db->DBDriver ?? null,
                'host' => $db->hostname ?? null,
                'database' => $db->database ?? null,
                'result' => $row,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'DB Status check failed: ' . $e->getMessage());

            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Database connection failed.',
                'error' => [
                    'type' => get_class($e),
                    'code' => $e->getCode(),
                    'message' => $e->getMessage(),
                ],
            ]);
        }
    }
}




