<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EnumerationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- ENUMERATION TYPES ---
        DB::table('enumeration_types')->insert([
            ['id' => 1, 'name' => 'Role', 'code' => 'ROLE', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2, 'name' => 'Status PMB', 'code' => 'STAT', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'name' => 'Jenjang Pendidikan', 'code' => 'EDU', 'created_at' => now(), 'updated_at' => now()],
            ['id' => 4, 'name' => 'File Type', 'code' => 'FILE', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // --- ENUMERATIONS ---
        DB::table('enumerations')->insert([
            // Role
            ['type_id' => 1, 'name' => 'Admin', 'alt_name' => 'Administrator', 'description' => 'System Admin', 'code' => 'ADM', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['type_id' => 1, 'name' => 'Student', 'alt_name' => 'Mahasiswa', 'description' => 'Pendaftar PMB', 'code' => 'STD', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],

            // Status PMB
            ['type_id' => 2, 'name' => 'Pending', 'alt_name' => 'Menunggu', 'description' => 'Belum diverifikasi', 'code' => 'PND', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['type_id' => 2, 'name' => 'Verified', 'alt_name' => 'Terverifikasi', 'description' => 'Sudah diverifikasi admin', 'code' => 'VER', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['type_id' => 2, 'name' => 'Interview', 'alt_name' => 'Wawancara', 'description' => 'Menunggu jadwal wawancara', 'code' => 'INT', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['type_id' => 2, 'name' => 'Passed', 'alt_name' => 'Lulus', 'description' => 'Lulus seleksi PMB', 'code' => 'PAS', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['type_id' => 2, 'name' => 'Rejected', 'alt_name' => 'Tidak Lulus', 'description' => 'Tidak lolos seleksi', 'code' => 'REJ', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],

            // Jenjang Pendidikan
            ['type_id' => 3, 'name' => 'S1', 'alt_name' => 'Sarjana', 'description' => 'Sarjana Strata 1', 'code' => 'S1', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['type_id' => 3, 'name' => 'S2', 'alt_name' => 'Magister', 'description' => 'Magister Strata 2', 'code' => 'S2', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['type_id' => 3, 'name' => 'S3', 'alt_name' => 'Doktoral', 'description' => 'Doktor Strata 3', 'code' => 'S3', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
