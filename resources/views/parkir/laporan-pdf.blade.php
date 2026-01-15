<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Parkir Melewati Batas</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 3px solid #e74c3c;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            color: #e74c3c;
            font-size: 22px;
        }

        .header p {
            margin: 4px 0;
            color: #555;
        }

        .statistics {
            background: #fff5f5;
            padding: 12px;
            margin-bottom: 20px;
            border-left: 4px solid #e74c3c;
        }

        .statistics h3 {
            margin-top: 0;
            color: #e74c3c;
        }

        .stat-row {
            display: table;
            width: 100%;
        }

        .stat-item {
            display: table-cell;
            width: 33.33%;
            text-align: center;
            padding: 10px;
            background: #fdecec;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }

        th {
            background: #e74c3c;
            color: white;
            padding: 8px;
            text-align: center;
            font-weight: bold;
            font-size: 11px;
        }

        td {
            padding: 7px;
            border: 1px solid #ddd;
            text-align: center;
            font-size: 11px;
        }

        .section-title {
            background: #2c3e50;
            color: white;
            padding: 8px;
            margin: 15px 0 8px;
            font-weight: bold;
        }

        .footer {
            margin-top: 30px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            text-align: center;
            font-size: 10px;
            color: #555;
        }

        .badge-merah {
            color: white;
            background: #e74c3c;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
        }

        .badge-hijau {
            color: white;
            background: #2ecc71;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
        }
    </style>
</head>
<body>

<div class="header">
    <h1>LAPORAN PARKIR MELEWATI BATAS</h1>
    <p>Tanggal Laporan : {{ $tanggalLaporan }}</p>
</div>

{{-- STATISTIK --}}
<div class="statistics">
    <h3>📊 Statistik Pelanggaran</h3>
    <div class="stat-row">
        <div class="stat-item">
            {{ $statistikKendaraan->count() }}<br>
            Kendaraan
        </div>
        <div class="stat-item">
            {{ $statistikKendaraan->sum('jumlah_melewati') }}<br>
            Total Pelanggaran
        </div>
        <div class="stat-item">
            {{ $statistikKendaraan->sum('total_kelebihan') }} Jam<br>
            Kelebihan Jam
        </div>
    </div>
</div>

{{-- STATISTIK PER KENDARAAN --}}
<div class="section-title">🚗 Statistik per Kendaraan</div>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>No Kendaraan</th>
            <th>Nama Pemilik</th>
            <th>Jumlah Melewati</th>
            <th>Total Kelebihan</th>
            <th>Rata-rata</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($statistikKendaraan as $stat)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td><strong>{{ $stat->no_kendaraan }}</strong></td>
            <td>{{ $stat->nama_pemilik }}</td>
            <td>{{ $stat->jumlah_melewati }} kali</td>
            <td>{{ $stat->total_kelebihan }} jam</td>
            <td>
                {{ number_format($stat->total_kelebihan / max($stat->jumlah_melewati,1), 2) }} jam
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center;">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>

{{-- DETAIL DATA --}}
<div class="section-title">📋 Detail Melewati Batas</div>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>No Kendaraan</th>
            <th>Nama Pemilik</th>
            <th>Jam Masuk</th>
            <th>Jam Keluar</th>
            <th>Total Jam</th>
            <th>Kelebihan</th>
            <th>Status</th>
            <th>Status CAP</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($dataMelewati as $item)
        @php
            $jamMasuk = \Carbon\Carbon::parse($item->jam_masuk);
            $jamKeluar = \Carbon\Carbon::parse($item->jam_keluar);
            if ($jamKeluar->lt($jamMasuk)) $jamKeluar->addDay();
            $totalMenit = $jamMasuk->diffInMinutes($jamKeluar);
            $totalJam = ceil($totalMenit / 60);
            $kelebihan = ceil(($totalMenit - 600) / 60);
        @endphp
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td><strong>{{ $item->no_kendaraan }}</strong></td>
            <td>{{ $item->nama_pemilik }}</td>
            <td>{{ $jamMasuk->format('d-m-Y H:i') }}</td>
            <td>{{ $jamKeluar->format('d-m-Y H:i') }}</td>
            <td>{{ $totalJam }} jam</td>
            <td>{{ $kelebihan }} jam</td>
            <td><span class="badge-merah">MELEWATI</span></td>
            <td>
                @if ($item->status_cap === 'terdaftar')
                    <span class="badge-hijau">TERDAFTAR</span>
                @else
                    <span class="badge-merah">TIDAK</span>
                @endif
            </td>
            <td>{{ $item->keterangan ?? '-' }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="10" style="text-align:center;">Tidak ada data</td>
        </tr>
        @endforelse
    </tbody>
</table>

<div class="footer">
    <p>Laporan ini dibuat otomatis oleh Sistem Aplikasi Parkir</p>
    <p>Dicetak pada: {{ $tanggalLaporan }}</p>
</div>

</body>
</html>
