<!doctype html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $pembayaran->no_kwitansi }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222A28; }
        h1 { font-size: 18px; margin: 0 0 4px; color: #215E87; }
        h2 { font-size: 13px; margin: 20px 0 8px; color: #215E87; }
        .header { border-bottom: 2px solid #215E87; padding-bottom: 8px; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 5px 6px; border-bottom: 1px solid #C9CED3; text-align: left; }
        td:last-child { text-align: right; }
        .muted { color: #6C7570; }
        .total { font-weight: bold; font-size: 13px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>KWITANSI PEMBAYARAN</h1>
        <p class="muted">{{ config('app.name') }} · {{ $pembayaran->no_kwitansi }}</p>
    </div>

    <table>
        <tr><td>Tanggal</td><td>{{ $pembayaran->tgl_verifikasi?->format('d/m/Y H:i') }}</td></tr>
        <tr><td>Nama pembeli</td><td>{{ $pembayaran->tagihan->pemesanan->user->name }}</td></tr>
        <tr><td>Untuk pembayaran</td><td>{{ $pembayaran->tagihan->jenis }} {{ $pembayaran->tagihan->jenis === 'angsuran' ? 'ke-'.$pembayaran->tagihan->urutan : '' }}</td></tr>
        <tr><td>Kavling</td><td>{{ $pembayaran->tagihan->pemesanan->kavling->kode }}</td></tr>
        <tr><td>Luas</td><td>{{ $pembayaran->tagihan->pemesanan->kavling->luas_m2 }} m²</td></tr>
        <tr><td>Harga tanah</td><td>Rp {{ number_format($pembayaran->tagihan->pemesanan->harga_terkunci, 0, ',', '.') }}</td></tr>
        <tr><td>Harga per m²</td><td>Rp {{ number_format($pembayaran->tagihan->pemesanan->harga_terkunci / $pembayaran->tagihan->pemesanan->kavling->luas_m2, 0, ',', '.') }}</td></tr>
    </table>

    <h2>Rincian Pembayaran</h2>
    <table>
        <tr><td>Pokok</td><td>Rp {{ number_format($pembayaran->nominal_pokok, 0, ',', '.') }}</td></tr>
        <tr><td>Denda</td><td>Rp {{ number_format($pembayaran->denda, 0, ',', '.') }}</td></tr>
        <tr class="total"><td>Total</td><td>Rp {{ number_format($pembayaran->total, 0, ',', '.') }}</td></tr>
    </table>

    <p class="muted" style="margin-top: 40px">Diverifikasi oleh {{ $pembayaran->verifier->name ?? '-' }}</p>
</body>
</html>
