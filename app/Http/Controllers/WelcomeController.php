<?php

namespace App\Http\Controllers;

use Arrocy\Order\OrderServiceProvider;
use Arrocy\Paygate\Models\Paygate;
use Arrocy\Product\Models\Product;
use Illuminate\Contracts\View\View;

class WelcomeController extends Controller
{
    public function index(): View
    {
        \Helper::checkEnJson([base_path('app'), base_path('resources')]);
        \Helper::checkBrowserLang($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');

        if (class_exists(OrderServiceProvider::class)) {
            $paygates = Paygate::where('enabled', true)->get();
            $products = Product::where('enabled', true)
                ->where('status', 'in-stock')
                ->where('name', '!=', 'free')
                ->get();

            return view('welcome.index', compact('paygates', 'products'));
        }

        return view('welcome.index');
    }
}
