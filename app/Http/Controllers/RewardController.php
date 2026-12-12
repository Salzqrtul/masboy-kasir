<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Loyalty, PenukaranReward, Reward};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RewardController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_reward' => 'required|string|max:100',
            'poin_dibutuhkan' => 'required|integer|min:1',
            'stok' => 'required|integer|min:0',
        ];
    }

    public function index()
    {
        return view('staff.reward', [
            'customers' => Customer::with('loyalty')->orderBy('no_member')->get(),
            'rewards' => Reward::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Reward::create($request->validate($this->rules()));
        return back()->with('ok', 'Reward ditambahkan.');
    }

    public function update(Request $request, Reward $reward)
    {
        $reward->update($request->validate($this->rules()));
        return back()->with('ok', 'Reward diperbarui.');
    }

    public function destroy(Reward $reward)
    {
        $reward->delete();
        return back()->with('ok', 'Reward dihapus.');
    }

    /**
     * Penukaran poin customer dengan reward (dilakukan di kasir).
     * Customer bisa ditentukan lewat customer_id atau No Member.
     * Jika diminta JSON (dari halaman Kasir), balasannya JSON.
     */
    public function tukar(Request $request)
    {
        $d = $request->validate([
            'customer_id' => 'nullable|integer|exists:customers,id',
            'no_member'   => 'nullable|string|max:20',
            'reward_id'   => 'required|integer|exists:rewards,id',
        ]);

        $customer = ! empty($d['customer_id'])
            ? Customer::find($d['customer_id'])
            : Customer::where('no_member', strtoupper(trim($d['no_member'] ?? '')))->first();
        if (! $customer) {
            throw ValidationException::withMessages(['no_member' => 'No Member tidak ditemukan.']);
        }

        $hasil = DB::transaction(function () use ($d, $customer) {
            $reward = Reward::lockForUpdate()->findOrFail($d['reward_id']);
            $loy = Loyalty::firstOrCreate(['customer_id' => $customer->id]);
            $loy = Loyalty::lockForUpdate()->find($loy->id);

            if ($reward->stok < 1) {
                throw ValidationException::withMessages(['reward_id' => 'Stok reward habis.']);
            }
            if ($loy->total_poin < $reward->poin_dibutuhkan) {
                throw ValidationException::withMessages(['customer_id' => 'Poin customer tidak cukup untuk reward ini.']);
            }
            $loy->decrement('total_poin', $reward->poin_dibutuhkan);
            $reward->decrement('stok');
            PenukaranReward::create([
                'loyalty_id' => $loy->id, 'reward_id' => $reward->id, 'nama_reward' => $reward->nama_reward,
                'poin_digunakan' => $reward->poin_dibutuhkan, 'status' => 'Berhasil',
            ]);
            return ['poin' => (int) $loy->fresh()->total_poin, 'stok' => (int) $reward->fresh()->stok, 'nama_reward' => $reward->nama_reward];
        });

        $pesan = "Penukaran {$hasil['nama_reward']} untuk {$customer->nama} berhasil. Sisa poin {$hasil['poin']}.";
        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'message' => $pesan] + $hasil);
        }
        return back()->with('ok', $pesan);
    }
}
