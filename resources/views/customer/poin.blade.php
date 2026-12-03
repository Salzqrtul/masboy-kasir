@extends('layouts.app')
@section('title', 'Poin Saya')
@section('content')
@include('partials.judul', ['judul' => 'Poin Saya'])

@if (! $customer)
    <p class="muted">Akun Anda belum terhubung dengan data member. Hubungi kasir.</p>
@else
    <div class="kartu">
        <div>
            <div class="sub-judul">Kartu Member</div>
            <div class="k-grid">
                <div><div class="k-label">Nama</div>{{ $customer->nama }}</div>
                <div><div class="k-label">No Member</div>{{ $customer->no_member }}</div>
                <div><div class="k-label">No Telepon</div>{{ $customer->no_telepon ?: '-' }}</div>
            </div>
        </div>
        <div style="text-align:right">
            <div class="k-label">Total Poin</div>
            <div class="poin">{{ $customer->poin }}</div>
        </div>
    </div>

    <div class="sub-judul">Reward yang bisa ditukar</div>
    <div class="tbl-wrap" style="margin-bottom:8px">
    <table class="tbl">
        <thead><tr><th>Nama Reward</th><th>Poin Dibutuhkan</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($rewards as $r)
            @php
                $status = $r->stok < 1 ? 'Habis' : ($customer->poin >= $r->poin_dibutuhkan ? 'Bisa ditukar' : 'Poin kurang');
            @endphp
            <tr>
                <td>{{ $r->nama_reward }}</td>
                <td>{{ $r->poin_dibutuhkan }}</td>
                <td><span class="badge">{{ $status }}</span></td>
            </tr>
        @empty
            <tr><td colspan="3" class="muted">Belum ada reward.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
    <p class="catatan">Tukarkan poin di kasir dengan menyebutkan No Member kamu.</p>
@endif
@endsection
