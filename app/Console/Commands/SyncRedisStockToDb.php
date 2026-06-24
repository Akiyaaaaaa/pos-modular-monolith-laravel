<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SyncRedisStockToDb extends Command
{
    protected $signature = 'pos:sync-redis-stock-to-db';
    protected $description = 'Sync stock from Redis back to PostgreSQL inventory_stocks table';

    public function handle()
    {
        $this->info('Starting Redis to DB sync...');

        // Using phpredis keys
        $keys = Redis::keys('pos:stock:*:*');
        $updates = [];

        foreach ($keys as $key) {
            $keyName = str_replace(config('database.redis.options.prefix', ''), '', $key);
            $parts = explode(':', $keyName);
            
            if (count($parts) >= 4) {
                $outletId = $parts[2];
                $skuId = $parts[3];
                $stock = Redis::get($keyName);

                if ($stock !== null) {
                    $updates[] = [
                        'sku_id' => $skuId,
                        'outlet_id' => $outletId,
                        'available_qty' => $stock
                    ];
                }
            }
        }

        if (!empty($updates)) {
            DB::transaction(function () use ($updates) {
                foreach ($updates as $update) {
                    DB::table('inventory_stocks')
                        ->where('sku_id', $update['sku_id'])
                        ->where('outlet_id', $update['outlet_id'])
                        ->update([
                            'available_qty' => $update['available_qty'],
                            'updated_at' => Carbon::now()
                        ]);
                }
            });
            $this->info('Synced ' . count($updates) . ' items from Redis to DB.');
        } else {
            $this->info('No items to sync.');
        }
    }
}
