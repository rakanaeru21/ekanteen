<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\User;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil atau buat user penjual untuk testing
        $penjual = User::where('role', 'penjual')->first();

        if (!$penjual) {
            $penjual = User::create([
                'name' => 'Warung Bu Sari',
                'email' => 'busari@kantin.com',
                'password' => bcrypt('password'),
                'role' => 'penjual',
                'kelas' => null,
                'jurusan' => null,
                'status' => 'active'
            ]);
        }

        // Data produk dummy untuk testing
        $products = [
            [
                'name' => 'Nasi Gudeg Jogja',
                'description' => 'Nasi gudeg khas Jogja dengan ayam, telur, dan sambal krecek',
                'price' => 15000,
                'category' => 'makanan-berat',
                'stock' => 25,
                'status' => 'active'
            ],
            [
                'name' => 'Mie Ayam Bakso',
                'description' => 'Mie ayam dengan bakso sapi, pangsit, dan sayuran segar',
                'price' => 12000,
                'category' => 'makanan-berat',
                'stock' => 30,
                'status' => 'active'
            ],
            [
                'name' => 'Gado-gado Betawi',
                'description' => 'Gado-gado dengan sayuran segar, tahu, tempe, dan bumbu kacang',
                'price' => 10000,
                'category' => 'makanan-berat',
                'stock' => 20,
                'status' => 'active'
            ],
            [
                'name' => 'Es Teh Manis',
                'description' => 'Es teh manis segar untuk menemani makan siang',
                'price' => 3000,
                'category' => 'minuman',
                'stock' => 50,
                'status' => 'active'
            ],
            [
                'name' => 'Es Jeruk Peras',
                'description' => 'Es jeruk peras segar tanpa pengawet',
                'price' => 5000,
                'category' => 'minuman',
                'stock' => 35,
                'status' => 'active'
            ],
            [
                'name' => 'Jus Alpukat',
                'description' => 'Jus alpukat creamy dengan susu kental manis',
                'price' => 8000,
                'category' => 'minuman',
                'stock' => 15,
                'status' => 'active'
            ],
            [
                'name' => 'Pisang Goreng Crispy',
                'description' => 'Pisang goreng dengan tepung crispy, renyah di luar lembut di dalam',
                'price' => 7000,
                'category' => 'makanan-ringan',
                'stock' => 40,
                'status' => 'active'
            ],
            [
                'name' => 'Tahu Isi Sayur',
                'description' => 'Tahu goreng isi sayuran dengan bumbu yang meresap',
                'price' => 6000,
                'category' => 'makanan-ringan',
                'stock' => 25,
                'status' => 'active'
            ],
            [
                'name' => 'Keripik Singkong',
                'description' => 'Keripik singkong renyah dengan berbagai varian rasa',
                'price' => 4000,
                'category' => 'makanan-ringan',
                'stock' => 15,
                'status' => 'active'
            ],
            [
                'name' => 'Bakso Bakar',
                'description' => 'Bakso bakar dengan saus pedas dan keju leleh',
                'price' => 9000,
                'category' => 'makanan-ringan',
                'stock' => 18,
                'status' => 'active'
            ],
            [
                'name' => 'Es Krim Coklat',
                'description' => 'Es krim coklat premium dengan topping kacang almond',
                'price' => 8000,
                'category' => 'dessert',
                'stock' => 12,
                'status' => 'active'
            ],
            [
                'name' => 'Puding Karamel',
                'description' => 'Puding karamel lembut dengan saus karamel manis',
                'price' => 6000,
                'category' => 'dessert',
                'stock' => 20,
                'status' => 'active'
            ]
        ];

        // Buat produk-produk
        foreach ($products as $productData) {
            Product::create(array_merge($productData, [
                'user_id' => $penjual->id
            ]));
        }

        // Buat penjual kedua
        $penjual2 = User::create([
            'name' => 'Kantin Pak Budi',
            'email' => 'pakbudi@kantin.com',
            'password' => bcrypt('password'),
            'role' => 'penjual',
            'kelas' => null,
            'jurusan' => null,
            'status' => 'active'
        ]);

        // Produk dari penjual kedua
        $products2 = [
            [
                'name' => 'Ayam Geprek Sambal Matah',
                'description' => 'Ayam crispy dengan sambal matah pedas dan lalapan segar',
                'price' => 18000,
                'category' => 'makanan-berat',
                'stock' => 15,
                'status' => 'active'
            ],
            [
                'name' => 'Nasi Padang Mini',
                'description' => 'Nasi padang dengan rendang, sayur nangka, dan sambal lado',
                'price' => 20000,
                'category' => 'makanan-berat',
                'stock' => 12,
                'status' => 'active'
            ],
            [
                'name' => 'Kopi Susu Gula Aren',
                'description' => 'Kopi susu dengan gula aren asli, nikmat dan tidak terlalu manis',
                'price' => 8000,
                'category' => 'minuman',
                'stock' => 25,
                'status' => 'active'
            ],
            [
                'name' => 'Cireng Isi Abon',
                'description' => 'Cireng renyah isi abon ayam dengan saus sambal',
                'price' => 5000,
                'category' => 'makanan-ringan',
                'stock' => 30,
                'status' => 'active'
            ]
        ];

        foreach ($products2 as $productData) {
            Product::create(array_merge($productData, [
                'user_id' => $penjual2->id
            ]));
        }
    }
}
