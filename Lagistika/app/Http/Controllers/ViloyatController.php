<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateViloyatExcel;
use App\Services\ExcelMergeService;
use Illuminate\Support\Facades\Bus;

class ViloyatController extends Controller
{
    public function generateAll()
    {
        $batch = Bus::batch([
            new GenerateViloyatExcel('Andijon'),
            new GenerateViloyatExcel("Farg'ona"),
            new GenerateViloyatExcel('Namangan'),
        ])->then(function ($batch) {
            ExcelMergeService::mergeReports([
                storage_path('/home/ozodbek/Desktop/Logistika-va-Yuk-Tashish-Tizimi/Lagistika/storage/app/reports/Andijon_users.xlsx'),
                storage_path('/home/ozodbek/Desktop/Logistika-va-Yuk-Tashish-Tizimi/Lagistika/storage/app/reports/Fargona_users.xlsx'),
                storage_path('/home/ozodbek/Desktop/Logistika-va-Yuk-Tashish-Tizimi/Lagistika/storage/app/reports/Namangan_users.xlsx'),
            ], storage_path('/home/ozodbek/Desktop/Logistika-va-Yuk-Tashish-Tizimi/Lagistika/storage/app/reports/Viloyatlar.xlsx'));
        })->dispatch();


        return response()->json([
            'message' => 'Viloyat hisobotlari generatsiya qilinmoqda...',
            'batch_id' => $batch->id
        ]);
    }
}
