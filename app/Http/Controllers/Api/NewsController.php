<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNewsRequest;
use App\Models\News;
use Illuminate\Http\JsonResponse;

class NewsController extends Controller
{
    public function index(): JsonResponse
    {
        $news = News::query()
            ->with(['department', 'profession', 'type', 'creator'])
            ->where('Status', 1)
            ->orderByDesc('CreatedAt')
            ->get();

        return response()->json($news);
    }

    public function store(StoreNewsRequest $request): JsonResponse
    {
        $created = News::query()->create($request->validated());

        $created->load(['department', 'profession', 'type', 'creator']);

        return response()->json($created, 201);
    }
}
