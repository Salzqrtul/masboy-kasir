<?php

namespace App\Services;

use App\Models\{Loyalty, Menu, Transaksi};
use Illuminate\Support\Facades\DB;

class PembayaranService
{
    /** Menandai pembayaran lunas, mengubah status transaksi, dan menambah poin loyalty (sekali saja). */
    public function tandaiLunas(Transaksi $trx): void
    {
        DB::transaction(function () use ($trx) {
            $trx = Transaksi::with('pembayaran')->lockForUpdate()->find($trx->id);
            $p = $trx->pembayaran;
            if (! $p || $p->status === 'Lunas' || $trx->status === 'Dibatalkan') {
                return;
            }
            $p->update(['status' => 'Lunas', 'paid_at' => now()]);
            if ($trx->status === 'Belum Dibayar') {
                $trx->update(['status' => 'Lunas', 'status_updated_at' => now()]);
            }
            $this->beriPoin($trx);
        });
    }

    public function beriPoin(Transaksi $trx): void
    {
        if (! $trx->customer_id || $trx->poin_diberikan > 0) {
            return;
        }
        $poin = intdiv((int) $trx->total, max(1, config('masboy.rupiah_per_poin')));
        if ($poin < 1) {
            return;
        }
        $loy = Loyalty::firstOrCreate(['customer_id' => $trx->customer_id]);
        $loy->increment('total_poin', $poin);
        $trx->update(['poin_diberikan' => $poin]);
    }

    private function tarikPoin(Transaksi $trx): void
    {
        if ($trx->customer_id && $trx->poin_diberikan > 0) {
            $loy = Loyalty::where('customer_id', $trx->customer_id)->first();
            if ($loy) {
                $loy->update(['total_poin' => max(0, $loy->total_poin - $trx->poin_diberikan)]);
            }
            $trx->update(['poin_diberikan' => 0]);
        }
    }

    private function kembalikanStok(Transaksi $trx): void
    {
        foreach ($trx->details as $d) {
            if ($d->menu_id) {
                Menu::where('id', $d->menu_id)->increment('stok', $d->qty);
            }
        }
    }

    /** Membatalkan transaksi: stok dikembalikan, poin ditarik, pembayaran diberi status baru. */
    public function batalkan(Transaksi $trx, ?string $statusPembayaran = null, ?string $catatan = null): void
    {
        DB::transaction(function () use ($trx, $statusPembayaran, $catatan) {
            $trx = Transaksi::with(['details', 'pembayaran'])->lockForUpdate()->find($trx->id);
            if ($trx->status === 'Dibatalkan') {
                return;
            }
            $this->kembalikanStok($trx);
            $this->tarikPoin($trx);
            $trx->update([
                'status' => 'Dibatalkan', 'status_updated_at' => now(),
                'catatan_status' => $catatan ?? $trx->catatan_status,
            ]);
            if ($trx->pembayaran) {
                $trx->pembayaran->update(['status' => $statusPembayaran ?? 'Dibatalkan']);
            }
        });
    }

    /** Menghapus transaksi dari riwayat (stok dan poin dipulihkan bila belum dibatalkan). */
    public function hapus(Transaksi $trx): void
    {
        DB::transaction(function () use ($trx) {
            $trx = Transaksi::with('details')->lockForUpdate()->find($trx->id);
            if ($trx->status !== 'Dibatalkan') {
                $this->kembalikanStok($trx);
                $this->tarikPoin($trx);
            }
            $trx->delete();
        });
    }

    /** Menerapkan status dari Midtrans (notifikasi webhook maupun hasil cek status). */
    public function terapkanStatusMidtrans(Transaksi $trx, array $p): void
    {
        $ts = $p['transaction_status'] ?? '';
        $fraud = $p['fraud_status'] ?? 'accept';
        if ($ts === 'settlement' || ($ts === 'capture' && $fraud === 'accept')) {
            $this->tandaiLunas($trx);
        } elseif ($ts === 'expire') {
            $this->batalkan($trx, 'Kedaluwarsa');
        } elseif (in_array($ts, ['cancel', 'deny', 'failure'], true)) {
            $this->batalkan($trx, 'Gagal');
        }
    }
}
