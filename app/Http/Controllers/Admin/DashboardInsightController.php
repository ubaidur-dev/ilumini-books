<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AiInsightService;

class DashboardInsightController extends Controller
{
    public function __construct(private AiInsightService $ai) {}

    
    public function status()
    {
        $cached      = $this->ai->getCachedInsights();
        $generatedAt = $this->ai->getLastGeneratedAt();

        return response()->json([
            'has_cache'    => (bool) $cached,
            'generated_at' => $generatedAt,
            'data'         => $cached,
        ]);
    }

    
    public function generate()
    {
        $result = $this->ai->generate(force: false);

        return response()->json([
            'success'      => $result['success'] ?? false,
            'generated_at' => $this->ai->getLastGeneratedAt(),
            'data'         => $result,
            'error'        => $result['error'] ?? null,
        ]);
    }

    
    public function refresh()
    {
        $this->ai->clearCache();
        $result = $this->ai->generate(force: true);

        return response()->json([
            'success'      => $result['success'] ?? false,
            'generated_at' => $this->ai->getLastGeneratedAt(),
            'data'         => $result,
            'error'        => $result['error'] ?? null,
        ]);
    }
}
