<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NotificationSeeder extends Seeder
{
    public function run()
    {
        $users = User::all();

        $notifications = [
            [
                'title' => 'Selamat Datang di SITARIS ESO',
                'message' => 'Selamat datang di Sistem Manajemen Inventaris UKM ESO. Semoga pengalaman Anda menyenangkan.',
                'type' => 'info',
            ],
            [
                'title' => 'Pengingat Pengembalian',
                'message' => 'Jangan lupa untuk mengembalikan barang yang dipinjam sebelum tanggal yang ditentukan.',
                'type' => 'warning',
            ],
            [
                'title' => 'Fitur Baru',
                'message' => 'Sistem notifikasi telah ditingkatkan untuk pengalaman yang lebih baik.',
                'type' => 'success',
            ],
        ];

        foreach ($users as $user) {
            foreach ($notifications as $notification) {
                Notification::create([
                    'user_id' => $user->id,
                    'title' => $notification['title'],
                    'message' => $notification['message'],
                    'type' => $notification['type'],
                    'is_read' => false,
                ]);
            }
        }

        echo "Notification seeder berhasil dijalankan!\n";
    }
}