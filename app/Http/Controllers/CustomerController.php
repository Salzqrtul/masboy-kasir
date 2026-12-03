<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Loyalty};
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index()
    {
        return view('staff.customer', [
            'customers' => Customer::with('loyalty')->orderBy('id')->get(),
            'nextMember' => Customer::nomorMemberBaru(),
        ]);
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => 'nullable|string|max:20',
            'no_member' => 'required|string|max:20|unique:customers,no_member',
            'total_poin' => 'nullable|integer|min:0',
        ]);
        DB::transaction(function () use ($d) {
            $c = Customer::create(Arr::only($d, ['nama', 'no_telepon', 'no_member']));
            Loyalty::create(['customer_id' => $c->id, 'total_poin' => $d['total_poin'] ?? 0]);
        });
        return back()->with('ok', 'Customer ditambahkan.');
    }

    public function update(Request $request, Customer $customer)
    {
        $d = $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => 'nullable|string|max:20',
            'no_member' => ['required', 'string', 'max:20', Rule::unique('customers', 'no_member')->ignore($customer->id)],
            'total_poin' => 'nullable|integer|min:0',
        ]);
        DB::transaction(function () use ($d, $customer) {
            $customer->update(Arr::only($d, ['nama', 'no_telepon', 'no_member']));
            Loyalty::updateOrCreate(['customer_id' => $customer->id], ['total_poin' => $d['total_poin'] ?? 0]);
        });
        return back()->with('ok', 'Customer diperbarui.');
    }

    public function destroy(Customer $customer)
    {
        // Akun login customer (jika ada) ikut dihapus; data customer terhapus lewat cascade.
        if ($customer->user) {
            $customer->user->delete();
        } else {
            $customer->delete();
        }
        return back()->with('ok', 'Customer dihapus.');
    }
}
