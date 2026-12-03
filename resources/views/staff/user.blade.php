@extends('layouts.app')
@section('title', 'Kelola User')
@section('content')
@include('partials.judul', ['judul' => 'Kelola User'])

<div class="bar">
    <div class="search"><input type="text" placeholder="Cari User..." data-filter="#tbl"></div>
    <button type="button" class="btn" data-modal="m-user" data-action="{{ route('users.store') }}" data-title="Tambah User" data-btn="Simpan"
            data-json="{{ json_encode(['role' => 'kasir']) }}">+ Tambah</button>
</div>

<div class="tbl-wrap">
<table class="tbl" id="tbl">
    <thead><tr><th>#</th><th>Nama User</th><th>Email</th><th>Password</th><th>Role</th><th>Aksi</th></tr></thead>
    <tbody>
    @foreach ($users as $u)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>••••••</td>
            <td>{{ ucfirst($u->role) }}</td>
            <td class="aksi">
                <button type="button" class="btn-xs" data-modal="m-user" data-action="{{ route('users.update', $u) }}" data-method="PUT"
                        data-title="Edit User" data-btn="Simpan Perubahan" data-pwhint="Kosongkan jika tidak ingin diubah"
                        data-json="{{ json_encode(['name' => $u->name, 'email' => $u->email, 'role' => $u->role]) }}">Edit</button>
                <button type="button" class="btn-xs" data-modal="m-hapus" data-action="{{ route('users.destroy', $u) }}" data-method="DELETE"
                        data-title="Hapus User?" data-pesan="User {{ $u->name }} akan dihapus permanen dan tidak bisa login lagi.">Hapus</button>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>

<div class="modal" id="m-user">
    <div class="modal-box">
        <h3 data-judul>Tambah User</h3>
        <form method="POST" action="#">
            @csrf
            <label class="lbl">Nama User</label>
            <input class="inp" name="name" maxlength="100" required>
            <label class="lbl">Email</label>
            <input class="inp" type="email" name="email" maxlength="100" required>
            <label class="lbl">Password</label>
            <input class="inp" type="password" name="password" minlength="6" required>
            <label class="lbl">Role</label>
            <select class="inp" name="role">
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
                <option value="customer">Customer</option>
            </select>
            <div class="modal-actions">
                <button type="button" class="btn btn-line" data-close>Batal</button>
                <button type="submit" class="btn" data-btn>Simpan</button>
            </div>
        </form>
    </div>
</div>
@include('partials.modal_hapus')
@endsection
