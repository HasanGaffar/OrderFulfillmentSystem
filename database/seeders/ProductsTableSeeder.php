<?php
// Developer: Hasan | Reviewed: 2025-10-17

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        // ধরে নিচ্ছি user টেবিলে অন্তত ১ জন ইউজার আছে
        $userIds = DB::table('users')->pluck('id')->toArray();

        if (empty($userIds)) {
            $this->command->warn('No users found. Please seed users first.');
            return;
        }

        $products = [];

        for ($i = 1; $i <= 20; $i++) {
            $products[] = [
                'user_id'        => 3,  //$userIds[array_rand($userIds)],
                'name'           => 'Product ' . $i,
                'price'          => rand(100, 5000) + (rand(0, 99) / 100),
                'stock_quantity' => rand(10, 100),
                'created_at'     => now(),
                'updated_at'     => now(),
            ];
        }

        //dd($products);
        //Product::insert($products);
        DB::table('products')->insert($products);
    }
}
