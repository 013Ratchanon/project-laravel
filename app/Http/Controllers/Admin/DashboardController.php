<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
        public function index()
    {
        $productCount = \App\Models\Product::count();
        $orderCount = \App\Models\Order::count();
        $userCount = \App\Models\User::count();

        return view('admin.dashboard', compact('productCount', 'orderCount', 'userCount'));
    }
}
