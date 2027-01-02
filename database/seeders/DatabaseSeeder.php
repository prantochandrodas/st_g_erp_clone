<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ScreenSeeder::class,
            AccHolderSeeder::class,
            PbuyerSeeder::class,
            BuyerDeptSeeder::class,
            CompanySeeder::class,
            CurrencySeeder::class,
            GmtItemSeeder::class,
            LocalAgentSeeder::class,
            OrderProcessSeeder::class,
            SettingOrderProcessSeeder::class,
            OrderTypeSeeder::class,
            PackTypeSeeder::class,
            PayTermSeeder::class,
            SeasonSeeder::class,
            SeasonYearSeeder::class,
            UomSeeder::class,
            UnitSeeder::class,
            WashProcessSeeder::class,
            FactorySeeder::class,
            FloorSeeder::class,
            ProductionManagerSeeder::class,
            LineSeeder::class,
            BuyerSeeder::class,
            ItemSeeder::class,
            ItemCategorySeeder::class,
            GarmentTypeSeeder::class,
            FabricTypeSeeder::class,
            IncotermTypeSeeder::class,
            ColorSeeder::class,
            SizeSeeder::class,
            MerchandiserSeeder::class,
            CpmRateSeeder::class,
            ProductionDefaultSeeder::class,
            EmployeeSeeder::class,
            RoleSeeder::class,
            RoleScreenSeeder::class,
            UserSeeder::class,
            PermissionSeeder::class,
            LineUserSeeder::class,
            SessionSeeder::class,
            CacheSeeder::class,
            CacheLockSeeder::class,
            JobSeeder::class,
            JobBatchSeeder::class,
            FailedJobSeeder::class,
            PasswordResetTokenSeeder::class,
        ]);
    }
}
