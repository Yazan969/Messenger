<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        // Data untuk grafik pengguna
        $userData = User::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        $userLabels = [];
        $userCounts = [];
        for ($i = 1; $i <= 12; $i++) {
            $userLabels[] = date('F', mktime(0, 0, 0, $i, 1));
            $userCounts[] = $userData->where('month', $i)->first()->count ?? 0;
        }

        // Data untuk grafik produk
        $products = Product::withCount('orders')->orderBy('orders_count', 'desc')->take(5)->get();
        
        $productLabels = $products->pluck('name');
        $productCounts = $products->pluck('orders_count');

        // Data untuk statistik ringkas
        $stats = [
            'total_users' => User::count(),
            'total_orders' => Order::count(),
            'total_products' => Product::count(),
            'revenue' => Order::sum('total_amount')
        ];

        return view('statistics', compact('userLabels', 'userCounts', 'productLabels', 'productCounts', 'stats'));
    }
    
    public function statistics()
{
    // Data pengguna (buat grafik user per bulan)
    $userData = User::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    $userLabels = [];
    $userCounts = [];
    for ($i = 1; $i <= 12; $i++) {
        $userLabels[] = date('F', mktime(0, 0, 0, $i, 1));
        $userCounts[] = $userData->where('month', $i)->first()->count ?? 0;
    }

    // Data produk terlaris
    $products = Product::withCount('orders')
        ->orderBy('orders_count', 'desc')
        ->take(5)
        ->get();

    $productLabels = $products->pluck('name');
    $productCounts = $products->pluck('orders_count');

    // Data statistik ringkas
    $stats = [
        'total_users'    => User::count(),
        'total_orders'   => Order::count(),
        'total_products' => Product::count(),
        'revenue'        => Order::sum('total_amount')
    ];

    return view('statistics', compact(
        'stats',
        'userLabels',
        'userCounts',
        'productLabels',
        'productCounts'
    ));
}



}