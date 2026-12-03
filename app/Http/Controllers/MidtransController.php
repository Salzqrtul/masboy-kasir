<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Services\{MidtransService, PembayaranService};
use Illuminate\Http\Request;

class MidtransController extends Controller
{
    /** Webhook notifikasi pembayaran dari Midtrans. */
    public function notification(Request $request, MidtransService $mid, PembayaranService $svc)
    {
        $p = $request->all();
        if (! $mid->signatureValid($p)) {
            return response()->json(['message' => 'Signature tidak valid'], 403);
        }
        $pay = Pembayaran::where('midtrans_order_id', $p['order_id'] ?? '')->first();
        if (! $pay) {
            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }
        $svc->terapkanStatusMidtrans($pay->transaksi, $p);
        return response()->json(['message' => 'OK']);
    }
}
