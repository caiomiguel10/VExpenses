<?php

namespace App\Http\Controllers;

use App\Services\ScrapeService;
use Illuminate\Http\JsonResponse;

class ScrapeController extends Controller
{
    public function __construct(
        private readonly ScrapeService $service
    ) {}

    public function store(): JsonResponse
    {
         $execution = $this->service->start();

        if ($execution === null) {
            return response()->json([
                'message' => 'A scraping execution is already in progress',
            ], 409);
        }

        return response()->json([
            'message' => 'Scraping accepted successfully',
            'id' => $execution->id,
            'status' => $execution->status,
        ], 202);
    }

    public function show(int $id): JsonResponse
    {
        $execution = $this->service->findById($id);

        if (!$execution) {
            return response()->json([
                'message' => 'Scrape execution not found',
            ], 404);
        }

        return response()->json($execution, 200);
    }
}
