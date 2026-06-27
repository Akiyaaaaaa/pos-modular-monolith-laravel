<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;

class CrmSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $faker = Faker::create('id_ID');
            $customers = [];
            $ledgers = [];

            for ($i = 0; $i < 10; $i++) {
                $customerId = Str::ulid()->toString();
                $initialPoints = $faker->randomFloat(2, 0, 500);

                $customers[] = [
                    'id' => $customerId,
                    'phone_number' => '0812' . $faker->numerify('########'),
                    'name' => $faker->name,
                    'email' => $faker->unique()->safeEmail,
                    'current_points' => $initialPoints,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if ($initialPoints > 0) {
                    $ledgers[] = [
                        'id' => Str::ulid()->toString(),
                        'customer_id' => $customerId,
                        'transaction_id' => null,
                        'points_change' => $initialPoints,
                        'description' => 'Initial bonus points',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            DB::table('crm_customers')->insert($customers);
            
            if (!empty($ledgers)) {
                DB::table('crm_loyalty_ledgers')->insert($ledgers);
            }
        });
    }
}
