<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Parkir Melewati Batas</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(120deg, #f6f9fc, #eef2f7);
            padding: 30px;
        }
        .container { max-width: 1200px; margin: auto; }
        .header {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 20px;
        }
        .btn {
            background: #3498db; color: white;
            padding: 10px 18px; border-radius: 8px;
            text-decoration: none; font-weight: bold;
        }
        .btn:hover { background: #2980b9; }
        .card {
            background: white; padding: 20px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
            margin-bottom: 20px;
        }
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #e74c3c; color: white;
            padding: 12px; text-align: center;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }
        .label {
            padding: 6px 16px; border-radius: 20px;
            font-size: 12px; font-weight: bold;
            color: white;
        }
        .merah { background: #e74c3c; }
        .hijau { background: #2ecc71; }
        .merah-row { background-color: #ffe5e5 !important; }
        .stat-card {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white; padding: 20px;
            border-radius: 10px; margin-bottom: 20px;
        }
        .stat-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px; margin-top: 15px;
        }
        .stat-item {
            background: rgba(255,255,255,0.2);
            padding: 15px; border-radius: 8px;
            text-align: center;
        }
        .empty { text-align: center; padding: 20px; color: #777; }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h2>📊 Laporan Melewati Batas</h2>
        <div style="display:flex; gap:10px;">
            <a href="/parkir/laporan/pdf" class="btn" style="background:#e74c3c;" target="_blank">📥 PDF</a>
            <a href="/parkir" class="btn">⬅ Kembali</a>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="stat-card">
        <h3>📈 Statistik Pelanggaran</h3>
        <div class="stat-row">
            <div class="stat-item">
                <strong>{{ $statistikKendaraan->count() }}</strong>
                Kendaraan
            </div>
            <div class="stat-item">
                <strong>{{ $statistikKendaraan->sum('jumlah_melewati') }}</strong>
                Total Pelanggaran
            </div>
            <div class="stat-item">
                <strong>{{ $statistikKendaraan->sum('total_kelebihan') }}</strong>
                Kelebihan Jam
            </div>
        </div>
    </div>

    {{-- STATISTIK PER KENDARAAN --}}
    <div class="card">
        <h3>🚗 Statistik per Kendaraan</h3>

        <table>
            <tr>
                <th>No</th>
                <th>No Kendaraan</th>
                <th>Nama Pemilik</th>
                <th>Jumlah Melewati</th>
                <th>Total Kelebihan Jam</th>
                <th>Rata-rata</th>
            </tr>

            @forelse ($statistikKendaraan as $stat)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $stat->no_kendaraan }}</strong></td>
                <td>{{ $stat->nama_pemilik }}</td>
                <td><span class="label merah">{{ $stat->jumlah_melewati }}x</span></td>
                <td>{{ $stat->total_kelebihan }} jam</td>
                <td>{{ number_format($stat->total_kelebihan / max($stat->jumlah_melewati,1), 2) }} jam</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="empty">Belum ada pelanggaran</td>
            </tr>
            @endforelse
        </table>
    </div>

    {{-- DETAIL DATA --}}
    <div class="card">
        <h3>📋 Detail Melewati Batas</h3>

        <table>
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

            @forelse ($dataMelewati as $item)
            @php
                $jamMasuk = \Carbon\Carbon::parse($item->jam_masuk);
                $jamKeluar = \Carbon\Carbon::parse($item->jam_keluar);
                if ($jamKeluar->lt($jamMasuk)) $jamKeluar->addDay();
                $totalMenit = $jamMasuk->diffInMinutes($jamKeluar);
                $totalJam = ceil($totalMenit / 60);
                $kelebihan = ceil(($totalMenit - 600) / 60);
            @endphp
            <tr class="merah-row">
                <td>{{ $loop->iteration }}</td>
                <td><strong>{{ $item->no_kendaraan }}</strong></td>
                <td>{{ $item->nama_pemilik }}</td>
                <td>{{ $jamMasuk->format('d-m-Y H:i') }}</td>
                <td>{{ $jamKeluar->format('d-m-Y H:i') }}</td>
                <td>{{ $totalJam }} jam</td>
                <td><span class="label merah">{{ $kelebihan }} jam</span></td>
                <td><span class="label merah">MELEWATI</span></td>
                <td>
                    @if ($item->status_cap === 'terdaftar')
                        <span class="label hijau">TERDAFTAR</span>
                    @else
                        <span class="label merah">TIDAK TERDAFTAR</span>
                    @endif
                </td>
                <td>{{ $item->keterangan ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="empty">Tidak ada data</td>
            </tr>
            @endforelse
        </table>
    </div>

</div>

</body>
</html>
