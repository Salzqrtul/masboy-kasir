<?php

namespace App\Http\Controllers;

use App\Models\{Customer, Loyalty, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('staff.user', ['users' => User::orderBy('id')->get()]);
    }

    private function pastikanCustomer(User $user): void
    {
        if ($user->role === 'customer' && ! $user->customer) {
            $c = Customer::create(['user_id' => $user->id, 'nama' => $user->name, 'no_member' => Customer::nomorMemberBaru()]);
            Loyalty::create(['customer_id' => $c->id, 'total_poin' => 0]);
        }
    }

    public function store(Request $request)
    {
        $d = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,kasir,customer',
        ]);
        DB::transaction(function () use ($d) {
            $this->pastikanCustomer(User::create($d));
        });
        return back()->with('ok', 'User ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $d = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:admin,kasir,customer',
        ]);
        if (empty($d['password'])) {
            unset($d['password']); // kosong = password tidak diubah
        }
        if ($user->id === auth()->id() && $d['role'] !== 'admin') {
            return back()->withErrors(['role' => 'Role akun yang sedang login tidak dapat diubah.']);
        }
        DB::transaction(function () use ($user, $d) {
            $user->update($d);
            if ($user->customer) {
                $user->customer->update(['nama' => $user->name]);
            }
            $this->pastikanCustomer($user->fresh());
        });
        return back()->with('ok', 'User diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['user' => 'Akun yang sedang login tidak dapat dihapus.']);
        }
        $user->delete();
        return back()->with('ok', 'User dihapus.');
    }
}
