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
        // Seed Client
        User::factory()->create([
            'name' => 'Klien Juri',
            'email' => 'client@jurilingua.com',
            'phone' => '08123456789',
            'university' => 'Universitas Indonesia',
            'faculty' => 'Fakultas Teknik',
            'role' => 'client',
            'password' => bcrypt('password'),
        ]);

        // Seed Editor 1 (Sains & Kedokteran)
        $editorUser1 = User::factory()->create([
            'name' => 'Dr. Andi Pratama (Sains & Medis)',
            'email' => 'editor.andi@jurilingua.com',
            'phone' => '08123456780',
            'university' => 'Universitas Indonesia',
            'faculty' => 'Fakultas Kedokteran',
            'role' => 'editor',
            'password' => bcrypt('password'),
        ]);

        \App\Models\Editor::create([
            'user_id' => $editorUser1->id,
            'specializations' => ['proofreading', 'english_editing'],
            'fields_of_study' => ['Kedokteran', 'Sains'],
            'is_available' => true,
            'max_concurrent_orders' => 3,
            'current_order_count' => 0,
        ]);

        // Seed Editor 2 (Humaniora & Hukum)
        $editorUser2 = User::factory()->create([
            'name' => 'Budi Santoso, M.Hum. (Humaniora & Hukum)',
            'email' => 'editor.budi@jurilingua.com',
            'phone' => '08123456782',
            'university' => 'Universitas Gadjah Mada',
            'faculty' => 'Fakultas Filsafat',
            'role' => 'editor',
            'password' => bcrypt('password'),
        ]);

        \App\Models\Editor::create([
            'user_id' => $editorUser2->id,
            'specializations' => ['proofreading', 'humbot'],
            'fields_of_study' => ['Humaniora', 'Hukum'],
            'is_available' => true,
            'max_concurrent_orders' => 4,
            'current_order_count' => 0,
        ]);

        // Seed Editor 3 (Teknik & Ekonomi)
        $editorUser3 = User::factory()->create([
            'name' => 'Chandra Wijaya, M.T. (Teknik & Ekonomi)',
            'email' => 'editor.chandra@jurilingua.com',
            'phone' => '08123456783',
            'university' => 'Institut Teknologi Bandung',
            'faculty' => 'Fakultas Teknik Industri',
            'role' => 'editor',
            'password' => bcrypt('password'),
        ]);

        \App\Models\Editor::create([
            'user_id' => $editorUser3->id,
            'specializations' => ['english_editing', 'plagiarism'],
            'fields_of_study' => ['Teknik', 'Ekonomi'],
            'is_available' => true,
            'max_concurrent_orders' => 5,
            'current_order_count' => 0,
        ]);

        // Seed Admin
        User::factory()->create([
            'name' => 'Admin Juri',
            'email' => 'admin@jurilingua.com',
            'phone' => '08123456781',
            'university' => 'Juri Lingua HQ',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);
    }
}
