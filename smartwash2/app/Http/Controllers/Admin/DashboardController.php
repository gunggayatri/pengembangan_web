<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'todayOrders' => Order::whereDate('created_at', Carbon::today())->count(),
            'totalOrders' => Order::count(),
            'menunggu'    => Order::where('status', 'menunggu')->count(),
            'dicuci'      => Order::where('status', 'dicuci')->count(),
            'disetrika'   => Order::where('status', 'disetrika')->count(),
            'selesai'     => Order::where('status', 'selesai')->count(),
        ]);
    }
}
