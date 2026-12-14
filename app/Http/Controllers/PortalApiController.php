<?php

namespace App\Http\Controllers;

use App\Services\RenbangApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PortalApiController extends Controller
{
    public function __construct(private readonly RenbangApiService $renbang)
    {
    }

    public function summary(): JsonResponse
    {
        return response()->json($this->renbang->getSummary());
    }

    public function mapLocations(Request $request): JsonResponse
    {
        return response()->json($this->renbang->getMapLocations($request->only([
            'year',
            'bidang',
            'category',
            'status',
            'q',
        ])));
    }

    public function programs(Request $request): JsonResponse
    {
        return response()->json($this->renbang->getPrograms($request->only([
            'year',
            'bidang',
            'status',
            'q',
        ])));
    }

    public function agendas(Request $request): JsonResponse
    {
        return response()->json($this->renbang->getAgendas($request->only([
            'year',
            'status',
        ])));
    }

    public function articles(Request $request): JsonResponse
    {
        return response()->json($this->renbang->getArticles($request->only([
            'category',
            'q',
        ])));
    }

    public function article(string $slug): JsonResponse
    {
        $article = $this->renbang->getArticle($slug);
        if (! $article) {
            return response()->json(['message' => 'Artikel tidak ditemukan.'], 404);
        }

        return response()->json($article);
    }

    public function impacts(): JsonResponse
    {
        return response()->json($this->renbang->getImpacts());
    }

    public function gallery(Request $request): JsonResponse
    {
        return response()->json($this->renbang->getGallery($request->only(['bidang'])));
    }

    public function organization(): JsonResponse
    {
        return response()->json($this->renbang->getOrganization());
    }
}
