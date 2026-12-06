<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class WelcomeController extends Controller
{
    public function index(): View
    {
        \Helper::checkEnJson([base_path('app'), base_path('resources')]);
        \Helper::checkBrowserLang($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');

        return view('welcome.index');
    }
}
