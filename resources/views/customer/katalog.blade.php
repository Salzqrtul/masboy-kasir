@extends('layouts.app')
@section('title', 'Katalog Menu')
@section('content')
@include('partials.judul', ['judul' => 'Katalog Menu'])

<div class="search"><input id="qKatalog" type="text" placeholder="Cari Menu..."></div>

<div class="grid-katalog">
    @foreach ($menus as $m)
        <div class="card-katalog" data-q="{{ strtolower($m->nama_menu . ' ' . $m->deskripsi) }}">
            <div class="foto {{ $m->foto_url ? 'ada-foto' : '' }}" @if ($m->foto_url) style="background-image:url('{{ $m->foto_url }}')" @endif>@unless ($m->foto_url)FOTO MENU @endunless</div>
            <div class="isi">
                <b>{{ $m->nama_menu }}</b>
                <p>{{ $m->deskripsi }}</p>
                <div class="bawah">
                    <b>{{ \App\Support\Fmt::rp($m->harga) }}</b>
                    <span class="badge">{{ $m->stok > 0 ? 'Tersedia' : 'Habis' }}</span>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
