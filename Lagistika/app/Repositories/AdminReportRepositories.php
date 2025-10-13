<?php

namespace App\Repositories;

use App\Abstract\AuthAbstract;
use App\Interfaces\AdminReportInterface;
use App\Jobs\GenerateAdminReportJob;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;

// class AdminReportRepositories extends AuthAbstract implements AdminReportInterface
class AdminReportRepositories 
// extends AuthAbstract
implements AdminReportInterface
{
    public function index()
    {
        Log::info("Hisobot funksiya ishga tushdi");
        

        $job = new GenerateAdminReportJob();

        Log::info("Jobs ishga tushdi");

        Bus::dispatch($job);

        return response()->json([
            "message" => "Hisobot tayyorlanmoqda kuting...",
            "file" => $job->fileName,
            "status" => "succes"
        ],202);
    }
}
