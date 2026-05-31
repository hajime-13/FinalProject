<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $userCount = User::query()->count();
        $orderCount = Order::query()->count();

        return view('dashboard', [
            'userCount' => $userCount,
            'orderCount' => $orderCount,
        ]);
    }
}

