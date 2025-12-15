<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    public function run()
    {
        $items = [
            [
                'name' => 'Proyektor Epson',
                'price' => 5000000,
                'quantity' => 3,
                'condition' => 'baik',
                'status' => 'tersedia',
                'description' => 'Proyektor Epson dengan resolusi HD, cocok untuk presentasi',
            ],
            [
                'name' => 'Speaker JBL',
                'price' => 1500000,
                'quantity' => 2,
                'condition' => 'baik',
                'status' => 'tersedia',
                'description' => 'Speaker portable JBL dengan sound quality yang jernih',
            ],
            [
                'name' => 'Microphone Wireless',
                'price' => 800000,
                'quantity' => 4,
                'condition' => 'baik',
                'status' => 'tersedia',
                'description' => 'Microphone wireless untuk keperluan seminar dan presentasi',
            ],
            [
                'name' => 'Laptop Asus',
                'price' => 8000000,
                'quantity' => 2,
                'condition' => 'rusak_ringan',
                'status' => 'tidak_tersedia',
                'description' => 'Laptop untuk keperluan administrasi, sedang dalam perbaikan',
            ],
            [
                'name' => 'Kamera Canon',
                'price' => 12000000,
                'quantity' => 1,
                'condition' => 'baik',
                'status' => 'tersedia',
                'description' => 'Kamera DSLR Canon untuk dokumentasi kegiatan',
            ],
            [
                'name' => 'Tripod Kamera',
                'price' => 500000,
                'quantity' => 3,
                'condition' => 'baik',
                'status' => 'tersedia',
                'description' => 'Tripod stabil untuk kamera dan smartphone',
            ],
            [
                'name' => 'Screen Projector',
                'price' => 800000,
                'quantity' => 2,
                'condition' => 'rusak_ringan',
                'status' => 'tersedia',
                'description' => 'Screen projector dengan ukuran 100 inch',
            ],
            [
                'name' => 'Sound System',
                'price' => 3000000,
                'quantity' => 1,
                'condition' => 'baik',
                'status' => 'tersedia',
                'description' => 'Set sound system lengkap untuk acara besar',
            ],
        ];

        foreach ($items as $item) {
            Item::create($item);
        }

        echo "Item seeder berhasil dijalankan!\n";
    }
}