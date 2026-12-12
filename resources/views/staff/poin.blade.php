@extends('layouts.app')
@section('title', 'Tambah Poin')
@section('content')
@php $admin = auth()->user()->role === 'admin'; @endphp
@include('partials.judul', ['judul' => 'Tambah Poin Customer'])

<div class="bar">
    <div class="search"><input type="text" placeholder="Cari No Member / nama / alasan..." data-filter="#tblPoin"></div>
    <button type="button" class="btn" data-modal="m-poin">+ Tambah Poin</button>
</div>

<div class="tbl-wrap">
<table class="tbl" id="tblPoin">
    <thead><tr><th>#</th><th>Tanggal</th><th>No Member</th><th>Nama</th><th>Poin</th><th>Alasan</th><th>Oleh</th><th>Total Sekarang</th>@if ($admin)<th>Aksi</th>@endif</tr></thead>
    <tbody>
    @forelse ($riwayat as $p)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $p->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $p->customer->no_member }}</td>
            <td>{{ $p->customer->nama }}</td>
            <td><b>+{{ $p->jumlah }}</b></td>
            <td>{{ $p->alasan ?: '-' }}</td>
            <td>{{ $p->user->name ?? '-' }}</td>
            <td>{{ $p->customer->poin }}</td>
            @if ($admin)
            <td class="aksi">
                <button type="button" class="btn-xs" data-modal="m-poin-edit" data-action="{{ route('poin.update', $p) }}" data-method="PUT"
                        data-json="{{ json_encode(['jumlah' => $p->jumlah, 'alasan' => $p->alasan, 'member' => $p->customer->no_member . ' · ' . $p->customer->nama]) }}">Edit</button>
                <button type="button" class="btn-xs" data-modal="m-hapus" data-action="{{ route('poin.destroy', $p) }}" data-method="DELETE"
                        data-title="Hapus tambah poin?" data-pesan="{{ $p->jumlah }} poin untuk {{ $p->customer->nama }} akan dikurangi kembali dari total poinnya.">Hapus</button>
            </td>
            @endif
        </tr>
    @empty
        <tr><td colspan="9" class="muted">Belum ada penambahan poin manual.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<p class="catatan">Halaman ini untuk poin manual (bonus, koreksi, dsb). Poin dari transaksi bertambah otomatis di Kasir.</p>

<div class="modal" id="m-poin">
    <div class="modal-box">
        <h3>Tambah Poin</h3>
        <form method="POST" action="{{ route('poin.store') }}">
            @csrf
            <label class="lbl">No Member</label>
            <input class="inp" name="no_member" list="dlMember" maxlength="20" placeholder="mis. M001" autocomplete="off" required>
            <datalist id="dlMember">
                @foreach ($customers as $c)<option value="{{ $c->no_member }}">{{ $c->nama }} ({{ $c->poin }} poin)</option>@endforeach
            </datalist>
            <label class="lbl">Jumlah Poin</label>
            <input class="inp" type="number" name="jumlah" min="1" max="100000" required>
            <label class="lbl">Alasan (opsional)</label>
            <input class="inp" name="alasan" maxlength="255" placeholder="mis. bonus ulang tahun">
            <div class="modal-actions">
                <button type="button" class="btn btn-line" data-close>Batal</button>
                <button type="submit" class="btn">Simpan</button>
            </div>
        </form>
    </div>
</div>

@if ($admin)
<div class="modal" id="m-poin-edit">
    <div class="modal-box">
        <h3>Edit Tambah Poin</h3>
        <p data-f="member"></p>
        <form method="POST" action="#">
            @csrf
            <label class="lbl">Jumlah Poin</label>
            <input class="inp" type="number" name="jumlah" min="1" max="100000" required>
            <label class="lbl">Alasan (opsional)</label>
            <input class="inp" name="alasan" maxlength="255">
            <div class="modal-actions">
                <button type="button" class="btn btn-line" data-close>Batal</button>
                <button type="submit" class="btn">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@include('partials.modal_hapus')
@endif
@endsection
