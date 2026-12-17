<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\BundleItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Users
        User::create([
            'name' => 'Administrator Toko',
            'email' => 'admin@toko.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kasir Utama',
            'email' => 'cashier@toko.com',
            'password' => Hash::make('cashier123'),
            'role' => 'cashier',
        ]);

        // 2. Seed Categories
        $catAlatTulis = Category::create(['name' => 'Alat Tulis', 'slug' => 'alat-tulis']);
        $catKertasBuku = Category::create(['name' => 'Kertas & Buku', 'slug' => 'kertas-buku']);
        $catAksesoris = Category::create(['name' => 'Aksesoris & Peralatan', 'slug' => 'aksesoris-peralatan']);
        $catBundling = Category::create(['name' => 'Paket Bundling', 'slug' => 'paket-bundling']);

        // 3. Seed Products (Individual items)
        $pulpen = Product::create([
            'category_id' => $catAlatTulis->id,
            'name' => 'Pulpen Pilot Ballpoint Black',
            'barcode' => '8990001',
            'buying_price' => 2000.00,
            'selling_price' => 3000.00,
            'stock' => 100,
            'min_stock_threshold' => 10,
        ]);

        $pensil = Product::create([
            'category_id' => $catAlatTulis->id,
            'name' => 'Pensil 2B Faber Castell',
            'barcode' => '8990002',
            'buying_price' => 1500.00,
            'selling_price' => 2500.00,
            'stock' => 8, // Low stock (Threshold 10)
            'min_stock_threshold' => 10,
        ]);

        $bukuKiky = Product::create([
            'category_id' => $catKertasBuku->id,
            'name' => 'Buku Tulis Kiky 38 Lbr',
            'barcode' => '8990003',
            'buying_price' => 3000.00,
            'selling_price' => 4500.00,
            'stock' => 50,
            'min_stock_threshold' => 5,
        ]);

        $kertasSidu = Product::create([
            'category_id' => $catKertasBuku->id,
            'name' => 'Kertas HVS Sinar Dunia A4 80gr',
            'barcode' => '8990004',
            'buying_price' => 40000.00,
            'selling_price' => 48000.00,
            'stock' => 20,
            'min_stock_threshold' => 5,
            'is_internal_supply' => true,
        ]);

        $penghapus = Product::create([
            'category_id' => $catAksesoris->id,
            'name' => 'Penghapus Joyko EB-30',
            'barcode' => '8990005',
            'buying_price' => 800.00,
            'selling_price' => 1500.00,
            'stock' => 3, // Low stock (Threshold 5)
            'min_stock_threshold' => 5,
        ]);

        $penggaris = Product::create([
            'category_id' => $catAksesoris->id,
            'name' => 'Penggaris Plastik Butterfly 30cm',
            'barcode' => '8990006',
            'buying_price' => 2000.00,
            'selling_price' => 3500.00,
            'stock' => 15,
            'min_stock_threshold' => 5,
        ]);

        // 4. Seed Bundled Product
        // Bundle product itself is an entry in products table
        $paketSekolah = Product::create([
            'category_id' => $catBundling->id,
            'name' => 'Paket Alat Tulis Sekolah Mantap',
            'barcode' => '8999001',
            'buying_price' => 10000.00,
            'selling_price' => 15000.00,
            'stock' => 12,
            'min_stock_threshold' => 3,
        ]);

        // Define items inside the bundle
        BundleItem::create([
            'parent_bundle_product_id' => $paketSekolah->id,
            'child_product_id' => $pulpen->id,
            'quantity' => 2,
        ]);

        BundleItem::create([
            'parent_bundle_product_id' => $paketSekolah->id,
            'child_product_id' => $pensil->id,
            'quantity' => 2,
        ]);

        BundleItem::create([
            'parent_bundle_product_id' => $paketSekolah->id,
            'child_product_id' => $bukuKiky->id,
            'quantity' => 1,
        ]);

        BundleItem::create([
            'parent_bundle_product_id' => $paketSekolah->id,
            'child_product_id' => $penghapus->id,
            'quantity' => 1,
        ]);

        // 5. Seed Copy Center Services (is_service = true, barcode = null)
        Product::create([
            'category_id' => $catAlatTulis->id,
            'name' => 'Print Full Hitam',
            'barcode' => null,
            'buying_price' => 200.00,
            'selling_price' => 1000.00,
            'stock' => 0,
            'min_stock_threshold' => 0,
            'is_service' => true,
        ]);

        Product::create([
            'category_id' => $catAlatTulis->id,
            'name' => 'Print Setengah Warna',
            'barcode' => null,
            'buying_price' => 400.00,
            'selling_price' => 2000.00,
            'stock' => 0,
            'min_stock_threshold' => 0,
            'is_service' => true,
        ]);

        Product::create([
            'category_id' => $catAlatTulis->id,
            'name' => 'Print Full Warna',
            'barcode' => null,
            'buying_price' => 800.00,
            'selling_price' => 3000.00,
            'stock' => 0,
            'min_stock_threshold' => 0,
            'is_service' => true,
        ]);

        Product::create([
            'category_id' => $catAlatTulis->id,
            'name' => 'Fotokopi 1 Muka',
            'barcode' => null,
            'buying_price' => 100.00,
            'selling_price' => 500.00,
            'stock' => 0,
            'min_stock_threshold' => 0,
            'is_service' => true,
        ]);

        Product::create([
            'category_id' => $catAlatTulis->id,
            'name' => 'Fotokopi Bolak-Balik',
            'barcode' => null,
            'buying_price' => 150.00,
            'selling_price' => 800.00,
            'stock' => 0,
            'min_stock_threshold' => 0,
            'is_service' => true,
        ]);

        // 6. Seed additional Ink Bottle for Internal Supply
        Product::create([
            'category_id' => $catAksesoris->id,
            'name' => 'Botol Tinta Printer Canon Black',
            'barcode' => '8990007',
            'buying_price' => 75000.00,
            'selling_price' => 95000.00,
            'stock' => 10,
            'min_stock_threshold' => 2,
            'is_internal_supply' => true,
        ]);
    }
}
