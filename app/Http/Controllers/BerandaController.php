<?php

namespace App\Http\Controllers;

use App\Models\{Customer, DetailTransaksi, Menu, Transaksi};
use Illuminate\Support\Facades\DB;

class BerandaController extends Controller
{
    public function index()
    {
        // Menu terlaris (7 hari terakhir untuk kartu utama, semua waktu untuk urutan populer)
        $mingguIni = DetailTransaksi::select('menu_id', DB::raw('SUM(qty) as terjual'))
            ->whereNotNull('menu_id')->where('created_at', '>=', now()->subDays(7))
            ->groupBy('menu_id')->orderByDesc('terjual')->pluck('terjual', 'menu_id');
        $semua = DetailTransaksi::select('menu_id', DB::raw('SUM(qty) as terjual'))
            ->whereNotNull('menu_id')->groupBy('menu_id')->pluck('terjual', 'menu_id');

        $menus = Menu::orderBy('id')->get();
        $populer = $menus->sortByDesc(fn ($m) => $semua[$m->id] ?? 0)->values();
        $featured = $mingguIni->isNotEmpty() ? $menus->firstWhere('id', $mingguIni->keys()->first()) : $menus->first();

        $hariIni = Transaksi::whereDate('created_at', today())->where('status', '!=', 'Dibatalkan');
        $stat = [
            'transaksi' => (clone $hariIni)->count(),
            'pendapatan' => Transaksi::pendapatan()->whereDate('created_at', today())->sum('total'),
            'stok_menipis' => Menu::where('stok', '<', config('masboy.stok_menipis'))->count(),
            'member' => Customer::count(),
        ];

        return view('staff.beranda', compact('menus', 'populer', 'featured', 'stat'));
    }
}
