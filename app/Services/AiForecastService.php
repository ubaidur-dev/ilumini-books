<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AiForecastService
{
    const CACHE_KEY = 'dashboard_ai_forecast';
    const CACHE_TTL = 21600; 

    public function __construct(private GroqClient $groq) {}

    public function getCached(): ?array
    {
        return Cache::get(self::CACHE_KEY);
    }

    public function generate(array $regressionFallback, bool $force = false): array
    {
        if (!$force && $cached = Cache::get(self::CACHE_KEY)) {
            return $cached;
        }

        $apiKey = config('services.groq.key');
        if (empty($apiKey)) {
            return $this->fallback($regressionFallback, 'GROQ_API_KEY not set');
        }

        $data   = $this->gatherData();
        $prompt = $this->buildPrompt($data);
        $result = $this->callGroq($prompt, $regressionFallback);

        if ($result['success']) {
            Cache::put(self::CACHE_KEY, $result, self::CACHE_TTL);
        }

        return $result;
    }

    public function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    

    private function gatherData(): array
    {
        $dailyRevMap = Order::where('status', 'paid')
            ->where('created_at', '>=', now()->subDays(89)->startOfDay())
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('SUM(total_amount) as revenue'))
            ->groupBy('day')
            ->pluck('revenue', 'day')
            ->toArray();

        $daily = [];
        for ($i = 89; $i >= 0; $i--) {
            $date         = now()->subDays($i)->toDateString();
            $daily[$date] = round((float) ($dailyRevMap[$date] ?? 0), 2);
        }

        
        $weeks = [];
        $chunk = array_chunk(array_values($daily), 7);
        foreach ($chunk as $idx => $days) {
            $weeks['week_' . ($idx + 1)] = round(array_sum($days), 2);
        }

        $totalRevenue90 = round(array_sum($daily), 2);
        $avgDaily       = round($totalRevenue90 / 90, 2);

        
        $dowTotals = array_fill(0, 7, 0);
        $dowCounts = array_fill(0, 7, 0);
        foreach ($daily as $date => $rev) {
            $dow              = (int) date('N', strtotime($date)) - 1; 
            $dowTotals[$dow] += $rev;
            $dowCounts[$dow]++;
        }
        $dowNames = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        $dowAvg   = [];
        foreach ($dowNames as $i => $name) {
            $dowAvg[$name] = $dowCounts[$i] > 0 ? round($dowTotals[$i] / $dowCounts[$i], 2) : 0;
        }

        return compact('daily', 'weeks', 'totalRevenue90', 'avgDaily', 'dowAvg');
    }

    private function buildPrompt(array $data): string
    {
        $dailyJson  = json_encode($data['daily']);
        $weeksJson  = json_encode($data['weeks']);
        $dowJson    = json_encode($data['dowAvg']);

        return <<<PROMPT
You are a revenue forecasting engine for an e-commerce store. Analyze the sales data below and predict future revenue.

=== LAST 90 DAYS DAILY REVENUE (date: amount) ===
{$dailyJson}

=== WEEKLY BUCKETS (last 90 days split into ~13 weeks) ===
{$weeksJson}

=== AVERAGE REVENUE BY DAY OF WEEK ===
{$dowJson}

=== CONTEXT ===
- Total revenue last 90 days: {$data['totalRevenue90']}
- Average daily revenue: {$data['avgDaily']}
- Today is: {$data['daily'][array_key_last($data['daily'])]} (last entry above)

Rules:
1. Analyze the trend over the last 90 days (acceleration, deceleration, seasonal patterns)
2. Use day-of-week averages to account for weekly seasonality in projections
3. Consider recent weeks more heavily than older weeks (recency bias)
4. forecast_week = total projected revenue for the NEXT 7 days
5. forecast_month = total projected revenue for the NEXT 30 days
6. daily_projections = array of exactly 30 daily revenue values (next 30 days), use day-of-week patterns
7. trend must be one of: "up", "down", "stable"
8. trend_label must be one of: "Trending up", "Declining", "Stable"
9. confidence must be one of: "high", "medium", "low"
10. All monetary values must be non-negative numbers

Return ONLY this JSON — no explanation, no markdown:
{
  "forecast_week": 1250.00,
  "forecast_month": 5000.00,
  "trend": "up",
  "trend_label": "Trending up",
  "confidence": "high",
  "reasoning": "one sentence max",
  "daily_projections": [120.50, 95.00, ...]
}
PROMPT;
    }

    private function callGroq(string $prompt, array $regressionFallback): array
    {
        $parsed = $this->groq->chat(
            'You are a revenue forecasting engine. Always respond with valid JSON only.',
            $prompt,
            0.1,
            2000
        );

        if ($parsed === null) {
            return $this->fallback($regressionFallback, 'Groq API call failed');
        }

        if (
            !isset($parsed['forecast_week'], $parsed['forecast_month'], $parsed['daily_projections'])
            || !is_array($parsed['daily_projections'])
            || count($parsed['daily_projections']) < 1
        ) {
            Log::warning('AiForecastService: invalid response structure', ['parsed' => $parsed]);
            return $this->fallback($regressionFallback, 'Invalid AI response structure');
        }

        $trend      = in_array($parsed['trend'] ?? '', ['up', 'down', 'stable']) ? $parsed['trend'] : 'stable';
        $trendLabel = $parsed['trend_label'] ?? ($trend === 'up' ? 'Trending up' : ($trend === 'down' ? 'Declining' : 'Stable'));
        $trendClass = $trend === 'up' ? 'success' : ($trend === 'down' ? 'danger' : 'secondary');

        
        $rawProjections = array_values($parsed['daily_projections']);
        $rawProjections = array_map(fn($v) => max(0, (float) $v), $rawProjections);
        if (count($rawProjections) > 30) {
            $rawProjections = array_slice($rawProjections, 0, 30);
        } elseif (count($rawProjections) < 30) {
            $avg = count($rawProjections) > 0 ? array_sum($rawProjections) / count($rawProjections) : 0;
            while (count($rawProjections) < 30) {
                $rawProjections[] = $avg;
            }
        }
        $projections = array_map(fn($v) => round($v, 2), $rawProjections);

        return [
            'success'            => true,
            'method'             => 'ai',
            'forecast_week'      => round(max(0, (float) $parsed['forecast_week']), 2),
            'forecast_month'     => round(max(0, (float) $parsed['forecast_month']), 2),
            'trend'              => $trend,
            'trend_label'        => $trendLabel,
            'trend_class'        => $trendClass,
            'confidence'         => $parsed['confidence'] ?? 'medium',
            'reasoning'          => $parsed['reasoning'] ?? '',
            'daily_projections'  => $projections,
        ];
    }

    private function fallback(array $regression, string $reason): array
    {
        Log::info('AiForecastService fallback', ['reason' => $reason]);

        return array_merge($regression, [
            'success' => false,
            'method'  => 'linear',
            'error'   => $reason,
        ]);
    }
}
