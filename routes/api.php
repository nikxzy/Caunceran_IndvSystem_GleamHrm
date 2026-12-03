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

Route::get('/test-pos', [PosIntegrationController::class, 'testPosConnection']);
