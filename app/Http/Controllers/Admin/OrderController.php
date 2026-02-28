<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->with(['items.product', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.orders.index', [
            'orders' => $orders,
        ]);
    }
}