<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class OrderController extends Controller
{
        public function index()
    {
        $orders = \App\Models\Order::all();
        return view('admin.orders.index', compact('orders'));
    }
    public function show(\App\Models\Order $order)
    {
        return view('admin.orders.show', compact('order'));
    }
}
