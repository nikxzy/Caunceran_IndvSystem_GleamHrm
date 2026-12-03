<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PosIntegrationController extends Controller
{
    private $posBaseUrl = 'http://18.219.244.186:8080/api/v1';
    private $posToken = '2|8vQAR6CgdDBV6RJtqbHsP6c2vDAMr480fZxC7mFd06af9ccf';

    /**
     * Subukan ang koneksyon mula sa GleamHRM papunta sa Laracarte POS
     */
    public function testPosConnection()
    {
        try {
            // Kukunin ang listahan ng products o sales mula sa POS ni Angel gamit ang Sanctum Token niya
            $response = Http::withToken($this->posToken)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                ])
                ->get($this->posBaseUrl . '/products');

            if ($response->successful()) {
                return response()->json([
                    'status' => 'success',
                    'message' => 'Successfully connected to Laracarte POS API!',
                    'data' => $response->json()
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'POS returned error: ' . $response->status(),
                'details' => $response->json()
            ], $response->status());

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Connection failed: ' . $e->getMessage()
            ], 500);
        }
    }
}