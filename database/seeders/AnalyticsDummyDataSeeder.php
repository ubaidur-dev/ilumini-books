<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use CmsBuilder\Ecommerce\Models\Product;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AnalyticsDummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::where('is_active', true)->get();

        if ($products->isEmpty()) {
            $this->command->warn('No active products found. Add products first.');
            return;
        }

        
        $customers = $this->createCustomers();
        $this->command->info('✔ Created ' . count($customers) . ' customer users');

        
        
        $weights   = $this->assignWeights($products);

        
        $orderCount = $this->createOrders($products, $weights, $customers, 100);
        $this->command->info("✔ Created {$orderCount} orders with items");

        
        
        
        
        
        $this->setViewCounts($products);
        $this->command->info('✔ Set product view counts');

        $this->command->info('');
        $this->command->info('Analytics dummy data ready. Run AI insights to see results.');
    }

    

    private function createCustomers(): array
    {
        $names = ['Ali Khan','Sara Ahmed','Usman Malik','Fatima Noor','Hamza Raza',
                  'Ayesha Siddiqui','Omar Sheikh','Zara Butt'];
        $customers = [];

        foreach ($names as $name) {
            $email = Str::slug($name) . '@example.com';
            $user  = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password123')]
            );
            if (!$user->hasRole('user')) {
                $user->assignRole('user');
            }
            $customers[] = $user;
        }

        return $customers;
    }

    private function assignWeights($products): array
    {
        $weights = [];
        $total   = $products->count();

        foreach ($products->values() as $i => $product) {
            $rank = $i / max($total - 1, 1); 

            if ($rank < 0.20) {
                $weights[$product->id] = 12; 
            } elseif ($rank < 0.50) {
                $weights[$product->id] = 5;  
            } else {
                $weights[$product->id] = 1;  
            }
        }

        return $weights;
    }

    private function createOrders($products, array $weights, array $customers, int $total): int
    {
        $statuses = array_merge(
            array_fill(0, 60, 'completed'),
            array_fill(0, 20, 'pending'),
            array_fill(0, 12, 'processing'),
            array_fill(0,  8, 'cancelled')
        );

        $created = 0;

        for ($o = 0; $o < $total; $o++) {
            $customer  = $customers[array_rand($customers)];
            $orderDate = Carbon::now()->subDays(rand(0, 180))->subHours(rand(0, 23));
            $status    = $statuses[array_rand($statuses)];

            $order = Order::create([
                'user_id'      => $customer->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                'total_amount' => 0,
                'status'       => $status,
                'address'      => $this->randomAddress(),
                'phone'        => '+92300' . rand(1000000, 9999999),
                'created_at'   => $orderDate,
                'updated_at'   => $orderDate,
            ]);

            $total_amount  = 0;
            $selectedProds = $this->weightedSample($products, $weights, rand(1, 4));

            foreach ($selectedProds as $product) {
                $price    = (float) ($product->sale_price ?? $product->base_price);
                $qty      = rand(1, 3);
                $subtotal = $price * $qty;

                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $product->id,
                    'product_name' => $product->name,
                    'quantity'     => $qty,
                    'price'        => $price,
                    'created_at'   => $orderDate,
                    'updated_at'   => $orderDate,
                ]);

                $total_amount += $subtotal;
            }

            $order->update(['total_amount' => round($total_amount, 2)]);
            $created++;
        }

        return $created;
    }

    private function setViewCounts($products): void
    {
        
        $orderCounts = OrderItem::selectRaw('product_id, COUNT(DISTINCT order_id) as cnt')
            ->groupBy('product_id')
            ->pluck('cnt', 'product_id');

        foreach ($products as $product) {
            $orders = $orderCounts[$product->id] ?? 0;

            if ($orders > 0) {
                
                $pattern = rand(1, 3);

                if ($pattern === 1) {
                    
                    
                    $views = $orders * rand(12, 20);

                } elseif ($pattern === 2) {
                    
                    
                    $views = $orders * rand(40, 100);

                } else {
                    
                    $views = $orders * rand(22, 35);
                }

            } else {
                
                if (rand(0, 1)) {
                    $views = rand(5, 40);   
                } else {
                    $views = rand(100, 400); 
                }
            }

            $product->update(['view_count' => $views]);
        }
    }

    private function weightedSample($products, array $weights, int $count): array
    {
        $pool     = [];
        $selected = [];

        foreach ($products as $product) {
            $w = $weights[$product->id] ?? 1;
            for ($i = 0; $i < $w; $i++) {
                $pool[] = $product;
            }
        }

        shuffle($pool);
        $seen = [];

        foreach ($pool as $product) {
            if (!isset($seen[$product->id])) {
                $selected[]        = $product;
                $seen[$product->id] = true;
                if (count($selected) >= $count) break;
            }
        }

        return $selected;
    }

    private function randomAddress(): string
    {
        $streets = ['Main Boulevard','Garden Town','Gulberg III','DHA Phase 5','Johar Town','Model Town'];
        $cities  = ['Lahore','Karachi','Islamabad','Rawalpindi','Faisalabad'];
        return rand(1, 999) . ' ' . $streets[array_rand($streets)] . ', ' . $cities[array_rand($cities)];
    }
}
