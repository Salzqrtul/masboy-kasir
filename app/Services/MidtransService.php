<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

/** Integrasi Midtrans Core API untuk QRIS (tanpa SDK, memakai HTTP client Laravel). */
class MidtransService
{
    private function base(): string
    {
        return config('midtrans.is_production') ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com';
    }

    private function client()
    {
        $key = (string) config('midtrans.server_key');
        if ($key === '') {
            throw new \RuntimeException('MIDTRANS_SERVER_KEY belum diisi di file .env.');
        }
        return Http::withBasicAuth($key, '')->acceptJson()->timeout(20);
    }

    /** Membuat QRIS dinamis. Mengembalikan ['qr_url' => ...]. */
    public function chargeQris(string $orderId, int $amount): array
    {
        $res = $this->client()->post($this->base() . '/v2/charge', [
            'payment_type'        => 'qris',
            'transaction_details' => ['order_id' => $orderId, 'gross_amount' => $amount],
            'qris'                => ['acquirer' => 'gopay'],
            'custom_expiry'       => ['expiry_duration' => config('midtrans.expiry_menit'), 'unit' => 'minute'],
        ]);
        $json = $res->json() ?? [];
        if (! in_array((string) ($json['status_code'] ?? ''), ['200', '201'], true)) {
            throw new \RuntimeException('Gagal membuat QRIS: ' . ($json['status_message'] ?? 'tidak ada respons dari Midtrans.'));
        }
        $qr = collect($json['actions'] ?? [])->firstWhere('name', 'generate-qr-code');
        if (! $qr) {
            throw new \RuntimeException('Midtrans tidak mengembalikan kode QR.');
        }
        return ['qr_url' => $qr['url']];
    }

    /** Cek status transaksi langsung ke Midtrans (null bila belum ada / gagal). */
    public function status(string $orderId): ?array
    {
        try {
            $res = $this->client()->get($this->base() . '/v2/' . urlencode($orderId) . '/status');
        } catch (\Throwable $e) {
            return null;
        }
        $json = $res->json();
        if (! is_array($json) || ($json['status_code'] ?? '') === '404') {
            return null;
        }
        return $json;
    }

    /** Verifikasi tanda tangan notifikasi: SHA512(order_id + status_code + gross_amount + server_key). */
    public function signatureValid(array $p): bool
    {
        $expected = hash('sha512',
            ($p['order_id'] ?? '') . ($p['status_code'] ?? '') . ($p['gross_amount'] ?? '') . config('midtrans.server_key'));
        return hash_equals($expected, (string) ($p['signature_key'] ?? ''));
    }
}
