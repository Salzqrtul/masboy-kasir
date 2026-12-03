@extends('layouts.app')
@section('title', 'Reward & Loyalty')
@section('content')
@php $admin = auth()->user()->role === 'admin'; @endphp
@include('partials.judul', ['judul' => 'Reward & Loyalty'])

<div class="panel" style="margin-bottom:22px">
    <div class="sub-judul">Poin Customer</div>
    <div class="tbl-wrap" style="margin:0">
    <table class="tbl">
        <thead><tr><th>Member</th><th>Nama</th><th>Total Poin</th></tr></thead>
        <tbody>
        @forelse ($customers as $c)
            <tr><td>{{ $c->no_member }}</td><td>{{ $c->nama }}</td><td>{{ $c->poin }}</td></tr>
        @empty
            <tr><td colspan="3" class="muted">Belum ada customer.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>

@include('partials.judul', ['judul' => 'Kelola Reward'])
<div class="bar">
    <div class="search"><input type="text" placeholder="Cari Reward..." data-filter="#tblReward"></div>
    @if ($admin)
        <button type="button" class="btn" data-modal="m-reward" data-action="{{ route('rewards.store') }}" data-title="Tambah Reward" data-btn="Simpan">+ Tambah</button>
    @endif
    <button type="button" class="btn btn-line" data-modal="m-tukar" data-action="{{ route('rewards.tukar') }}">Tukar Reward</button>
</div>

<div class="tbl-wrap">
<table class="tbl" id="tblReward">
    <thead><tr><th>#</th><th>Nama Reward</th><th>Poin Dibutuhkan</th><th>Stok</th>@if ($admin)<th>Aksi</th>@endif</tr></thead>
    <tbody>
    @forelse ($rewards as $r)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->nama_reward }}</td>
            <td>{{ $r->poin_dibutuhkan }}</td>
            <td>{{ $r->stok }}</td>
            @if ($admin)
            <td class="aksi">
                <button type="button" class="btn-xs" data-modal="m-reward" data-action="{{ route('rewards.update', $r) }}" data-method="PUT"
                        data-title="Edit Reward" data-btn="Simpan Perubahan"
                        data-json="{{ json_encode(['nama_reward' => $r->nama_reward, 'poin_dibutuhkan' => $r->poin_dibutuhkan, 'stok' => $r->stok]) }}">Edit</button>
                <button type="button" class="btn-xs" data-modal="m-hapus" data-action="{{ route('rewards.destroy', $r) }}" data-method="DELETE"
                        data-title="Hapus Reward?" data-pesan="Reward {{ $r->nama_reward }} akan dihapus permanen dan tidak bisa dikembalikan.">Hapus</button>
            </td>
            @endif
        </tr>
    @empty
        <tr><td colspan="5" class="muted">Belum ada reward.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

@if ($admin)
<div class="modal" id="m-reward">
    <div class="modal-box">
        <h3 data-judul>Tambah Reward</h3>
        <form method="POST" action="#">
            @csrf
            <label class="lbl">Nama Reward</label>
            <input class="inp" name="nama_reward" maxlength="100" required>
            <label class="lbl">Poin Dibutuhkan</label>
            <input class="inp" type="number" name="poin_dibutuhkan" min="1" required>
            <label class="lbl">Stok</label>
            <input class="inp" type="number" name="stok" min="0" required>
            <div class="modal-actions">
                <button type="button" class="btn btn-line" data-close>Batal</button>
                <button type="submit" class="btn" data-btn>Simpan</button>
            </div>
        </form>
    </div>
</div>
@include('partials.modal_hapus')
@endif

<div class="modal" id="m-tukar">
    <div class="modal-box">
        <h3>Penukaran Reward</h3>
        <form method="POST" action="{{ route('rewards.tukar') }}">
            @csrf
            <label class="lbl">Customer</label>
            <select class="inp" name="customer_id" required>
                @foreach ($customers as $c)<option value="{{ $c->id }}">{{ $c->nama }} ({{ $c->poin }} poin)</option>@endforeach
            </select>
            <label class="lbl">Reward</label>
            <select class="inp" name="reward_id" required>
                @foreach ($rewards as $r)<option value="{{ $r->id }}">{{ $r->nama_reward }} - {{ $r->poin_dibutuhkan }} poin</option>@endforeach
            </select>
            <div class="modal-actions">
                <button type="button" class="btn btn-line" data-close>Batal</button>
                <button type="submit" class="btn">Tukar</button>
            </div>
        </form>
    </div>
</div>
@endsection
