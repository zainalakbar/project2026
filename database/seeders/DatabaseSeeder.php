<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Tables
        \App\Models\Table::create(['table_number' => '1', 'status' => 'empty']);
        \App\Models\Table::create(['table_number' => '2', 'status' => 'empty']);
        \App\Models\Table::create(['table_number' => '3', 'status' => 'empty']);
        \App\Models\Table::create(['table_number' => '4', 'status' => 'empty']);
        \App\Models\Table::create(['table_number' => '5', 'status' => 'empty']);

        // 2. Create Categories
        $makanan = \App\Models\Category::create(['name' => 'Makanan', 'type' => 'food']);
        $cemilan = \App\Models\Category::create(['name' => 'Cemilan', 'type' => 'food']);
        
        $coffee = \App\Models\Category::create(['name' => 'Coffee', 'type' => 'drink']);
        $tea = \App\Models\Category::create(['name' => 'Tea', 'type' => 'drink']);
        $fresh = \App\Models\Category::create(['name' => 'Fresh Drink', 'type' => 'drink']);

        // 3. Create Dummy Menu Items
        
        // Coffee Items
        \App\Models\Menu::create([
            'category_id' => $coffee->id,
            'name' => 'Americano',
            'price' => 20000,
            'stock' => 100,
            'description' => 'Espresso with hot water',
            'image' => null
        ]);

        \App\Models\Menu::create([
            'category_id' => $coffee->id,
            'name' => 'Cappuccino',
            'price' => 25000,
            'stock' => 100,
            'description' => 'Espresso with steamed milk foam',
            'image' => null
        ]);

        // Cemilan Item
        \App\Models\Menu::create([
            'category_id' => $cemilan->id,
            'name' => 'French Fries',
            'price' => 15000,
            'stock' => 50,
            'description' => 'Crispy fried potatoes',
            'image' => null
        ]);
    }
}
