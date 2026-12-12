<?php

namespace App\Http\Controllers;

use App\Models\{Customer, DetailTransaksi, Menu, Pembayaran, Reward, Transaksi};
use App\Services\{MidtransService, PembayaranService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KasirController extends Controller
{
    public function index()
    {
        $customers = Customer::with('loyalty')->orderBy('nama')->get();
        $rewards = Reward::orderBy('poin_dibutuhkan')->get();

        return view('staff.kasir', [
            'menus' => Menu::orderBy('id')->get(),
            'customers' => $customers,
            // Data untuk pencarian No Member & penukaran reward di halaman Kasir
            'memberData' => $customers->map(fn ($c) => ['id' => $c->id, 'nama' => $c->nama, 'no' => $c->no_member, 'poin' => $c->poin])->values(),
            'rewardData' => $rewards->map(fn ($r) => ['id' => $r->id, 'nama' => $r->nama_reward, 'poin' => $r->poin_dibutuhkan, 'stok' => $r->stok])->values(),
        ]);
    }

    public function store(Request $request, PembayaranService $bayar, MidtransService $midtrans)
    {
        $data = $request->validate([
            'items'            => 'required|array|min:1',
            'items.*.menu_id'  => 'required|integer|exists:menus,id',
            'items.*.qty'      => 'required|integer|min:1',
            'catatan'          => 'nullable|string|max:255',
            'customer_id'      => 'nullable|integer|exists:customers,id',
            'metode'           => 'required|in:Tunai,QRIS',
            'jumlah_bayar'     => 'nullable|integer|min:0',
        ], ['items.required' => 'Belum ada item pesanan.']);

        $qty = [];
        foreach ($data['items'] as $it) {
            $qty[$it['menu_id']] = ($qty[$it['menu_id']] ?? 0) + (int) $it['qty'];
        }

        try {
            $trx = DB::transaction(function () use ($data, $qty, $bayar, $midtrans, $request) {
                $menus = Menu::whereIn('id', array_keys($qty))->lockForUpdate()->get()->keyBy('id');

                $total = 0;
                foreach ($qty as $id => $q) {
                    $m = $menus[$id];
                    if ($m->stok < $q) {
                        throw ValidationException::withMessages(['items' => "Stok {$m->nama_menu} tidak cukup (sisa {$m->stok})."]);
                    }
                    $total += $m->harga * $q;
                }

                $bayarNominal = (int) ($data['jumlah_bayar'] ?? 0);
                if ($data['metode'] === 'Tunai' && $bayarNominal < $total) {
                    throw ValidationException::withMessages(['jumlah_bayar' => 'Jumlah bayar kurang dari total.']);
                }

                $trx = Transaksi::create([
                    'user_id' => $request->user()->id,
                    'customer_id' => $data['customer_id'] ?? null,
                    'total' => $total,
                    'status' => 'Belum Dibayar',
                    'catatan' => $data['catatan'] ?? null,
                    'status_updated_at' => now(),
                ]);

                foreach ($qty as $id => $q) {
                    $m = $menus[$id];
                    DetailTransaksi::create([
                        'transaksi_id' => $trx->id, 'menu_id' => $m->id, 'nama_menu' => $m->nama_menu,
                        'harga' => $m->harga, 'qty' => $q, 'subtotal' => $m->harga * $q,
                    ]);
                    $m->decrement('stok', $q);
                }

                $pay = Pembayaran::create(['transaksi_id' => $trx->id, 'metode' => $data['metode'], 'status' => 'Belum Dibayar']);

                if ($data['metode'] === 'Tunai') {
                    $pay->update(['jumlah_bayar' => $bayarNominal, 'kembalian' => $bayarNominal - $total]);
                    $bayar->tandaiLunas($trx);
                } else {
                    $orderId = 'MSB-' . $trx->id . '-' . time();
                    $res = $midtrans->chargeQris($orderId, $total);
                    $pay->update([
                        'midtrans_order_id' => $orderId, 'qr_url' => $res['qr_url'],
                        'expired_at' => now()->addMinutes(config('midtrans.expiry_menit')),
                    ]);
                }
                return $trx;
            });
        } catch (\RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $trx->refresh()->load('pembayaran');
        return response()->json([
            'ok' => true,
            'id' => $trx->id,
            'kode' => $trx->kode,
            'total' => $trx->total,
            'metode' => $trx->pembayaran->metode,
            'status' => $trx->status,
            'kembalian' => $trx->pembayaran->kembalian,
            'qr_url' => $trx->pembayaran->qr_url,
            'expired_at' => optional($trx->pembayaran->expired_at)->toIso8601String(),
            'poll_url' => route('transaksi.bayar-status', $trx),
            'struk_url' => route('transaksi.struk', $trx),
        ]);
    }
}
