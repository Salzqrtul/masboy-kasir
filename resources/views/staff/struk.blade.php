<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk {{ $t->kode }}</title>
    <style>
        body{font-family:'Courier New',monospace;font-size:13px;max-width:300px;margin:16px auto;color:#000}
        h2,p{margin:0;text-align:center}
        hr{border:0;border-top:1px dashed #000;margin:8px 0}
        .r{display:flex;justify-content:space-between;gap:8px}
        button{margin-top:14px;width:100%;padding:8px;font:inherit;cursor:pointer}
        @media print{button{display:none}}
    </style>
</head>
<body>
    <h2>MARTABAK MINI MASBOY</h2>
    <p>{{ $t->kode }} · {{ \App\Support\Fmt::waktu($t->created_at) }}</p>
    <hr>
    <div class="r"><span>Kasir</span><span>{{ optional($t->kasir)->name ?? '-' }}</span></div>
    <div class="r"><span>Customer</span><span>{{ optional($t->customer)->nama ?? 'Umum' }}</span></div>
    <hr>
    @foreach ($t->details as $d)
        <div>{{ $d->nama_menu }}</div>
        <div class="r"><span>{{ $d->qty }} x {{ \App\Support\Fmt::rp($d->harga) }}</span><span>{{ \App\Support\Fmt::rp($d->subtotal) }}</span></div>
    @endforeach
    <hr>
    <div class="r"><b>TOTAL</b><b>{{ \App\Support\Fmt::rp($t->total) }}</b></div>
    <div class="r"><span>Metode</span><span>{{ optional($t->pembayaran)->metode }}</span></div>
    @if (optional($t->pembayaran)->metode === 'Tunai')
        <div class="r"><span>Bayar</span><span>{{ \App\Support\Fmt::rp($t->pembayaran->jumlah_bayar) }}</span></div>
        <div class="r"><span>Kembalian</span><span>{{ \App\Support\Fmt::rp($t->pembayaran->kembalian) }}</span></div>
    @endif
    <div class="r"><span>Status</span><span>{{ $t->status }}</span></div>
    @if ($t->catatan)<hr><div>Catatan: {{ $t->catatan }}</div>@endif
    <hr>
    <p>Terima kasih!</p>
    <button onclick="window.print()">Cetak</button>
</body>
</html>
