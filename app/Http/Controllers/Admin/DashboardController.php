<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view(
            'admin.dashboard',
            [
                'productsCount' => Product::count(),

                'activeProductsCount' => Product::where(
                    'status',
                    true
                )->count(),

                'categoriesCount' => Category::count(),

                'lowStockCount' => Product::where(
                    'manage_stock',
                    true
                )
                    ->where(
                        'stock_quantity',
                        '<=',
                        5
                    )
                    ->count(),

                'recentOrders' => Order::latest()->orderByDesc('id')->limit(5)
                    ->get(['id', 'order_number', 'customer_name', 'status', 'created_at']),

                'ordersCount' => Order::count(),

                'pendingOrdersCount' => Order::whereIn('status', ['pending', 'awaiting_confirmation'])->count(),
            ]
        );
    }
}
