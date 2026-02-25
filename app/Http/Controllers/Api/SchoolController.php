<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\JsonResponse;

class SchoolController extends Controller
{
    public function index(): JsonResponse
    {
        $schools = School::query()
            ->with('departments')
            ->orderBy('SchoolName')
            ->get();

        return response()->json($schools);
    }
}
