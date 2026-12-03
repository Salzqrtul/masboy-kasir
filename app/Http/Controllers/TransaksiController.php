<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Services\{MidtransService, PembayaranService};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TransaksiController extends Controller
{
    private function boleh(Transaksi $t): void
    {
        // Karyawan hanya boleh mengakses transaksi hari berjalan (sesuai SRS)
        if (! auth()->user()->isAdmin() && ! $t->created_at->isToday()) {
            abort(403, 'Karyawan hanya dapat mengakses transaksi hari ini.');
        }
    }

    public function index()
    {
        $q = Transaksi::with(['kasir', 'customer', 'pembayaran', 'details'])->latest('id');
        if (! auth()->user()->isAdmin()) {
            $q->whereDate('created_at', today());
        }
        return view('staff.transaksi', ['transaksis' => $q->get()]);
    }

    public function status(Request $request, Transaksi $transaksi, PembayaranService $svc)
    {
        $this->boleh($transaksi);
        $boleh = array_merge([$transaksi->status], $transaksi->statusBerikutnya());
        $data = $request->validate([
            'status' => ['required', Rule::in($boleh)],
            'catatan_status' => 'nullable|string|max:255',
        ]);

        if ($data['status'] === 'Dibatalkan') {
            $svc->batalkan($transaksi, null, $data['catatan_status'] ?? null);
        } else {
            $transaksi->update([
                'status' => $data['status'],
                'catatan_status' => $data['catatan_status'] ?? null,
                'status_updated_at' => now(),
            ]);
        }
        return back()->with('ok', "Status {$transaksi->kode} diperbarui.");
    }

    public function destroy(Transaksi $transaksi, PembayaranService $svc)
    {
        $kode = $transaksi->kode;
        $svc->hapus($transaksi);
        return back()->with('ok', "Transaksi {$kode} dihapus.");
    }

    public function struk(Transaksi $transaksi)
    {
        $this->boleh($transaksi);
        $transaksi->load(['kasir', 'customer', 'pembayaran', 'details']);
        return view('staff.struk', ['t' => $transaksi]);
    }

    /** Dipakai kasir untuk memantau pembayaran QRIS (polling). */
    public function bayarStatus(Transaksi $transaksi, MidtransService $mid, PembayaranService $svc)
    {
        $this->boleh($transaksi);
        $p = $transaksi->load('pembayaran')->pembayaran;

        if ($p && $p->metode === 'QRIS' && $p->status === 'Belum Dibayar') {
            $res = $mid->status($p->midtrans_order_id);
            if ($res) {
                $svc->terapkanStatusMidtrans($transaksi, $res);
            }
            // Cadangan bila notifikasi/status Midtrans belum datang setelah QR kedaluwarsa
            $transaksi->refresh()->load('pembayaran');
            $p = $transaksi->pembayaran;
            if ($p->status === 'Belum Dibayar' && $p->expired_at && now()->gt($p->expired_at->copy()->addMinute())) {
                $svc->batalkan($transaksi, 'Kedaluwarsa');
                $transaksi->refresh()->load('pembayaran');
            }
        }

        return response()->json([
            'status' => $transaksi->status,
            'pembayaran' => $transaksi->pembayaran->status,
        ]);
    }
}
