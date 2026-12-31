<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Page;
use App\Models\User;
use App\Models\UserActivity;
use CmsBuilder\Ecommerce\Models\Product;
use CmsBuilder\Ecommerce\Models\Purchase;
use CmsBuilder\Ecommerce\Models\Vendor;
use App\Services\AiForecastService;
use App\Services\AiReorderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        $now   = now();
        $start = $now->copy()->startOfMonth();
        $prev  = $now->copy()->subMonth();

        
        $totalRevenue      = Order::where('status', 'paid')->sum('total_amount');
        $revenueThisMonth  = Order::where('status', 'paid')->whereBetween('created_at', [$start, $now])->sum('total_amount');
        $revenueLastMonth  = Order::where('status', 'paid')->whereBetween('created_at', [$prev->copy()->startOfMonth(), $prev->copy()->endOfMonth()])->sum('total_amount');
        $revenueChange     = $revenueLastMonth > 0 ? round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1) : null;

        $totalOrders       = Order::count();
        $ordersThisMonth   = Order::whereBetween('created_at', [$start, $now])->count();

        $ecommerceInstalled = class_exists(Product::class);
        $totalProducts      = $ecommerceInstalled ? Product::count() : 0;
        $lowStockCount      = 0;

        $totalVendors      = $ecommerceInstalled ? Vendor::count() : 0;
        $pendingOrders     = Order::where('status', 'pending')->count();

        $totalPurchases    = $ecommerceInstalled ? Purchase::count() : 0;
        $purchasesTotal    = $ecommerceInstalled ? Purchase::sum('grand_total') : 0;

        
        $backendRoles      = ['admin', 'developer', 'user'];
        $totalUsers        = User::whereDoesntHave('roles', fn($q) => $q->whereIn('name', $backendRoles))->count();
        $newUsersToday     = User::whereDoesntHave('roles', fn($q) => $q->whereIn('name', $backendRoles))
                                 ->whereDate('created_at', today())->count();

        $totalPages        = Page::count();

        
        $monthlyRevenue = [];
        $monthlyLabels  = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = $now->copy()->subMonths($i);
            $monthlyLabels[]  = $month->format('M Y');
            $monthlyRevenue[] = (float) Order::where('status', 'paid')
                ->whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('total_amount');
        }

        
        $ordersByStatus = Order::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        
        $topProducts = DB::table('order_items')
            ->select('product_name', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_name')
            ->orderByDesc('total_sold')
            ->limit(6)
            ->get();

        
        $productsByCategory = $ecommerceInstalled
            ? DB::table('product_categories')
                ->join('categories', 'categories.id', '=', 'product_categories.category_id')
                ->select('categories.name', DB::raw('count(*) as total'))
                ->groupBy('categories.name')
                ->get()
            : collect();

        
        $recentOrders = Order::with('user')->latest()->limit(5)->get();

        
        $recentPurchases = $ecommerceInstalled ? Purchase::with('vendor')->latest()->limit(5)->get() : collect();

        
        
        $soldLast30 = DB::table('order_items')
            ->where('created_at', '>=', now()->subDays(30)->startOfDay())
            ->whereNotNull('product_id')
            ->select('product_id', DB::raw('SUM(quantity) as units_sold'))
            ->groupBy('product_id')
            ->pluck('units_sold', 'product_id')
            ->toArray();

        $mathSuggestions = ! $ecommerceInstalled ? collect() : Product::where('manage_stock', true)
            ->get()
            ->map(function ($product) use ($soldLast30) {
                $unitsSold30 = (float) ($soldLast30[$product->id] ?? 0);
                $velocity    = $unitsSold30 / 30;
                $stock       = (int) $product->stock_quantity;

                if ($velocity <= 0 && $stock >= 10) return null;

                $daysLeft = $velocity > 0 ? round($stock / $velocity, 1) : null;

                if ($daysLeft !== null && $daysLeft >= 14) return null;
                if ($daysLeft === null && $stock >= 5) return null;

                $recommendedQty = $velocity > 0
                    ? max(1, (int) ceil($velocity * 30) - $stock)
                    : max(1, 10 - $stock);

                $urgency = ($daysLeft !== null && $daysLeft < 3) ? 'critical'
                    : (($daysLeft !== null && $daysLeft < 7) ? 'high'
                    : ($daysLeft !== null ? 'medium' : 'low_stock'));

                return (object) [
                    'product_id'      => $product->id,
                    'name'            => $product->name,
                    'stock'           => $stock,
                    'velocity'        => round($velocity, 2),
                    'days_left'       => $daysLeft,
                    'urgency'         => $urgency,
                    'recommended_qty' => $recommendedQty,
                    'reason'          => '',
                ];
            })
            ->filter()
            ->sortBy(fn($p) => match($p->urgency) {
                'critical' => 0, 'high' => 1, 'medium' => 2, default => 3,
            })
            ->values();

        
        $aiReorder          = app(AiReorderService::class);
        $reorderResult      = $aiReorder->generate($mathSuggestions);
        $reorderSuggestions = $reorderResult['suggestions'];
        $reorderMethod      = $reorderResult['method']; 

        
        $lowStockCount = $reorderSuggestions->count();

        
        $newUsersLabels = [];
        $newUsersData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = $now->copy()->subDays($i);
            $newUsersLabels[] = $day->format('D');
            $newUsersData[]   = User::role('user')->whereDate('created_at', $day->toDateString())->count();
        }

        
        
        $dailyRevMap = Order::where('status', 'paid')
            ->where('created_at', '>=', now()->subDays(89)->startOfDay())
            ->select(DB::raw('DATE(created_at) as day'), DB::raw('SUM(total_amount) as revenue'))
            ->groupBy('day')
            ->pluck('revenue', 'day')
            ->toArray();

        $regressionValues = [];
        for ($i = 89; $i >= 0; $i--) {
            $regressionValues[] = (float) ($dailyRevMap[now()->subDays($i)->toDateString()] ?? 0);
        }

        $n = 90; $sumX = 0; $sumY = 0; $sumXY = 0; $sumX2 = 0;
        foreach ($regressionValues as $x => $y) {
            $sumX  += $x; $sumY  += $y;
            $sumXY += $x * $y; $sumX2 += $x * $x;
        }
        $denom = ($n * $sumX2 - $sumX * $sumX);
        if ($denom != 0) {
            $fSlope     = ($n * $sumXY - $sumX * $sumY) / $denom;
            $fIntercept = ($sumY - $fSlope * $sumX) / $n;
        } else {
            $fSlope = 0; $fIntercept = $sumY / $n;
        }

        $linWeek = 0;
        for ($i = 1; $i <= 7; $i++) {
            $linWeek += max(0, $fIntercept + $fSlope * (89 + $i));
        }
        $linMonth = 0;
        for ($i = 1; $i <= 30; $i++) {
            $linMonth += max(0, $fIntercept + $fSlope * (89 + $i));
        }
        $linProjected = [];
        for ($i = 1; $i <= 30; $i++) {
            $linProjected[] = round(max(0, $fIntercept + $fSlope * (89 + $i)), 2);
        }

        $linTrendLabel = abs($fSlope) < 0.5 ? 'Stable' : ($fSlope > 0 ? 'Trending up' : 'Declining');
        $linTrendClass = abs($fSlope) < 0.5 ? 'secondary' : ($fSlope > 0 ? 'success' : 'danger');

        $regressionFallback = [
            'forecast_week'     => round($linWeek, 2),
            'forecast_month'    => round($linMonth, 2),
            'trend_label'       => $linTrendLabel,
            'trend_class'       => $linTrendClass,
            'daily_projections' => $linProjected,
        ];

        
        $aiForecaster  = app(AiForecastService::class);
        $forecastResult = $aiForecaster->generate($regressionFallback);

        $forecastWeek   = $forecastResult['forecast_week'];
        $forecastMonth  = $forecastResult['forecast_month'];
        $fTrendLabel    = $forecastResult['trend_label'];
        $fTrendClass    = $forecastResult['trend_class'];
        $forecastMethod = $forecastResult['method']; 

        
        $forecastChartLabels    = [];
        $forecastChartActual    = [];
        $forecastChartProjected = [];

        for ($i = 60; $i <= 89; $i++) {
            $dayOffset              = 89 - $i;
            $forecastChartLabels[]  = now()->subDays($dayOffset)->format('M d');
            $forecastChartActual[]  = $regressionValues[$i];
            $forecastChartProjected[] = ($i === 89) ? $regressionValues[89] : null;
        }
        foreach ($forecastResult['daily_projections'] as $idx => $val) {
            $forecastChartLabels[]    = now()->addDays($idx + 1)->format('M d');
            $forecastChartActual[]    = null;
            $forecastChartProjected[] = $val;
        }

        return view('admin.dashboard', compact(
            'ecommerceInstalled',
            'totalRevenue', 'revenueThisMonth', 'revenueChange',
            'totalOrders', 'ordersThisMonth',
            'totalProducts', 'lowStockCount',
            'totalVendors',
            'pendingOrders',
            'totalPurchases', 'purchasesTotal',
            'totalUsers', 'newUsersToday',
            'totalPages',
            'monthlyLabels', 'monthlyRevenue',
            'ordersByStatus',
            'topProducts',
            'productsByCategory',
            'recentOrders',
            'recentPurchases',
            'newUsersLabels', 'newUsersData',
            'forecastWeek', 'forecastMonth', 'fTrendLabel', 'fTrendClass', 'fSlope', 'forecastMethod',
            'forecastChartLabels', 'forecastChartActual', 'forecastChartProjected',
            'reorderSuggestions', 'reorderMethod'
        ));
    }

    public function calendar()
    {
        return view('admin.pages.calendar');
    }


    public function loginView()
    {

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        
        if (auth()->attempt($request->only('email', 'password'))) {
            UserActivity::log('login', 'Admin logged in');
            return redirect()->route('admin.dashboard')->with('success', 'Login successful');
        }

        
        return back()->withErrors(['email' => 'Invalid credentials'])->withInput();
    }

    function adminLogout()
    {
        UserActivity::log('logout', 'Admin logged out');
        Auth::guard('web')->logout();
        return redirect('admin/login')->with('success', 'Admin Logout Successfully');
    }

    public function profileSettings()
    {
        return view('admin.settings.profile');
    }

    public function profileAvatarDelete()
    {
        auth()->user()->clearMediaCollection('profile');
        return back()->with('success', 'Profile picture removed successfully.');
    }

    public function profileSettingsUpdate(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'user_name' => ['required', 'string', 'max:255'],
            'user_email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id)
            ],
            'password' => ['nullable','confirmed','min:6'],
            'profile_image' => [
                'nullable',
                'image',
                'max:2048'
            ],
        ]);
        $user->name  = $validated['user_name'];
        $user->email = $validated['user_email'];
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();
        if ($request->hasFile('profile_image')) {

            $user
                ->addMediaFromRequest('profile_image')
                ->toMediaCollection('profile');
        }
        return back()->with('success', 'Profile Updated Successfully');
    }
}
