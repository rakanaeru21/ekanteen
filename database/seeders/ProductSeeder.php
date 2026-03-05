<!-- <?php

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
        // Seeder untuk data dummy telah dihapus
        // Sistem akan menggunakan data real dari user input
        // Tidak ada data dummy yang akan dibuat
    }
            'price' => 10000,
            'category' => 'makanan',
            'stock' => 20,
            'status' => 'active'
        ]);

        // Contoh produk minuman
        Product::create([
            'user_id' => $penjual->id,
            'name' => 'Es Teh Manis',
            'description' => 'Es teh manis segar untuk menemani makan siang',
            'price' => 3000,
            'category' => 'minuman',
            'stock' => 50,
            'status' => 'active'
        ]);

        Product::create([
            'user_id' => $penjual->id,
            'name' => 'Es Jeruk Peras',
            'description' => 'Es jeruk peras segar tanpa pengawet',
            'price' => 5000,
            'category' => 'minuman',
            'stock' => 35,
            'status' => 'active'
        ]);

        Product::create([
            'user_id' => $penjual->id,
            'name' => 'Jus Alpukat',
            'description' => 'Jus alpukat creamy dengan susu kental manis',
            'price' => 8000,
            'category' => 'minuman',
            'stock' => 15,
            'status' => 'active'
        ]);

        // Contoh produk snack
        Product::create([
            'user_id' => $penjual->id,
            'name' => 'Pisang Goreng Crispy',
            'description' => 'Pisang goreng dengan tepung crispy, renyah di luar lembut di dalam',
            'price' => 7000,
            'category' => 'snack',
            'stock' => 40,
            'status' => 'active'
        ]);

        Product::create([
            'user_id' => $penjual->id,
            'name' => 'Tahu Isi Sayur',
            'description' => 'Tahu goreng isi sayuran dengan bumbu yang meresap',
            'price' => 6000,
            'category' => 'snack',
            'stock' => 8, // Stok rendah untuk testing notifikasi
            'status' => 'active'
        ]);

        Product::create([
            'user_id' => $penjual->id,
            'name' => 'Keripik Singkong',
            'description' => 'Keripik singkong renyah dengan berbagai varian rasa',
            'price' => 4000,
            'category' => 'snack',
            'stock' => 0, // Stok habis
            'status' => 'inactive'
        ]);

        Product::create([
            'user_id' => $penjual->id,
            'name' => 'Bakso Bakar',
            'description' => 'Bakso bakar dengan saus pedas dan keju leleh',
            'price' => 9000,
            'category' => 'snack',
            'stock' => 5, // Stok rendah
            'status' => 'active'
        ]);
    }
} -->
