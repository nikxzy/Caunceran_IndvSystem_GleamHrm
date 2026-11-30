<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Employee; 
use Illuminate\Http\Request;

class EmployeeApiController extends Controller
{
    public function index()
    {
        try {
            $employees = Employee::where('status', 'active')->get();

            return response()->json([
                'status' => 'success',
                'count' => $employees->count(),
                'data' => $employees
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}