<?php

namespace App\Http\Controllers;

use App\Models\User;
use Arrocy\Order\Models\Order;
use Arrocy\Order\OrderServiceProvider;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        if (class_exists(OrderServiceProvider::class)) {
            $totalOrders = Order::where('user_id', $request->user()->getAuthIdentifier())->count();
        }

        return view('dashboard.index', [
            'section' => 'dashboard',
            'totalUsers' => User::count(),
            'totalOrders' => $totalOrders ?? 0,
        ]);
    }
}
