<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            TmPositionLevelSeeder::class,
            TmPositionSchoolSeeder::class,
            TmRolePositionSeeder::class,
            TmWaSeeder::class,
            TmTopupSeeder::class,
            BalanceAppSeeder::class,
            AppCostSeeder::class,
            TmAppCostSeeder::class,
            TmCanteenCostSeeder::class,
            BuyerSeeder::class,
            SellerSeeder::class,
            MenuTypeSeeder::class,
            MenuSeeder::class,
            BalanceSeeder::class,
            TmPercentDistributionSeeder::class,
            TmPercentIncreasePriceSeeder::class,
            BalanceDistributionSeeder::class,
        ]);
    }
}
