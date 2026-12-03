<?php

use Illuminate\Http\Request;
use App\Http\Controllers\Api\EmployeeApiController;
use App\Http\Controllers\Api\PosIntegrationController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::get('/employees', [EmployeeApiController::class, 'index']);

Route::get('/test-pos', function () {
    try {
        $baseUrl = env('LARACARTE_POS_URL');
        $token = env('LARACARTE_POS_TOKEN');

        $response = Illuminate\Support\Facades\Http::withToken($token)
            ->withHeaders([
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
            ->get($baseUrl . '/products');

        return response()->json([
            'status' => 'success',
            'message' => 'Successfully connected to Laracarte POS API via .env config!',
            'data' => $response->json()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Connection error: ' . $e->getMessage()
        ], 500);
    }
});
use Illuminate\Support\Facades\Http;

Route::get('/test-fetch-hr-employees', function () {
    // Tumawag sa central HR API ni Anika
    $response = Http::get('http://18.219.244.186/api/employees');

    if ($response->successful()) {
        $employees = $response->json();

        return response()->json([
            'status' => 'success',
            'message' => 'Successfully pulled employees from GleamHRM!',
            'employees_count' => count($employees['data'] ?? $employees),
            'data' => $employees
        ]);
    }

    return response()->json(['status' => 'failed to fetch HR data'], 400);
});