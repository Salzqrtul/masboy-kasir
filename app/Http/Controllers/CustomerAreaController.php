<?php

namespace App\Http\Controllers;

use App\Models\{Menu, Reward};

class CustomerAreaController extends Controller
{
    public function poin()
    {
        $customer = auth()->user()->customer()->with('loyalty')->first();
        return view('customer.poin', [
            'customer' => $customer,
            'rewards' => Reward::orderBy('poin_dibutuhkan', 'desc')->get(),
        ]);
    }

    public function katalog()
    {
        return view('customer.katalog', ['menus' => Menu::orderBy('id')->get()]);
    }
}
