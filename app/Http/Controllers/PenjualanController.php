<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    private function query(string $periode)
    {
        $q = Transaksi::with(['kasir', 'customer', 'pembayaran', 'details'])->latest('id');
        return $periode === 'bulan'
            ? $q->whereYear('created_at', now()->year)->whereMonth('created_at', now()->month)
            : $q->whereDate('created_at', today());
    }

    private function periode(Request $r): string
    {
        return $r->query('periode') === 'bulan' ? 'bulan' : 'hari';
    }

    public function index(Request $request)
    {
        $periode = $this->periode($request);
        $transaksis = $this->query($periode)->get();
        $total = $transaksis->filter(fn ($t) => $t->status !== 'Dibatalkan' && optional($t->pembayaran)->status === 'Lunas')->sum('total');
        return view('staff.penjualan', compact('transaksis', 'total', 'periode'));
    }

    public function export(Request $request)
    {
        $periode = $this->periode($request);
        $rows = $this->query($periode)->get();
        $nama = 'penjualan-' . ($periode === 'bulan' ? now()->format('Y-m') : now()->format('Y-m-d')) . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar terbaca benar di Excel
            fputcsv($out, ['ID', 'Tanggal', 'Kasir', 'Customer', 'Total', 'Metode', 'Status']);
            foreach ($rows as $t) {
                fputcsv($out, [
                    $t->kode, $t->created_at->format('d/m/Y H:i'), optional($t->kasir)->name,
                    optional($t->customer)->nama ?? 'Umum', $t->total,
                    optional($t->pembayaran)->metode, $t->status,
                ]);
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
