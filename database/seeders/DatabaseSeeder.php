<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\User;
use App\Models\ProductCategory;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Outlets
        $outletSha = Outlet::create([
            'name' => 'Gandara Soekarno Hatta',
            'code' => 'SHA',
            'address' => 'Jl. Soekarno Hatta No. 123, Bandung',
            'phone' => '022-1234567',
            'is_active' => true,
        ]);

        $outletMgd = Outlet::create([
            'name' => 'Gandara Margonda',
            'code' => 'MGD',
            'address' => 'Jl. Margonda Raya No. 45, Depok',
            'phone' => '021-7654321',
            'is_active' => true,
        ]);

        // 2. Seed Users
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@gandara.com',
            'phone' => '08111111111',
            'role' => 'ADMIN',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Kasir SHA',
            'email' => 'kasir@gandara.com',
            'phone' => '08222222222',
            'role' => 'KASIR',
            'outlet_id' => $outletSha->id,
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Baker SHA',
            'email' => 'baker@gandara.com',
            'phone' => '08333333333',
            'role' => 'BAKER',
            'outlet_id' => $outletSha->id,
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // 3. Seed Product Categories
        $catSweet = ProductCategory::create([
            'name' => 'Roti Manis',
            'description' => 'Berbagai varian roti manis lembut',
            'is_active' => true,
        ]);

        $catSavory = ProductCategory::create([
            'name' => 'Roti Asin',
            'description' => 'Berbagai varian roti gurih dan asin',
            'is_active' => true,
        ]);

        $catCake = ProductCategory::create([
            'name' => 'Cake & Bolu',
            'description' => 'Kue tart, bolu gulung, dan sejenisnya',
            'is_active' => true,
        ]);

        // 4. Seed Products
        Product::create([
            'category_id' => $catSweet->id,
            'name' => 'Coklat Full',
            'sku' => 'ROT-COK-01',
            'price' => 30000.00,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $catSweet->id,
            'name' => 'Keju Full',
            'sku' => 'ROT-KEJ-01',
            'price' => 30000.00,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $catSweet->id,
            'name' => 'Keju Half',
            'sku' => 'ROT-KEJ-02',
            'price' => 20000.00,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $catSavory->id,
            'name' => 'Roti Abon Sapi',
            'sku' => 'ROT-ABN-01',
            'price' => 15000.00,
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $catCake->id,
            'name' => 'Lapis Legit Mini',
            'sku' => 'CAK-LPS-01',
            'price' => 45000.00,
            'is_active' => true,
        ]);

        // 5. Seed Customers
        Customer::create([
            'name' => 'Budi Utomo',
            'phone' => '081234567890',
            'whatsapp_number' => '081234567890',
            'notes' => 'Pelanggan reguler pre-order',
        ]);

        Customer::create([
            'name' => 'Sinta Kartika',
            'phone' => '089876543210',
            'whatsapp_number' => '089876543210',
            'notes' => 'Sering pesan H-1 untuk acara arisan',
        ]);
    }
}
