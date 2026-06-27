<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            IdentitySeeder::class,
            CatalogSeeder::class,
            CrmSeeder::class,
            ProcurementSeeder::class,
            InventorySeeder::class,
            SalesSeeder::class,
        ]);
    }
}
