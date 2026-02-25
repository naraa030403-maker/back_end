<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profession;
use Illuminate\Http\JsonResponse;

class ProfessionController extends Controller
{
    public function index(): JsonResponse
    {
        $professions = Profession::query()
            ->with('department')
            ->orderBy('ProfessionName')
            ->get();

        return response()->json($professions);
    }
}
