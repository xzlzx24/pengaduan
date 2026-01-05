<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Laporan;
use App\Models\Tanggapan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Pak Kades',
            'email' => 'admin@desa.com',
            'password' => Hash::make('password'),
            'phone' => '081234567890',
            'role' => 'admin',
        ]);

        // Create Regular Users (Warga)
        $warga1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'phone' => '081234567891',
            'role' => 'user',
        ]);

        $warga2 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('password'),
            'phone' => '081234567892',
            'role' => 'user',
        ]);

        $warga3 = User::create([
            'name' => 'Ahmad Hidayat',
            'email' => 'ahmad@gmail.com',
            'password' => Hash::make('password'),
            'phone' => '081234567893',
            'role' => 'user',
        ]);

        // Create Sample Laporan
        $laporan1 = Laporan::create([
            'user_id' => $warga1->id,
            'judul' => 'Jalan Berlubang di RT 05',
            'isi' => 'Jalan di depan rumah saya sudah berlubang cukup besar. Mohon segera diperbaiki karena berbahaya untuk pengendara motor terutama saat malam hari. Lubang tersebut berdiameter sekitar 50cm dengan kedalaman 10cm.',
            'lokasi' => 'Jl. Raya Desa RT 05 RW 02',
            'status' => 'proses',
        ]);

        Tanggapan::create([
            'laporan_id' => $laporan1->id,
            'user_id' => $admin->id,
            'isi_tanggapan' => 'Terima kasih atas laporannya. Tim kami sudah meninjau lokasi dan akan melakukan perbaikan dalam waktu dekat. Mohon bersabar.',
        ]);

        $laporan2 = Laporan::create([
            'user_id' => $warga2->id,
            'judul' => 'Lampu Jalan Mati di Gang Melati',
            'isi' => 'Lampu jalan di Gang Melati sudah mati sejak 3 hari yang lalu. Kondisi jalan menjadi sangat gelap di malam hari sehingga rawan kejahatan. Mohon segera diperbaiki.',
            'lokasi' => 'Gang Melati RT 03 RW 01',
            'status' => 'selesai',
        ]);

        Tanggapan::create([
            'laporan_id' => $laporan2->id,
            'user_id' => $admin->id,
            'isi_tanggapan' => 'Lampu sudah kami perbaiki kemarin sore. Terima kasih atas laporannya.',
        ]);

        $laporan3 = Laporan::create([
            'user_id' => $warga3->id,
            'judul' => 'Sampah Menumpuk di Dekat Sekolah',
            'isi' => 'Tumpukan sampah di dekat sekolah sudah seminggu tidak diangkut. Baunya sangat menyengat dan mengganggu proses belajar mengajar. Mohon segera ditindaklanjuti.',
            'lokasi' => 'Samping SDN 01, RT 04 RW 02',
            'status' => 'pending',
        ]);

        Laporan::create([
            'user_id' => $warga1->id,
            'judul' => 'Drainase Tersumbat',
            'isi' => 'Saluran air di depan rumah tersumbat sampah dan lumpur. Setiap hujan air selalu meluap ke jalan. Mohon dibersihkan.',
            'lokasi' => 'Jl. Mawar RT 02 RW 01',
            'status' => 'pending',
        ]);

        Laporan::create([
            'user_id' => $warga2->id,
            'judul' => 'Pohon Tumbang Menghalangi Jalan',
            'isi' => 'Ada pohon besar yang tumbang kemarin sore dan menghalangi jalan. Kendaraan terpaksa putar balik. Mohon segera dibersihkan.',
            'lokasi' => 'Jl. Bambu RT 06 RW 03',
            'status' => 'proses',
        ]);

        Tanggapan::create([
            'laporan_id' => 5,
            'user_id' => $admin->id,
            'isi_tanggapan' => 'Sudah kami kirim tim untuk membersihkan pohon tersebut. Diperkirakan selesai hari ini.',
        ]);

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info('📧 Admin: admin@desa.com | Password: password');
        $this->command->info('📧 User 1: budi@gmail.com | Password: password');
        $this->command->info('📧 User 2: siti@gmail.com | Password: password');
        $this->command->info('📧 User 3: ahmad@gmail.com | Password: password');
    }
}
