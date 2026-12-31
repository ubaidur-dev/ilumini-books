<?php

namespace App\Console\Commands;

use App\Models\Setting;
use App\Services\AiFbtService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class GenerateRecommendations extends Command
{
    protected $signature = 'recommendations:generate';
    protected $description = 'Build FBT recommendations (AI-enhanced via Groq, co-occurrence fallback)';

    public function handle(): int
    {
        $this->info('Building co-occurrence matrix...');

        
        $rows = DB::table('order_items')
            ->select('order_id', 'product_id')
            ->whereNotNull('product_id')
            ->get()
            ->groupBy('order_id');

        $coMatrix = [];

        foreach ($rows as $items) {
            $productIds = $items->pluck('product_id')->unique()->values()->toArray();
            $count      = count($productIds);

            if ($count < 2) {
                continue;
            }

            for ($i = 0; $i < $count; $i++) {
                for ($j = $i + 1; $j < $count; $j++) {
                    $a = $productIds[$i];
                    $b = $productIds[$j];
                    $coMatrix[$a][$b] = ($coMatrix[$a][$b] ?? 0) + 1;
                    $coMatrix[$b][$a] = ($coMatrix[$b][$a] ?? 0) + 1;
                }
            }
        }

        
        $coRecommendations = [];
        foreach ($coMatrix as $productId => $related) {
            arsort($related);
            $coRecommendations[$productId] = array_keys(array_slice($related, 0, 5, true));
        }

        $this->info('Co-occurrence matrix built. Trying AI enhancement...');

        
        $aiService = app(AiFbtService::class);
        $aiResult  = $aiService->generate($coMatrix);

        if ($aiResult['success']) {
            $recommendations = $aiResult['recommendations'];
            $method          = 'ai';
            $this->info('AI enhancement successful.');
        } else {
            $recommendations = $coRecommendations;
            $method          = 'co-occurrence';
            $this->warn('AI enhancement failed: ' . ($aiResult['error'] ?? 'unknown error'));
            $this->warn('Falling back to co-occurrence recommendations.');
        }

        
        $pairCount = array_sum(array_map('count', $recommendations));

        Storage::put('recommendations.json', json_encode($recommendations));

        Setting::setValue('fbt_last_generated', now()->toDateTimeString(), 'features');
        Setting::setValue('fbt_pair_count', $pairCount, 'features');
        Setting::setValue('fbt_method', $method, 'features');

        $this->info("Done. {$pairCount} recommendation pairs saved (method: {$method}).");

        return Command::SUCCESS;
    }
}
