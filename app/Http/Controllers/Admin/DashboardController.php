<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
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

                'ordersCount' => Order::count(),

                'pendingOrdersCount' => Order::whereIn('status', ['pending', 'awaiting_confirmation'])->count(),

                'totalRevenue' => Order::whereNotIn('status', ['cancelled', 'awaiting_confirmation'])
                    ->sum('total'),
            ]
        );
    }
}
