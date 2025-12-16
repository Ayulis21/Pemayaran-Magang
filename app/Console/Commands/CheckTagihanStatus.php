<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tagihan;
use App\Models\Langganan;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CheckTagihanStatus extends Command
{
    protected $signature = 'tagihan:check-status';
    protected $description = 'Cek langganan habis, generate tagihan baru, ubah status ke nonactive';

    public function handle()
    {
        $now = Carbon::now()->startOfDay();
        $expiredLangganan = Langganan::where('status', 'active')
            ->whereDate('end_date', '<=', $now)
            ->get();

        foreach ($expiredLangganan as $langganan) {
            $this->info("Memproses langganan ID {$langganan->id}");

            Tagihan::create([
                'langganan_id' => $langganan->id,
                'status' => 'pending'
            ]);

            $langganan->update(['status' => 'nonactive']);

            $this->info("Tagihan dibuat dan status langganan di-nonaktifkan");
        }
    }
}
