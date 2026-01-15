<?php

namespace App\Http\Controllers;

use App\Models\Parkir;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ParkirController extends Controller
{
    public function index(Request $request)
    {
        $query = Parkir::query();

        if ($request->filled('no_kendaraan')) {
            $query->where('no_kendaraan', 'like', '%' . $request->no_kendaraan . '%');
        }

        if ($request->filled('status')) {
            if ($request->status === 'melewati') {
                $query->where('status', 'Melewati Batas');
            } elseif ($request->status === 'aman') {
                $query->where('status', 'Aman');
            }
        }

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('jam_masuk', '>=', $request->tanggal_mulai);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('jam_masuk', '<=', $request->tanggal_akhir);
        }

        $data = $query->orderBy('jam_masuk', 'desc')->get();

        return view('parkir.index', [
            'data' => $data,
            'totalKelebihan' => $data->sum('kelebihan_jam'),
            'totalData' => $data->count(),
            'totalMelewati' => $data->where('status', 'Melewati Batas')->count(),
        ]);
    }
public function laporan()
{
    // =========================
    // DETAIL MELEWATI BATAS
    // =========================
    $dataMelewati = Parkir::whereNotNull('jam_keluar')
        ->whereRaw('
            (
                CASE
                    WHEN jam_keluar < jam_masuk
                    THEN TIMESTAMPDIFF(MINUTE, jam_masuk, DATE_ADD(jam_keluar, INTERVAL 1 DAY))
                    ELSE TIMESTAMPDIFF(MINUTE, jam_masuk, jam_keluar)
                END
            ) > 600
        ')
        ->orderBy('jam_masuk', 'desc')
        ->get();

    // =========================
    // STATISTIK PER KENDARAAN
    // =========================
    $statistikKendaraan = Parkir::selectRaw('
            no_kendaraan,
            nama_pemilik,
            COUNT(*) as jumlah_melewati,
            SUM(
                CEIL(
                    (
                        CASE
                            WHEN jam_keluar < jam_masuk
                            THEN TIMESTAMPDIFF(MINUTE, jam_masuk, DATE_ADD(jam_keluar, INTERVAL 1 DAY))
                            ELSE TIMESTAMPDIFF(MINUTE, jam_masuk, jam_keluar)
                        END - 600
                    ) / 60
                )
            ) as total_kelebihan
        ')
        ->whereNotNull('jam_keluar')
        ->whereRaw('
            (
                CASE
                    WHEN jam_keluar < jam_masuk
                    THEN TIMESTAMPDIFF(MINUTE, jam_masuk, DATE_ADD(jam_keluar, INTERVAL 1 DAY))
                    ELSE TIMESTAMPDIFF(MINUTE, jam_masuk, jam_keluar)
                END
            ) > 600
        ')
        ->groupBy('no_kendaraan', 'nama_pemilik')
        ->orderByDesc('jumlah_melewati')
        ->get();

    return view('parkir.laporan', compact('dataMelewati', 'statistikKendaraan'));
}


    public function create()
    {
        return view('parkir.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemilik' => 'required',
            'no_kendaraan' => 'required',
            'jam_masuk' => 'required|date',
            'jam_keluar' => 'required|date',
            'keterangan' => 'nullable|string',
        ]);

        $jamMasuk = Carbon::parse($request->jam_masuk);
        $jamKeluar = Carbon::parse($request->jam_keluar);

        if ($jamKeluar->lt($jamMasuk)) {
            $jamKeluar->addDay();
        }

        $totalMenit = $jamMasuk->diffInMinutes($jamKeluar);
        $totalJam   = ceil($totalMenit / 60);

        if ($totalMenit > 600) {
            $status = 'Melewati Batas';
            $kelebihanJam = ceil(($totalMenit - 600) / 60);
            $statusCap = $request->filled('keterangan') ? 'terdaftar' : 'tidak_terdaftar';
        } else {
            $status = 'Aman';
            $kelebihanJam = 0;
            $statusCap = 'terdaftar';
        }

        Parkir::create([
            'nama_pemilik' => $request->nama_pemilik,
            'no_kendaraan' => $request->no_kendaraan,
            'jam_masuk' => $jamMasuk,
            'jam_keluar' => $jamKeluar,
            'total_jam' => $totalJam,
            'kelebihan_jam' => $kelebihanJam,
            'status' => $status,
            'status_cap' => $statusCap,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/parkir')->with('success', 'Data parkir berhasil disimpan');
    }

    public function edit($id)
    {
        $parkir = Parkir::findOrFail($id);
        return view('parkir.edit', compact('parkir'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jam_masuk' => 'required|date',
            'jam_keluar' => 'required|date',
            'status_manual' => 'required',
            'keterangan' => 'nullable|string',
            'status_cap' => 'nullable|in:terdaftar,tidak_terdaftar',
        ]);

        $parkir = Parkir::findOrFail($id);

        $jamMasuk = Carbon::parse($request->jam_masuk);
        $jamKeluar = Carbon::parse($request->jam_keluar);

        if ($jamKeluar->lt($jamMasuk)) {
            $jamKeluar->addDay();
        }

        $totalMenit = $jamMasuk->diffInMinutes($jamKeluar);
        $totalJam   = ceil($totalMenit / 60);

        if ($request->status_manual === 'Aman') {

            $status = 'Aman';
            $kelebihanJam = 0;
            $statusCap = 'terdaftar';

        } else {

            $status = 'Melewati Batas';
            $kelebihanJam = $totalMenit > 600
                ? ceil(($totalMenit - 600) / 60)
                : 0;

            // ⭐ INI KUNCI UTAMA
            if (!empty($request->keterangan)) {
                $statusCap = 'terdaftar';
            } else {
                $statusCap = 'tidak_terdaftar';
            }
        }

        // Jika user memilih mengoverride `status_cap` di form edit, gunakan nilai tersebut
        if ($request->filled('status_cap')) {
            $statusCap = $request->status_cap;
        }

        $parkir->update([
            'jam_masuk' => $jamMasuk,
            'jam_keluar' => $jamKeluar,
            'total_jam' => $totalJam,
            'kelebihan_jam' => $kelebihanJam,
            'status' => $status,
            'status_cap' => $statusCap,
            'keterangan' => $request->keterangan,
        ]);

        return redirect('/parkir')->with('success', 'Data parkir berhasil diperbarui');
    }

    public function destroy($id)
    {
        $parkir = Parkir::findOrFail($id);
        $parkir->delete();

        return redirect('/parkir')->with('success', 'Data parkir berhasil dihapus');
    }

   public function laporanPDF()
{
    // =========================
    // DETAIL MELEWATI BATAS
    // =========================
    $dataMelewati = Parkir::whereNotNull('jam_keluar')
        ->whereRaw('
            (
                CASE
                    WHEN jam_keluar < jam_masuk
                    THEN TIMESTAMPDIFF(MINUTE, jam_masuk, DATE_ADD(jam_keluar, INTERVAL 1 DAY))
                    ELSE TIMESTAMPDIFF(MINUTE, jam_masuk, jam_keluar)
                END
            ) > 600
        ')
        ->orderBy('jam_masuk', 'desc')
        ->get();

    // =========================
    // STATISTIK PER KENDARAAN
    // =========================
    $statistikKendaraan = Parkir::selectRaw('
            no_kendaraan,
            nama_pemilik,
            COUNT(*) as jumlah_melewati,
            SUM(
                CEIL(
                    (
                        CASE
                            WHEN jam_keluar < jam_masuk
                            THEN TIMESTAMPDIFF(MINUTE, jam_masuk, DATE_ADD(jam_keluar, INTERVAL 1 DAY))
                            ELSE TIMESTAMPDIFF(MINUTE, jam_masuk, jam_keluar)
                        END - 600
                    ) / 60
                )
            ) as total_kelebihan
        ')
        ->whereNotNull('jam_keluar')
        ->whereRaw('
            (
                CASE
                    WHEN jam_keluar < jam_masuk
                    THEN TIMESTAMPDIFF(MINUTE, jam_masuk, DATE_ADD(jam_keluar, INTERVAL 1 DAY))
                    ELSE TIMESTAMPDIFF(MINUTE, jam_masuk, jam_keluar)
                END
            ) > 600
        ')
        ->groupBy('no_kendaraan', 'nama_pemilik')
        ->orderByDesc('jumlah_melewati')
        ->get();

    // ✅ VARIABEL YANG DIPAKAI DI BLADE
    $tanggalLaporan = Carbon::now()->format('d-m-Y');

    $pdf = Pdf::loadView('parkir.laporan-pdf', [
        'dataMelewati' => $dataMelewati,
        'statistikKendaraan' => $statistikKendaraan,
        'tanggalLaporan' => $tanggalLaporan,
    ])->setPaper('A4', 'portrait');

    return $pdf->stream('laporan-parkir-melewati-batas.pdf');
}

    
}
