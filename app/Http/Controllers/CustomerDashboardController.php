<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $recentOrders = $user->orders()
            ->with(['items', 'payment', 'customDetail'])
            ->latest()
            ->take(5)
            ->get();

        $totalOrdersCount = $user->orders()->count();

        $unpaidOrdersCount = $user->orders()
            ->where('order_type', '!=', 'product')
            ->whereDoesntHave('payment', fn ($q) => $q->where('payment_status', 'paid'))
            ->count();

        $cartCount = $user->cart?->totalQuantity() ?? 0;

        return view('customer.dashboard', compact(
            'user',
            'recentOrders',
            'totalOrdersCount',
            'unpaidOrdersCount',
            'cartCount'
        ));
    }
}
