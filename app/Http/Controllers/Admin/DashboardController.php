<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $counted = Order::where('status', '!=', 'cancelled');

        $stats = [
            'users' => User::where('role', 'customer')->count(),
            'products' => Product::count(),
            'categories' => Category::count(),
            'orders' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'revenue' => (float) (clone $counted)->sum('total'),
            'today_revenue' => (float) (clone $counted)->whereDate('created_at', today())->sum('total'),
        ];

        $recentOrders = Order::with('user')->latest()->take(6)->get();

        $lowStock = Inventory::with('product')
            ->whereColumn('quantity', '<=', 'low_stock_threshold')
            ->orderBy('quantity')->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'lowStock'));
    }
}
