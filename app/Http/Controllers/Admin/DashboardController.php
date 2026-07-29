<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $pendapatanHariIni = Order::whereDate('created_at', $today)
            ->where('status', 'selesai')
            ->sum('total');

        $transaksiHariIni = Order::whereDate('created_at', $today)
            ->where('status', 'selesai')
            ->count();

        $orderAktif = Order::whereIn('status', [
            'menunggu',
            'diproses',
            'siap'
        ])->count();

        $menuTerjual = OrderItem::sum('qty');

        $status = [
            'menunggu' => Order::where('status', 'menunggu')->count(),
            'diproses' => Order::where('status', 'diproses')->count(),
            'siap' => Order::where('status', 'siap')->count(),
            'selesai' => Order::where('status', 'selesai')->count(),
        ];

        $topMenu = OrderItem::selectRaw('nama_menu, SUM(qty) total')
            ->groupBy('nama_menu')
            ->orderByDesc('total')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'pendapatanHariIni',
            'transaksiHariIni',
            'orderAktif',
            'menuTerjual',
            'status',
            'topMenu'
        ));
    }
}