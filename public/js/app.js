(function () {
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));

  /* ---------- Modal ---------- */
  window.openModal = id => { const m = document.getElementById(id); if (m) m.classList.add('open'); };
  window.closeModal = el => { const m = el.closest ? el.closest('.modal') : el; if (m) m.classList.remove('open'); };

  document.addEventListener('click', e => {
    const t = e.target.closest('[data-modal]');
    if (t) {
      e.preventDefault();
      const m = document.getElementById(t.dataset.modal);
      if (!m) return;
      const j = t.dataset.json ? JSON.parse(t.dataset.json) : {};
      const f = $('form', m);
      if (f) {
        f.reset();
        if (t.dataset.action) f.action = t.dataset.action;
        let mi = $('input[name=_method]', f);
        if (t.dataset.method) {
          if (!mi) { mi = document.createElement('input'); mi.type = 'hidden'; mi.name = '_method'; mi.dataset.dyn = '1'; f.appendChild(mi); }
          mi.value = t.dataset.method;
        } else if (mi && mi.dataset.dyn) { mi.remove(); }
        Object.entries(j).forEach(([k, v]) => { const el = f.querySelector('[name="' + k + '"]'); if (el && typeof v !== 'object') el.value = v ?? ''; });
        const pw = $('input[name=password]', f);
        if (pw) { pw.required = !t.dataset.pwhint; pw.placeholder = t.dataset.pwhint || ''; }
      }
      $$('[data-judul]', m).forEach(h => { if (t.dataset.title) h.textContent = t.dataset.title; });
      $$('[data-pesan]', m).forEach(p => { if (t.dataset.pesan) p.textContent = t.dataset.pesan; });
      $$('[data-btn]', m).forEach(b => { if (t.dataset.btn) b.textContent = t.dataset.btn; });
      $$('[data-f]', m).forEach(el => { el.textContent = j[el.dataset.f] ?? ''; });
      $$('[data-href]', m).forEach(a => { a.href = j[a.dataset.href] || '#'; });
      const items = $('[data-items]', m);
      if (items) {
        items.innerHTML = '';
        (j.items || []).forEach(it => {
          const d = document.createElement('div');
          const a = document.createElement('span'); a.textContent = it.label;
          const b = document.createElement('b'); b.textContent = it.subtotal;
          d.append(a, b); items.appendChild(d);
        });
      }
      const opsi = $('[data-opsi]', m);
      if (opsi) {
        opsi.innerHTML = '';
        (j.opsi || []).forEach(o => { const op = document.createElement('option'); op.value = o; op.textContent = o; if (o === j.status) op.selected = true; opsi.appendChild(op); });
      }
      const fp = $('[data-foto]', m), fc = $('[data-foto-cek]', m);
      if (fp) { fp.hidden = !j.foto_url; fp.src = j.foto_url || ''; }
      if (fc) fc.hidden = !j.foto_url;
      m.classList.add('open');
      return;
    }
    if (e.target.closest('[data-close]')) { closeModal(e.target.closest('.modal')); return; }
    if (e.target.classList && e.target.classList.contains('modal') && !e.target.dataset.lock) closeModal(e.target);
  });
  document.addEventListener('keydown', e => { if (e.key === 'Escape') $$('.modal.open:not([data-lock])').forEach(m => m.classList.remove('open')); });

  /* ---------- Pencarian tabel ---------- */
  $$('input[data-filter]').forEach(inp => {
    inp.addEventListener('input', () => {
      const q = inp.value.toLowerCase();
      $$(inp.dataset.filter + ' tbody tr').forEach(tr => { tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none'; });
    });
  });

  /* ---------- Favorit (hati) + filter kartu menu ---------- */
  const KEY = 'masboy_fav';
  const favs = () => { try { return JSON.parse(localStorage.getItem(KEY)) || []; } catch (e) { return []; } };
  const saveFavs = a => { try { localStorage.setItem(KEY, JSON.stringify(a)); } catch (e) {} };

  function refreshHearts() {
    const f = favs();
    $$('.f-item').forEach(it => {
      const on = f.includes(it.dataset.id);
      it.dataset.fav = on ? '1' : '0';
      const h = $('.heart', it); if (h) h.textContent = on ? '♥' : '♡';
    });
  }
  function applyFilter() {
    const q = ($('#q') ? $('#q').value : '').toLowerCase();
    const lab = $('#label') ? $('#label').value : '';
    const men = $('#menuSel') ? $('#menuSel').value : '';
    $$('.f-item').forEach(it => {
      let ok = it.dataset.q.includes(q);
      if (lab === 'fav' && it.dataset.fav !== '1') ok = false;
      if (lab === 'low' && it.dataset.low !== '1') ok = false;
      if (men && it.dataset.id !== men) ok = false;
      it.style.display = ok ? '' : 'none';
    });
  }
  document.addEventListener('click', e => {
    const h = e.target.closest('.heart');
    if (!h) return;
    e.stopPropagation();
    const id = h.closest('.f-item').dataset.id;
    let f = favs(); f = f.includes(id) ? f.filter(x => x !== id) : f.concat(id);
    saveFavs(f); refreshHearts(); applyFilter();
  });
  ['#q', '#label', '#menuSel'].forEach(s => { const el = $(s); if (el) el.addEventListener('input', applyFilter); });
  refreshHearts();

  /* ---------- Filter kartu katalog customer ---------- */
  const kq = $('#qKatalog');
  if (kq) kq.addEventListener('input', () => {
    const q = kq.value.toLowerCase();
    $$('.card-katalog').forEach(c => { c.style.display = c.dataset.q.includes(q) ? '' : 'none'; });
  });
})();
