<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class WisataSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('wisatas')->insert([
            [
                'name' => 'Pantai Kuta',
                'location' => 'Bali',
                'description' => 'Pantai terkenal dengan pasir putih dan matahari terbenamnya.',
                'image_url' => 'https:images/kevin.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Gunung Bromo',
                'location' => 'Jawa Timur',
                'description' => 'Gunung berapi aktif yang populer untuk wisata alam.',
                'image_url' => 'https://example.com/images/bromo.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
