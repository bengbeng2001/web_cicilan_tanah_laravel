<!doctype html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Pemasukan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #222A28; }
        h1 { font-size: 16px; margin: 0 0 4px; color: #215E87; }
        h2 { font-size: 12px; margin: 18px 0 6px; color: #215E87; }
        .header { border-bottom: 2px solid #215E87; padding-bottom: 8px; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 4px 5px; border-bottom: 1px solid #C9CED3; text-align: left; }
        th { background: #F1F5F9; font-size: 9px; text-transform: uppercase; color: #6C7570; }
        .angka { text-align: right; }
        .muted { color: #6C7570; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PEMASUKAN</h1>
        <p class="muted">Tanah Asri Residence · {{ $dari->format('d/m/Y') }} – {{ $sampai->format('d/m/Y') }}</p>
    </div>

    <table>
        <tr>
            <td>Total pokok</td><td class="angka">Rp {{ number_format($ringkasan['pokok'], 0, ',', '.') }}</td>
            <td>Total denda</td><td class="angka">Rp {{ number_format($ringkasan['denda'], 0, ',', '.') }}</td>
            <td>Total pemasukan</td><td class="angka">Rp {{ number_format($ringkasan['total'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <h2>Rekap per Pembeli</h2>
    <table>
        <thead>
            <tr><th>Pembeli</th><th>Jumlah pembayaran</th><th class="angka">Total</th></tr>
        </thead>
        <tbody>
            @forelse ($ringkasan['perPembeli'] as $rekap)
                <tr>
                    <td>{{ $rekap['nama'] }}</td>
                    <td>{{ $rekap['jumlah'] }}</td>
                    <td class="angka">Rp {{ number_format($rekap['total'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="muted">Belum ada pembayaran terverifikasi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Rincian Pembayaran</h2>
    <table>
        <thead>
            <tr><th>Tanggal</th><th>Kwitansi</th><th>Pembeli</th><th>Kavling</th><th>Jenis</th><th class="angka">Pokok</th><th class="angka">Denda</th><th class="angka">Total</th></tr>
        </thead>
        <tbody>
            @forelse ($ringkasan['pembayaran'] as $pembayaran)
                <tr>
                    <td>{{ $pembayaran->tgl_verifikasi->format('d/m/Y') }}</td>
                    <td>{{ $pembayaran->no_kwitansi }}</td>
                    <td>{{ $pembayaran->tagihan->pemesanan->user->name }}</td>
                    <td>{{ $pembayaran->tagihan->pemesanan->kavling->kode }}</td>
                    <td>{{ $pembayaran->tagihan->jenis }}</td>
                    <td class="angka">{{ number_format($pembayaran->nominal_pokok, 0, ',', '.') }}</td>
                    <td class="angka">{{ number_format($pembayaran->denda, 0, ',', '.') }}</td>
                    <td class="angka">{{ number_format($pembayaran->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">Belum ada pembayaran terverifikasi pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
