<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Parkir</title>

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(120deg, #f6f9fc, #eef2f7);
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header-actions {
            display: flex;
            gap: 10px;
        }

        h2 {
            margin: 0;
        }

        .btn {
            background: #3498db;
            color: white;
            padding: 10px 18px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            display: inline-block;
        }

        .btn:hover {
            background: #2980b9;
        }

        .btn-danger {
            background: #e74c3c;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-success {
            background: #27ae60;
        }

        .btn-success:hover {
            background: #229954;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
            margin-bottom: 20px;
        }

        .filter-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 10px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
        }

        .filter-group label {
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 13px;
            color: #555;
        }

        .filter-group input,
        .filter-group select {
            padding: 8px;
            border-radius: 6px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }

        .btn-filter {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .info {
            background: #f1f3f6;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stats {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .stat-item {
            background: white;
            padding: 10px 15px;
            border-radius: 6px;
            border-left: 4px solid #3498db;
        }

        .stat-item.danger {
            border-left-color: #e74c3c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #2c3e50;
            color: white;
            padding: 12px;
            text-align: center;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        tr:hover {
            background: #f9f9f9;
        }

        .label {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            color: white;
            display: inline-block;
        }

        .merah {
            background: #e74c3c;
        }

        .hijau {
            background: #2ecc71;
        }

        .merah-row {
            background-color: #ffe5e5 !important;
        }

        .merah-row:hover {
            background-color: #ffcccc !important;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #777;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h2>🚗 Data Parkir</h2>
        <div class="header-actions">
            <a href="/parkir/laporan" class="btn btn-danger">📊 Laporan Melewati Batas</a>
            <a href="/parkir/create" class="btn">➕ Tambah Parkir</a>
            <form action="/logout" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-secondary" style="background: #95a5a6; border: none; cursor: pointer;">🚪 Logout</button>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="card">
        <div class="stats">
            <div class="stat-item">
                <strong>Total Kelebihan Jam:</strong> {{ $totalKelebihan }} jam
            </div>
            <div class="stat-item">
                <strong>Total Data:</strong> {{ $totalData ?? 0 }} parkir
            </div>
            <div class="stat-item danger">
                <strong>Melewati Batas:</strong> {{ $totalMelewati ?? 0 }} kali
            </div>
        </div>
    </div>

    <div class="card">
        <h3 style="margin-top: 0;">Filter Data</h3>
        <form method="GET" action="/parkir">
            <div class="filter-section">
                <div class="filter-row">
                    <div class="filter-group">
                        <label>Nomor Kendaraan</label>
                        <input type="text" name="no_kendaraan" value="{{ request('no_kendaraan') }}" placeholder="Cari nomor kendaraan">
                    </div>
                    <div class="filter-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="">Semua Status</option>
                            <option value="melewati" {{ request('status') == 'melewati' ? 'selected' : '' }}>Melewati Batas</option>
                            <option value="aman" {{ request('status') == 'aman' ? 'selected' : '' }}>Aman</option>
                        </select>
                    </div>
                    <div class="filter-group">
                        <label>Tanggal Mulai</label>
                        <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}">
                    </div>
                    <div class="filter-group">
                        <label>Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}">
                    </div>
                </div>
                <div class="filter-actions">
                    <button type="submit" class="btn-filter btn-primary">🔍 Filter</button>
                    <a href="/parkir" class="btn-filter btn-secondary" style="text-decoration: none;">🔄 Reset</a>
                </div>
            </div>
        </form>

        <table>
            <tr>
                <th>No</th>
                <th>No Kendaraan</th>
                <th>Nama Pemilik</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Total Jam</th>
                <th>Status</th>
                <th>Status cap</th>
                <th>Aksi</th>
                <th>Keterangan</th>


            </tr>

            @forelse ($data as $item)
            @php
                // Hitung ulang untuk memastikan tidak negatif
                $jamMasuk = \Carbon\Carbon::parse($item->jam_masuk);
                $jamKeluar = \Carbon\Carbon::parse($item->jam_keluar);
                
                // Jika jam keluar lebih kecil, berarti cross-day
                if ($jamKeluar->lt($jamMasuk)) {
                    $jamKeluar = $jamKeluar->copy()->addDay();
                }
                
                $totalMenit = $jamMasuk->diffInMinutes($jamKeluar);
                $totalJam = max(0, ceil($totalMenit / 60));
                
                // Cek melewati batas
                $melewatiBatas = $totalMenit > 600 || $item->kelebihan_jam > 0;
                $kelebihanJam = $melewatiBatas ? max(0, ceil(($totalMenit - 600) / 60)) : 0;
            @endphp
            <tr class="@if($melewatiBatas) merah-row @endif">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->no_kendaraan }}</td>
                  <td>{{ $item->nama_pemilik }}</td>
                <td>{{ \Carbon\Carbon::parse($item->jam_masuk)->format('d-m-Y H:i') }}</td>
                <td>{{ \Carbon\Carbon::parse($item->jam_keluar)->format('d-m-Y H:i') }}</td>
                <td><strong>{{ $totalJam }}</strong> jam</td>
            
           
                <td>
                    @if ($melewatiBatas)
                        <span class="label merah">
                            MELEWATI {{ $kelebihanJam }} JAM
                        </span>
                    @else
                        <span class="label hijau">
                            AMAN
                        </span>
                    @endif
                </td>
                       <td>
    {{ $item->status_cap }}
</td>


  
                        <td>
    <a href="{{ route('parkir.edit', $item->id) }}" class="btn btn-success">
        ✏ Edit
    </a>

    <form action="{{ route('parkir.destroy', $item->id) }}"
          method="POST"
          style="display:inline"
          onsubmit="return confirm('Yakin hapus data ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">
            🗑 Hapus
        </button>
    </form>
</td>
   <td>{{ $item->keterangan }}</td>
  

            </tr>
            @empty
            <tr>
                <td colspan="6" class="empty">Belum ada data parkir</td>
            </tr>
            @endforelse
        </table>
    </div>

</div>

</body>
</html>
