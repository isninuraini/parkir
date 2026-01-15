<?php

namespace App\Console\Commands;

use App\Models\Parkir;
use Illuminate\Console\Command;
use Carbon\Carbon;

class FixParkirData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'parkir:fix-data';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Memperbaiki data parkir yang memiliki nilai negatif atau perhitungan salah';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Memulai perbaikan data parkir...');
        
        $data = Parkir::all();
        $fixed = 0;
        
        foreach ($data as $item) {
            $jamMasuk = Carbon::parse($item->jam_masuk);
            $jamKeluar = Carbon::parse($item->jam_keluar);
            
            // Jika jam keluar lebih kecil, berarti cross-day
            if ($jamKeluar->lt($jamMasuk)) {
                $jamKeluar = $jamKeluar->copy()->addDay();
            }
            
            // Hitung ulang
            $totalMenit = $jamMasuk->diffInMinutes($jamKeluar);
            $totalJam = max(0, ceil($totalMenit / 60));
            
            // Batas 10 jam = 600 menit
            $batasMenit = 600;
            
            if ($totalMenit > $batasMenit) {
                $status = 'Melewati Batas';
                $kelebihanJam = max(0, ceil(($totalMenit - $batasMenit) / 60));
            } else {
                $status = 'Aman';
                $kelebihanJam = 0;
            }
            
            // Update jika ada perubahan
            if ($item->total_jam != $totalJam || $item->kelebihan_jam != $kelebihanJam || $item->status != $status) {
                $item->update([
                    'total_jam' => $totalJam,
                    'kelebihan_jam' => $kelebihanJam,
                    'status' => $status
                ]);
                $fixed++;
            }
        }
        
        $this->info("Perbaikan selesai! {$fixed} data diperbaiki dari total {$data->count()} data.");
        
        return 0;
    }
}
