@php
    $admin = auth()->user()->role === 'admin';
    $kelas = ['Belum Dibayar' => 'b-belum', 'Lunas' => 'b-lunas', 'Diproses' => 'b-diproses', 'Siap' => 'b-siap', 'Selesai' => 'b-selesai', 'Dibatalkan' => 'b-dibatalkan'];
@endphp
<div class="tbl-wrap">
<table class="tbl">
    <thead>
        <tr><th>ID</th><th>Tanggal</th><th>Kasir</th><th>Customer</th><th>Total</th><th>Metode</th><th>Status</th><th>Aksi</th></tr>
    </thead>
    <tbody>
    @forelse ($transaksis as $t)
        @php
            $json = [
                'kode' => $t->kode,
                'tanggal' => \App\Support\Fmt::waktu($t->created_at),
                'kasir' => optional($t->kasir)->name ?? '-',
                'customer' => optional($t->customer)->nama ?? 'Umum',
                'metode' => optional($t->pembayaran)->metode ?? '-',
                'status' => $t->status,
                'total' => \App\Support\Fmt::rp($t->total),
                'catatan_status' => $t->catatan_status,
                'struk' => route('transaksi.struk', $t),
                'opsi' => array_merge([$t->status], $t->statusBerikutnya()),
                'items' => $t->details->map(fn ($d) => ['label' => $d->qty . 'x ' . $d->nama_menu, 'subtotal' => \App\Support\Fmt::rp($d->subtotal)])->values(),
            ];
        @endphp
        <tr>
            <td>{{ $t->kode }}</td>
            <td>{{ \App\Support\Fmt::waktu($t->created_at) }}</td>
            <td>{{ optional($t->kasir)->name ?? '-' }}</td>
            <td>{{ optional($t->customer)->nama ?? 'Umum' }}</td>
            <td>{{ \App\Support\Fmt::rp($t->total) }}</td>
            <td>{{ optional($t->pembayaran)->metode ?? '-' }}</td>
            <td><span class="badge {{ $kelas[$t->status] ?? '' }}">{{ $t->status }}</span></td>
            <td class="aksi">
                <button type="button" class="btn-xs btn-kuning" data-modal="m-detail" data-json="{{ json_encode($json) }}">Detail</button>
                @if (count($t->statusBerikutnya()))
                    <button type="button" class="btn-xs btn-kuning2" data-modal="m-status"
                            data-action="{{ route('transaksi.status', $t) }}" data-method="PUT" data-json="{{ json_encode($json) }}">Status</button>
                @endif
                @if ($admin)
                    <button type="button" class="btn-xs btn-merah" data-modal="m-hapus"
                            data-action="{{ route('transaksi.destroy', $t) }}" data-method="DELETE"
                            data-title="Hapus Transaksi?"
                            data-pesan="Transaksi {{ $t->kode }} ({{ \App\Support\Fmt::rp($t->total) }}) akan dihapus permanen dari riwayat.">Hapus</button>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="8" class="muted">Belum ada transaksi.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<a class="btn" href="{{ route('kasir.index') }}">+ Transaksi Baru</a>

{{-- Modal Detail --}}
<div class="modal" id="m-detail">
    <div class="modal-box">
        <h3>Detail <span data-f="kode"></span></h3>
        <dl class="kv">
            <dt>ID</dt><dd data-f="kode"></dd>
            <dt>Tanggal</dt><dd data-f="tanggal"></dd>
            <dt>Kasir</dt><dd data-f="kasir"></dd>
            <dt>Customer</dt><dd data-f="customer"></dd>
            <dt>Metode</dt><dd data-f="metode"></dd>
            <dt>Status</dt><dd data-f="status"></dd>
        </dl>
        <div class="items" data-items></div>
        <div class="row" style="margin-top:10px;font-weight:800"><span>TOTAL</span><span data-f="total"></span></div>
        <div class="modal-actions">
            <a class="btn btn-line" data-href="struk" target="_blank" href="#">Struk</a>
            <button type="button" class="btn" data-close>Tutup</button>
        </div>
    </div>
</div>

{{-- Modal Ubah Status --}}
<div class="modal" id="m-status">
    <div class="modal-box">
        <h3>Ubah Status <span data-f="kode"></span></h3>
        <form method="POST" action="#">
            @csrf
            <label class="lbl">Status</label>
            <select class="inp" name="status" data-opsi></select>
            <label class="lbl">Catatan (opsional)</label>
            <textarea class="inp" name="catatan_status" maxlength="255"></textarea>
            <div class="modal-actions">
                <button type="button" class="btn btn-line" data-close>Batal</button>
                <button type="submit" class="btn">Simpan</button>
            </div>
        </form>
    </div>
</div>

@include('partials.modal_hapus')
