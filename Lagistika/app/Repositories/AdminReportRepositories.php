<?php

namespace App\Repositories;

use App\Abstract\AuthAbstract;
use App\Interfaces\AdminReportInterface;
use App\Models\Shipment;
use App\Models\User;
use Illuminate\Support\Carbon;

// class AdminReportRepositories extends AuthAbstract implements AdminReportInterface
class AdminReportRepositories extends AuthAbstract implements AdminReportInterface
{
    public function index()
    {
        
            $today = Carbon::today();

            return response()->json([
                'Foydalanuvchilar' => User::count(),
                'Bugungi yangi foydalanuvchilar' => User::whereDate('created_at', $today)->count(),
                'Buyurtmalar' => Shipment::count(),
                'Bugungi buyurtmalar' => Shipment::whereDate('created_at', $today)->count()
            ]);
    }
}
