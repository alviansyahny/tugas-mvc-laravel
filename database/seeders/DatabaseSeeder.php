<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DashboardData; // Wajib dipanggil modelnya

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Menyuntikkan 1 baris data ke tabel dashboard_data
        DashboardData::create([
            'earnings_monthly' => '$40,000',
            'earnings_annual' => '$215,000',
            'tasks_percent' => 50,
            'pending_requests' => 18
        ]);
    }
}