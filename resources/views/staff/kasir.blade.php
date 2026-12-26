@extends('layouts.app')
@section('title', 'Kasir')
@section('content')
@include('partials.judul', ['judul' => 'Kasir'])

<div class="kasir">
    <div>
        <div class="search">
            <input id="q" type="text" placeholder="Cari menu...">
            <select id="label">
                <option value="">Labels</option>
                <option value="fav">Favorit</option>
                <option value="low">Stok menipis</option>
            </select>
        </div>

        <div class="grid-menu">
            @foreach ($menus as $m)
                <div class="card-menu f-item {{ $m->stok < 1 ? 'habis' : '' }}" data-id="{{ $m->id }}"
                     data-nama="{{ $m->nama_menu }}" data-harga="{{ $m->harga }}" data-stok="{{ $m->stok }}"
                     data-q="{{ strtolower($m->nama_menu) }}" data-low="{{ $m->stok < config('masboy.stok_menipis') ? 1 : 0 }}">
                    @include('partials.foto', ['m' => $m])
                    <button type="button" class="heart" aria-label="Favorit">♡</button>
                    <b>{{ $m->nama_menu }}</b>
                    <div>{{ \App\Support\Fmt::rp($m->harga) }}</div>
                    <small>Stok {{ $m->stok }}</small>
                </div>
            @endforeach
        </div>
    </div>

    <aside class="panel">
        <div class="panel-head"><span>Pesanan</span><span id="jml">0 item</span></div>
        <div id="cart"><p class="muted" id="kosong">Belum ada item</p></div>

        <label class="lbl" for="catatan">Catatan</label>
        <input class="inp" id="catatan" type="text" maxlength="255" placeholder="mis. tanpa kacang">

        <label class="lbl" for="noMember">No Member (opsional)</label>
        <div class="member-row">
            <input class="inp" id="noMember" type="text" maxlength="20" placeholder="mis. M001" autocomplete="off">
            <button type="button" class="btn btn-line" id="btnCek">Cek</button>
        </div>
        <div class="member-info" id="memberInfo" hidden></div>

        <label class="lbl" for="customer">atau pilih customer</label>
        <select class="inp" id="customer">
            <option value="">Umum</option>
            @foreach ($customers as $c)<option value="{{ $c->id }}">{{ $c->nama }} ({{ $c->no_member }})</option>@endforeach
        </select>

        <div class="row total"><span>TOTAL</span><span id="total">Rp 0</span></div>

        <label class="lbl" for="metode">Metode Pembayaran</label>
        <select class="inp" id="metode"><option>Tunai</option><option>QRIS</option></select>

        <div id="boxTunai">
            <label class="lbl" for="bayar">Jumlah Bayar</label>
            <input class="inp" id="bayar" type="number" min="0" inputmode="numeric">
            <div class="row" style="margin:8px 0 12px"><span>Kembalian</span><b id="kembalian">Rp 0</b></div>
        </div>

        <button type="button" class="btn btn-block" id="btnBayar" style="margin-top:10px">Bayar &amp; Simpan ›</button>
        <div class="err" id="err"></div>
    </aside>
</div>

{{-- Modal: pembayaran QRIS --}}
<div class="modal" id="m-qris" data-lock="1">
    <div class="modal-box" style="text-align:center">
        <h3>Bayar dengan QRIS</h3>
        <p><span id="qKode"></span> · <b id="qTotal"></b></p>
        <img id="qImg" class="qr" alt="QRIS">
        <p id="qStatus">Menunggu pembayaran…</p>
        <p>Berlaku <b id="qSisa">15:00</b></p>
        <div class="modal-actions" style="justify-content:center">
            <button type="button" class="btn btn-line" id="qTutup">Tutup (pantau di Riwayat)</button>
        </div>
    </div>
</div>

{{-- Modal: transaksi berhasil --}}
<div class="modal" id="m-sukses" data-lock="1">
    <div class="modal-box" style="text-align:center">
        <h3>Transaksi berhasil</h3>
        <p><span id="sKode"></span> · <b id="sTotal"></b></p>
        <p id="sKembali" style="margin-top:6px"></p>
        <div class="modal-actions" style="justify-content:center">
            <a class="btn btn-line" id="sStruk" target="_blank" href="#">Cetak struk</a>
            <button type="button" class="btn" id="sBaru">Transaksi baru</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const $ = s => document.querySelector(s);
    const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    const MEMBERS = @json($memberData);
    const REWARDS = @json($rewardData);
    const URL_TUKAR = @json(route('rewards.tukar'));
    const CSRF = document.querySelector('meta[name=csrf-token]').content;
    let member = null, pesanMember = '', pesanError = false;
    const cart = {};            // id -> {id, nama, harga, stok, qty}
    const cards = {};
    document.querySelectorAll('.card-menu').forEach(c => {
        cards[c.dataset.id] = { id: c.dataset.id, nama: c.dataset.nama, harga: +c.dataset.harga, stok: +c.dataset.stok };
        c.addEventListener('click', e => { if (e.target.closest('.heart')) return; tambah(c.dataset.id); });
    });

    function tambah(id) {
        const m = cards[id]; if (!m || m.stok < 1) return;
        const it = cart[id] || (cart[id] = { ...m, qty: 0 });
        if (it.qty < m.stok) it.qty++;
        render();
    }
    function ubah(id, d) {
        const it = cart[id]; if (!it) return;
        it.qty = Math.min(it.stok, it.qty + d);
        if (it.qty < 1) delete cart[id];
        render();
    }
    function total() { return Object.values(cart).reduce((a, i) => a + i.harga * i.qty, 0); }

    function render() {
        const box = $('#cart'); box.innerHTML = '';
        const items = Object.values(cart);
        if (!items.length) { const p = document.createElement('p'); p.className = 'muted'; p.textContent = 'Belum ada item'; box.appendChild(p); }
        items.forEach(i => {
            const r = document.createElement('div'); r.className = 'cart-row';
            const nm = document.createElement('div'); nm.className = 'nm';
            const b = document.createElement('b'); b.textContent = i.nama;
            const s = document.createElement('small'); s.textContent = rp(i.harga) + ' × ' + i.qty + ' = ' + rp(i.harga * i.qty);
            nm.append(b, s);
            const q = document.createElement('div'); q.className = 'qty';
            const min = document.createElement('button'); min.type = 'button'; min.textContent = '−'; min.onclick = () => ubah(i.id, -1);
            const n = document.createElement('span'); n.textContent = i.qty;
            const pl = document.createElement('button'); pl.type = 'button'; pl.textContent = '+'; pl.onclick = () => ubah(i.id, 1);
            q.append(min, n, pl);
            r.append(nm, q); box.appendChild(r);
        });
        $('#jml').textContent = items.reduce((a, i) => a + i.qty, 0) + ' item';
        $('#total').textContent = rp(total());
        hitungKembali();
    }
    function hitungKembali() {
        const k = (+$('#bayar').value || 0) - total();
        $('#kembalian').textContent = rp(Math.max(0, k));
    }
    $('#bayar').addEventListener('input', hitungKembali);
    $('#metode').addEventListener('change', () => {
        $('#boxTunai').style.display = $('#metode').value === 'Tunai' ? '' : 'none';
    });

    function tampilError(msg) { $('#err').textContent = msg || ''; }

    $('#btnBayar').addEventListener('click', async () => {
        tampilError('');
        const items = Object.values(cart).map(i => ({ menu_id: i.id, qty: i.qty }));
        if (!items.length) return tampilError('Belum ada item pesanan.');
        const metode = $('#metode').value;
        if (metode === 'Tunai' && (+$('#bayar').value || 0) < total()) return tampilError('Jumlah bayar kurang dari total.');

        const btn = $('#btnBayar'); btn.disabled = true; btn.textContent = 'Memproses…';
        try {
            const res = await fetch(@json(route('kasir.store')), {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json',
                           'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content },
                body: JSON.stringify({
                    items, metode,
                    catatan: $('#catatan').value || null,
                    customer_id: $('#customer').value || null,
                    jumlah_bayar: metode === 'Tunai' ? (+$('#bayar').value || 0) : null,
                }),
            });
            const j = await res.json();
            if (!res.ok) {
                const first = j.errors ? Object.values(j.errors)[0][0] : j.message;
                return tampilError(first || 'Transaksi gagal disimpan.');
            }
            if (j.metode === 'QRIS') bukaQris(j); else sukses(j);
        } catch (e) {
            tampilError('Tidak dapat terhubung ke server.');
        } finally {
            btn.disabled = false; btn.textContent = 'Bayar & Simpan ›';
        }
    });

    function sukses(j) {
        $('#m-qris').classList.remove('open');
        $('#sKode').textContent = j.kode; $('#sTotal').textContent = rp(j.total);
        $('#sKembali').textContent = j.metode === 'Tunai' ? 'Kembalian: ' + rp(j.kembalian) : 'Pembayaran QRIS diterima.';
        $('#sStruk').href = j.struk_url;
        $('#m-sukses').classList.add('open');
    }
    $('#sBaru').addEventListener('click', () => location.href = @json(route('kasir.index')));

    let timer = null, hitung = null;
    function bukaQris(j) {
        $('#qKode').textContent = j.kode; $('#qTotal').textContent = rp(j.total);
        $('#qImg').src = j.qr_url; $('#qStatus').textContent = 'Menunggu pembayaran…';
        $('#m-qris').classList.add('open');
        const akhir = j.expired_at ? new Date(j.expired_at).getTime() : Date.now() + 15 * 60000;
        const stop = () => { clearInterval(timer); clearInterval(hitung); };
        hitung = setInterval(() => {
            const s = Math.max(0, Math.floor((akhir - Date.now()) / 1000));
            $('#qSisa').textContent = String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');
        }, 1000);
        timer = setInterval(async () => {
            try {
                const r = await fetch(j.poll_url, { headers: { 'Accept': 'application/json' } });
                const d = await r.json();
                if (d.pembayaran === 'Lunas') { stop(); sukses(j); }
                else if (d.pembayaran === 'Kedaluwarsa' || d.pembayaran === 'Gagal') {
                    stop(); $('#qStatus').textContent = 'Pembayaran ' + d.pembayaran.toLowerCase() + '. Pesanan dibatalkan.';
                }
            } catch (e) {}
        }, 3000);
        $('#qTutup').onclick = () => { stop(); location.href = @json(route('kasir.index')); };
    }

    /* ---------- No Member & penukaran reward ---------- */
    function setMember(m, pesan, err) {
        member = m; pesanMember = pesan || ''; pesanError = !!err;
        $('#customer').value = m ? m.id : '';
        tampilMember();
    }
    function cariMember() {
        const no = $('#noMember').value.trim().toUpperCase();
        if (!no) return setMember(null);
        const m = MEMBERS.find(x => x.no.toUpperCase() === no);
        if (!m) return setMember(null, 'No Member ' + no + ' tidak ditemukan.', true);
        setMember(m);
    }
    $('#btnCek').addEventListener('click', cariMember);
    $('#noMember').addEventListener('keydown', e => { if (e.key === 'Enter') { e.preventDefault(); cariMember(); } });
    $('#customer').addEventListener('change', () => {
        const m = MEMBERS.find(x => String(x.id) === $('#customer').value) || null;
        $('#noMember').value = m ? m.no : '';
        setMember(m);
    });

    function tampilMember() {
        const box = $('#memberInfo'); box.innerHTML = '';
        if (!member && !pesanMember) { box.hidden = true; return; }
        box.hidden = false;
        if (member) {
            const h = document.createElement('div'); h.className = 'mi-head';
            const n = document.createElement('b'); n.textContent = member.nama + ' (' + member.no + ')';
            const p = document.createElement('span'); p.textContent = member.poin + ' poin';
            h.append(n, p); box.appendChild(h);
            const t = document.createElement('div'); t.className = 'mi-judul'; t.textContent = 'Tukar reward';
            box.appendChild(t);
            REWARDS.forEach(r => {
                const row = document.createElement('div'); row.className = 'mi-reward';
                const l = document.createElement('span'); l.textContent = r.nama + ' · ' + r.poin + ' poin';
                const b = document.createElement('button'); b.type = 'button'; b.className = 'btn-xs'; b.textContent = 'Tukar';
                b.disabled = member.poin < r.poin || r.stok < 1;
                b.title = r.stok < 1 ? 'Stok habis' : (member.poin < r.poin ? 'Poin kurang' : '');
                b.onclick = () => tukar(r, b);
                row.append(l, b); box.appendChild(row);
            });
            if (!REWARDS.length) { const e = document.createElement('div'); e.className = 'muted'; e.textContent = 'Belum ada reward.'; box.appendChild(e); }
        }
        if (pesanMember) {
            const m = document.createElement('div'); m.className = pesanError ? 'mi-pesan err2' : 'mi-pesan'; m.textContent = pesanMember;
            box.appendChild(m);
        }
    }
    async function tukar(r, btn) {
        if (!member || !confirm('Tukar ' + r.nama + ' (' + r.poin + ' poin) untuk ' + member.nama + '?')) return;
        btn.disabled = true;
        try {
            const res = await fetch(URL_TUKAR, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
                body: JSON.stringify({ no_member: member.no, reward_id: r.id }),
            });
            const j = await res.json();
            if (!res.ok) {
                const first = j.errors ? Object.values(j.errors)[0][0] : j.message;
                return setMember(member, first || 'Penukaran gagal.', true);
            }
            member.poin = j.poin; r.stok = j.stok;
            setMember(member, j.message, false);
        } catch (e) {
            setMember(member, 'Tidak dapat terhubung ke server.', true);
        }
    }

    // Tombol "Pesan" di Beranda: /kasir?add=ID
    const add = new URLSearchParams(location.search).get('add');
    if (add) tambah(add);
})();
</script>
@endpush
