@extends('layouts.app')
@section('title', 'Kelola Customer')
@section('content')
@include('partials.judul', ['judul' => 'Kelola Customer'])

<div class="bar">
    <div class="search"><input type="text" placeholder="Cari Customer..." data-filter="#tbl"></div>
    <button type="button" class="btn" data-modal="m-customer" data-action="{{ route('customers.store') }}" data-title="Tambah Customer" data-btn="Simpan"
            data-json="{{ json_encode(['no_member' => $nextMember, 'total_poin' => 0]) }}">+ Tambah</button>
</div>

<div class="tbl-wrap">
<table class="tbl" id="tbl">
    <thead><tr><th>#</th><th>Nama</th><th>No Telepon</th><th>No Member</th><th>Total Poin</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($customers as $c)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $c->nama }}</td>
            <td>{{ $c->no_telepon }}</td>
            <td>{{ $c->no_member }}</td>
            <td>{{ $c->poin }}</td>
            <td class="aksi">
                <button type="button" class="btn-xs" data-modal="m-customer" data-action="{{ route('customers.update', $c) }}" data-method="PUT"
                        data-title="Edit Customer" data-btn="Simpan Perubahan"
                        data-json="{{ json_encode(['nama' => $c->nama, 'no_telepon' => $c->no_telepon, 'no_member' => $c->no_member, 'total_poin' => $c->poin]) }}">Edit</button>
                <button type="button" class="btn-xs" data-modal="m-hapus" data-action="{{ route('customers.destroy', $c) }}" data-method="DELETE"
                        data-title="Hapus Customer?"
                        data-pesan="Customer {{ $c->nama }} akan dihapus permanen. Sisa {{ $c->poin }} poin ikut hilang dan tidak bisa dikembalikan.">Hapus</button>
            </td>
        </tr>
    @empty
        <tr><td colspan="6" class="muted">Belum ada customer.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

<div class="modal" id="m-customer">
    <div class="modal-box">
        <h3 data-judul>Tambah Customer</h3>
        <form method="POST" action="#">
            @csrf
            <label class="lbl">Nama</label>
            <input class="inp" name="nama" maxlength="100" required>
            <label class="lbl">No Telepon</label>
            <input class="inp" name="no_telepon" maxlength="20">
            <label class="lbl">No Member</label>
            <input class="inp" name="no_member" maxlength="20" required>
            <label class="lbl">Total Poin</label>
            <input class="inp" type="number" name="total_poin" min="0" value="0">
            <div class="modal-actions">
                <button type="button" class="btn btn-line" data-close>Batal</button>
                <button type="submit" class="btn" data-btn>Simpan</button>
            </div>
        </form>
    </div>
</div>
@include('partials.modal_hapus')
@endsection
