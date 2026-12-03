<?php

return [
    // 1 poin untuk setiap kelipatan Rp ... pada transaksi yang lunas
    'rupiah_per_poin' => (int) env('MASBOY_RUPIAH_PER_POIN', 1000),
    // Batas stok menipis (kartu "Stok < 30" di Beranda)
    'stok_menipis' => (int) env('MASBOY_STOK_MENIPIS', 30),
];
