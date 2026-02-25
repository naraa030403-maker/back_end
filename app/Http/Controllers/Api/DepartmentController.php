<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\JsonResponse;

class DepartmentController extends Controller
{
    public function index(): JsonResponse
    {
        $departments = Department::query()
            ->with(['school', 'professions'])
            ->orderBy('DepartmentName')
            ->get();

        return response()->json($departments);
    }
}
