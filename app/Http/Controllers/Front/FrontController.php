<?php

namespace App\Http\Controllers\Front;

use App\Helpers\CatalogHelper;
use App\Helpers\CmsHelper;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $pageData = CmsHelper::getPageData('home-page');
        return view('front.index', compact('pageData'));
    }

    public function about()
    {
        $pageData = CmsHelper::getPageData('about');
        $homePage = CmsHelper::getPageData('home-page');
        return view('front.about', compact('pageData', 'homePage'));
    }

    public function contact()
    {
        $pageData = CmsHelper::getPageData('contact');
        $homePage = CmsHelper::getPageData('home-page');
        return view('front.contact', compact('pageData', 'homePage'));
    }

    public function detail()
    {
        return view('front.glamour-studio');
    }

    
    
    
    
    
    
    public function myOrders(Request $request)
    {
        $email = (string) $request->query('email', '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['orders' => []]);
        }

        $orders = Order::where('email', $email)
            ->with([
                'items:id,order_id,product_name,quantity,price,attributes',
                'statusHistories:id,order_id,status,created_at',
            ])
            ->orderByDesc('created_at')
            ->limit(50)
            ->get(['id', 'order_number', 'status', 'total_amount', 'created_at'])
            ->map(function (Order $order) {
                return [
                    'order_number' => $order->order_number,
                    'status' => $order->status,
                    'total' => (float) $order->total_amount,
                    'date' => $order->created_at?->toDateString(),
                    'items' => $order->items->map(function ($item) {
                        $attrs = $item->attributes ?? [];
                        return [
                            'name' => $item->product_name,
                            'quantity' => $item->quantity,
                            'price' => (float) $item->price,
                            'image' => $attrs['image'] ?? null,
                            'details' => $attrs['details'] ?? null,
                            'child_name' => $attrs['name'] ?? null,
                            'character' => $attrs['character'] ?? null,
                        ];
                    }),
                    'history' => $order->statusHistories->map(function ($h) {
                        return [
                            'status' => $h->status,
                            'date' => $h->created_at?->toDateString(),
                            'at' => $h->created_at?->toIso8601String(),
                        ];
                    }),
                ];
            });

        return response()->json(['orders' => $orders]);
    }

    public function howItWorks()
    {
        $pageData = CmsHelper::getPageData('how-it-works');
        return view('front.how-it-works', compact('pageData'));
    }


    public function pricing()
    {
        $pageData = CmsHelper::getPageData('pricing');
        return view('front.pricing', compact('pageData')); 
    }

    public function vendors()
    {
        $pageData = CmsHelper::getPageData('vendor');
        $homePage = CmsHelper::getPageData('home-page');
        return view('front.vendors', compact('pageData', 'homePage'));
    }

    public function ourBooks()
    {
        $pageData = CmsHelper::getPageData('our-books');
        $collections = CatalogHelper::collections();
        $books = CatalogHelper::books();
        $subPricing = CatalogHelper::subscriptionPricing();
        return view('front.our-books', compact('pageData', 'collections', 'books', 'subPricing'));
    }

    public function personalize(Request $request)
    {
        $pageData = CmsHelper::getPageData('personalize');

        
        
        
        
        $book = CatalogHelper::bookByKey($request->query('b'));
        $bookPerks = $book['Perks'] ?? null;
        $bookRibbonText = $book['RibbonText'] ?? null;
        $subPricing = CatalogHelper::subscriptionPricing();

        return view('front.personalize', compact('pageData', 'bookPerks', 'bookRibbonText', 'subPricing'));
    }

    public function myCharacters()
    {
        $pageData = CmsHelper::getPageData('my-characters');
        return view('front.my-characters', compact('pageData'));
    }

    public function shipping()
    {
        $pageData = CmsHelper::getPageData('shipping');
        return view('front.shipping', compact('pageData'));
    }

    public function returns()
    {
        $pageData = CmsHelper::getPageData('returns');
        return view('front.returns', compact('pageData'));
    }

    public function privacy()
    {
        $pageData = CmsHelper::getPageData('privacy');
        return view('front.privacy', compact('pageData'));
    }

    public function terms()
    {
        $pageData = CmsHelper::getPageData('terms');
        return view('front.terms', compact('pageData'));
    }

}
