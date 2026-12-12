<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Loyalty, PenyesuaianPoin};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** CRUD tambah poin manual untuk customer. Tambah & lihat: admin + kasir. Ubah & hapus: admin. */
class PoinController extends Controller
{
    public function index()
    {
        return view('staff.poin', [
            'riwayat' => PenyesuaianPoin::with(['customer.loyalty', 'user'])->latest()->get(),
            'customers' => Customer::with('loyalty')->orderBy('no_member')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'no_member' => 'required|string|max:20',
            'jumlah' => 'required|integer|min:1|max:100000',
            'alasan' => 'nullable|string|max:255',
        ]);

        $customer = Customer::where('no_member', strtoupper(trim($d['no_member'])))->first();
        if (! $customer) {
            throw ValidationException::withMessages(['no_member' => 'No Member tidak ditemukan.']);
        }

        DB::transaction(function () use ($d, $customer, $request) {
            $loy = Loyalty::firstOrCreate(['customer_id' => $customer->id]);
            Loyalty::lockForUpdate()->find($loy->id)->increment('total_poin', $d['jumlah']);
            PenyesuaianPoin::create([
                'customer_id' => $customer->id, 'user_id' => $request->user()->id,
                'jumlah' => $d['jumlah'], 'alasan' => $d['alasan'] ?? null,
            ]);
        });

        return back()->with('ok', "{$d['jumlah']} poin ditambahkan ke {$customer->nama} ({$customer->no_member}).");
    }

    public function update(Request $request, PenyesuaianPoin $penyesuaian)
    {
        $d = $request->validate([
            'jumlah' => 'required|integer|min:1|max:100000',
            'alasan' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($d, $penyesuaian) {
            $loy = Loyalty::firstOrCreate(['customer_id' => $penyesuaian->customer_id]);
            $loy = Loyalty::lockForUpdate()->find($loy->id);
            $selisih = $d['jumlah'] - $penyesuaian->jumlah;
            if ($loy->total_poin + $selisih < 0) {
                throw ValidationException::withMessages(['jumlah' => 'Poin customer sudah terpakai, jumlah tidak bisa dikurangi sebanyak itu.']);
            }
            $loy->increment('total_poin', $selisih);
            $penyesuaian->update(['jumlah' => $d['jumlah'], 'alasan' => $d['alasan'] ?? null]);
        });

        return back()->with('ok', 'Tambah poin diperbarui.');
    }

    public function destroy(PenyesuaianPoin $penyesuaian)
    {
        DB::transaction(function () use ($penyesuaian) {
            $loy = Loyalty::firstOrCreate(['customer_id' => $penyesuaian->customer_id]);
            $loy = Loyalty::lockForUpdate()->find($loy->id);
            if ($loy->total_poin < $penyesuaian->jumlah) {
                throw ValidationException::withMessages(['jumlah' => 'Poin ini sudah terpakai (ditukar), jadi tidak bisa dihapus.']);
            }
            $loy->decrement('total_poin', $penyesuaian->jumlah);
            $penyesuaian->delete();
        });

        return back()->with('ok', 'Tambah poin dihapus. Poin customer dikurangi kembali.');
    }
}
