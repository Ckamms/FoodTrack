<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['item_code' => 'CAN-001', 'name' => 'Canned Sardines', 'category' => 'canned_goods', 'unit_of_measure' => 'pcs'],
            ['item_code' => 'CAN-002', 'name' => 'Canned Corned Beef', 'category' => 'canned_goods', 'unit_of_measure' => 'pcs'],
            ['item_code' => 'CAN-003', 'name' => 'Canned Tuna', 'category' => 'canned_goods', 'unit_of_measure' => 'pcs'],
            ['item_code' => 'PROD-001', 'name' => 'Rice', 'category' => 'grains', 'unit_of_measure' => 'kg'],
            ['item_code' => 'PROD-002', 'name' => 'Vegetables', 'category' => 'fresh_produce', 'unit_of_measure' => 'kg'],
            ['item_code' => 'DAIRY-001', 'name' => 'Fresh Milk', 'category' => 'dairy', 'unit_of_measure' => 'liters'],
            ['item_code' => 'DAIRY-002', 'name' => 'Eggs', 'category' => 'protein', 'unit_of_measure' => 'pcs'],
            ['item_code' => 'GRAIN-001', 'name' => 'Bread', 'category' => 'grains', 'unit_of_measure' => 'pcs'],
            ['item_code' => 'COND-001', 'name' => 'Cooking Oil', 'category' => 'condiments', 'unit_of_measure' => 'liters'],
            ['item_code' => 'COND-002', 'name' => 'Sugar', 'category' => 'condiments', 'unit_of_measure' => 'kg'],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }

        $this->command->info('✔ Items seeded successfully');
    }
}
