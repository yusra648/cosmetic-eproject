<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use App\Models\UserOrder;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

   public function index()
    {
        $users = User::all();
        $products = Product::all();
        $orders = UserOrder::with('user', 'product')->get();

        return view('dashboard.index', compact('users', 'products', 'orders'));
    }
}

