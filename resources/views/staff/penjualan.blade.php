@extends('layouts.app')
@section('title', 'Penjualan')
@section('content')
<div class="date">{{ \App\Support\Fmt::tanggal() }}</div>
<h1 class="judul judul-poppins" style="margin-bottom:6px">Penjualan {{ $periode === 'bulan' ? 'Bulan' : 'Hari' }} Ini!</h1>
<div class="uang"><small>Rp</small> {{ number_format($total, 0, ',', '.') }}</div>

<div style="display:flex;gap:8px;margin-bottom:12px" class="no-print">
    @if ($periode === 'bulan')
        <a class="btn btn-line btn-xs" href="{{ route('penjualan.index') }}">Lihat hari ini</a>
    @else
        <a class="btn btn-line btn-xs" href="{{ route('penjualan.index', ['periode' => 'bulan']) }}">Lihat bulan ini</a>
    @endif
    <a class="btn btn-line btn-xs" href="{{ route('penjualan.export', ['periode' => $periode]) }}">Ekspor CSV</a>
</div>

@include('partials.tabel_transaksi', ['transaksis' => $transaksis])
@endsection
