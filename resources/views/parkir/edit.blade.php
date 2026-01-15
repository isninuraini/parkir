<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Parkir</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .card {
            background: #ffffff;
            width: 100%;
            max-width: 420px;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .info {
            background: #f3f4f6;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            color: #333;
        }

        label {
            font-size: 14px;
            color: #555;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 10px 12px;
            margin-top: 6px;
            margin-bottom: 16px;
            border-radius: 8px;
            border: 1px solid #ddd;
            font-size: 14px;
        }

        input:focus, select:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102,126,234,0.2);
        }

        .actions {
            display: flex;
            gap: 10px;
        }

        button {
            flex: 1;
            padding: 10px;
            border-radius: 8px;
            border: none;
            background: #667eea;
            color: white;
            cursor: pointer;
            font-size: 14px;
        }

        .back {
            flex: 1;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ddd;
            text-align: center;
            color: #555;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="card">
    <h2>✏️ Edit Data Parkir</h2>

    <form action="/parkir/{{ $parkir->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="info">
            🚗 <b>No Kendaraan</b><br>
            {{ $parkir->no_kendaraan }}
            <br><br>
            ℹ️ Jika kendaraan melewati batas waktu tetapi memiliki alasan resmi
            (izin dinas / kendaraan khusus), silakan ubah status menjadi
            <b>Aman</b> dan isi keterangannya.
        </div>

        <label>Jam Masuk</label>
        <input type="datetime-local" name="jam_masuk"
            value="{{ \Carbon\Carbon::parse($parkir->jam_masuk)->format('Y-m-d\TH:i') }}" required>

        <label>Jam Keluar</label>
        <input type="datetime-local" name="jam_keluar"
            value="{{ \Carbon\Carbon::parse($parkir->jam_keluar)->format('Y-m-d\TH:i') }}" required>

        <label>Status</label>
        <select name="status_manual" id="status_manual" required>
            <option value="Melewati Batas"
                {{ $parkir->status == 'Melewati Batas' ? 'selected' : '' }}>
                Melewati Batas
            </option>
            <option value="Aman"
                {{ $parkir->status == 'Aman' ? 'selected' : '' }}>
                Aman (ada izin)
            </option>
        </select>

        <label>Keterangan</label>
        <input type="text"
               name="keterangan"
               value="{{ old('keterangan', $parkir->keterangan) }}"
               placeholder="Wajib diisi jika status Aman">

        <label>Status Cap</label>
        <select name="status_cap" id="status_cap">
            <option value="terdaftar" {{ $parkir->status_cap == 'terdaftar' ? 'selected' : '' }}>terdaftar</option>
            <option value="tidak_terdaftar" {{ $parkir->status_cap == 'tidak_terdaftar' ? 'selected' : '' }}>tidak_terdaftar</option>
        </select>

        <div class="actions">
            <button type="submit">💾 Simpan</button>
            <a href="/parkir" class="back">⬅ Kembali</a>
        </div>
    </form>
</div>

</body>
</html>
