@extends('layouts.app')
@section('title', 'Kelola Menu')
@section('content')
@include('partials.judul', ['judul' => 'Kelola Menu'])

<div class="bar">
    <div class="search"><input type="text" placeholder="Cari Menu..." data-filter="#tbl"></div>
    <button type="button" class="btn" data-modal="m-menu" data-action="{{ route('menus.store') }}" data-title="Tambah Menu" data-btn="Simpan">+ Tambah</button>
</div>

<div class="tbl-wrap">
<table class="tbl" id="tbl">
    <thead><tr><th>#</th><th>Foto</th><th>Nama Menu</th><th>Deskripsi</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr></thead>
    <tbody>
    @forelse ($menus as $m)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>@include('partials.foto', ['m' => $m, 'kelas' => 'thumb'])</td>
            <td>{{ $m->nama_menu }}</td>
            <td>{{ $m->deskripsi }}</td>
            <td>{{ \App\Support\Fmt::rp($m->harga) }}</td>
            <td>{{ $m->stok }}</td>
            <td class="aksi">
                <button type="button" class="btn-xs" data-modal="m-menu" data-action="{{ route('menus.update', $m) }}" data-method="PUT"
                        data-title="Edit Menu" data-btn="Simpan Perubahan"
                        data-json="{{ json_encode(['nama_menu' => $m->nama_menu, 'deskripsi' => $m->deskripsi, 'harga' => $m->harga, 'stok' => $m->stok, 'foto_url' => $m->foto_url]) }}">Edit</button>
                <button type="button" class="btn-xs" data-modal="m-hapus" data-action="{{ route('menus.destroy', $m) }}" data-method="DELETE"
                        data-title="Hapus data?" data-pesan="Data yang dihapus tidak bisa dikembalikan.">Hapus</button>
            </td>
        </tr>
    @empty
        <tr><td colspan="7" class="muted">Belum ada menu.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

<div class="modal" id="m-menu">
    <div class="modal-box">
        <h3 data-judul>Tambah Menu</h3>
        <form method="POST" action="#" enctype="multipart/form-data">
            @csrf
            <label class="lbl">Nama Menu</label>
            <input class="inp" name="nama_menu" maxlength="100" required>
            <label class="lbl">Deskripsi</label>
            <input class="inp" name="deskripsi" maxlength="255">
            <label class="lbl">Harga</label>
            <input class="inp" type="number" name="harga" min="0" required>
            <label class="lbl">Stok</label>
            <input class="inp" type="number" name="stok" min="0" required>
            <label class="lbl">Foto Menu (JPG/PNG/WEBP, maks. 2 MB)</label>
            <img class="foto-prev" data-foto alt="Foto saat ini" hidden>
            <input class="inp" type="file" name="foto" accept="image/jpeg,image/png,image/webp">
            <label class="cek" data-foto-cek hidden><input type="checkbox" name="hapus_foto" value="1"> Hapus foto saat ini</label>
            <div class="modal-actions">
                <button type="button" class="btn btn-line" data-close>Batal</button>
                <button type="submit" class="btn" data-btn>Simpan</button>
            </div>
        </form>
    </div>
</div>
@include('partials.modal_hapus')
@endsection
