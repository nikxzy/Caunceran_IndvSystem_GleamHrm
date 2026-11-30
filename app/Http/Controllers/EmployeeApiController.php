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
            // Check if Employee model exists, otherwise pull basic list
            if (class_exists('App\Models\Employee')) {
                $employees = Employee::all();
            } else {
                $employees = [];
            }

            return response()->json([
                'status' => 'success',
                'count' => count($employees),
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