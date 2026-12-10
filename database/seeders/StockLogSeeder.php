<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Database\Seeder;

class StockLogSeeder extends Seeder
{
    public function run(): void
    {
        if (StockLog::query()->exists()) {
            return;
        }

        $logs = [
            ['sku' => 'EL-001', 'type' => 'IN', 'quantity' => 10, 'note' => 'Stok awal', 'days_ago' => 20],
            ['sku' => 'EL-001', 'type' => 'IN', 'quantity' => 5, 'note' => 'Restock supplier', 'days_ago' => 5],
            ['sku' => 'EL-001', 'type' => 'OUT', 'quantity' => 3, 'note' => 'Pemakaian internal', 'days_ago' => 2],
            ['sku' => 'EL-002', 'type' => 'IN', 'quantity' => 5, 'note' => 'Stok awal', 'days_ago' => 15],
            ['sku' => 'EL-002', 'type' => 'OUT', 'quantity' => 1, 'note' => 'Penjualan', 'days_ago' => 1],
            ['sku' => 'ATK-001', 'type' => 'IN', 'quantity' => 50, 'note' => 'Stok awal', 'days_ago' => 10],
            ['sku' => 'ATK-002', 'type' => 'IN', 'quantity' => 5, 'note' => 'Stok awal', 'days_ago' => 10],
            ['sku' => 'ATK-002', 'type' => 'OUT', 'quantity' => 2, 'note' => 'Pemakaian kantor', 'days_ago' => 3],
            ['sku' => 'FR-001', 'type' => 'IN', 'quantity' => 8, 'note' => 'Stok awal', 'days_ago' => 12],
            ['sku' => 'AKS-001', 'type' => 'IN', 'quantity' => 2, 'note' => 'Stok awal', 'days_ago' => 7],
            ['sku' => 'AKS-001', 'type' => 'OUT', 'quantity' => 2, 'note' => 'Penjualan', 'days_ago' => 1],
        ];

        foreach ($logs as $log) {
            $product = Product::where('sku', $log['sku'])->firstOrFail();
            $timestamp = now()->subDays($log['days_ago'])->setTime(9, 0, 0);

            StockLog::create([
                'product_id' => $product->id,
                'type' => $log['type'],
                'quantity' => $log['quantity'],
                'note' => $log['note'],
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }
    }
}
