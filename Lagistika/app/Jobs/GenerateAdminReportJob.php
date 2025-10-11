<?php

namespace App\Jobs;

use App\Models\Shipment;
use App\Models\User;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Shuchkin\SimpleXLSXGen;

class GenerateAdminReportJob implements ShouldQueue
{
    use Queueable , Dispatchable , InteractsWithQueue , SerializesModels;

    public string $fileName;
    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        $this->fileName = 'reports/admin_report_' . now()->format('Y_m_d_His') . '.xlsx';
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $today = Carbon::today();

        $data = [
            ['Statistika nomi' , 'Qiymat'],
            ['Foydalanuvchilar soni' , User::count()],
            ['Bugungi yangi foydalanuvchilar' , User::whereDate('created_at' , $today)->count()],
            ['Buyurtmalar soni' , Shipment::count()],
            ['Bugungi buyurtmalar' , Shipment::whereDate('created_at' , $today)->count()]
        ];

        # Excel yaratish
        $xlsx = SimpleXLSXGen::fromArray($data);
        $path = storage_path('app/public/' . $this->fileName);
        $xlsx->saveAs($path);

        # Fileni 3 kun ichida avtomatik o'chirish
        Storage::put('reports/.keep' , now()->toDateTimeString());
    }
}
