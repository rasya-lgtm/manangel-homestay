<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Review::create([
            'name' => 'Sri Wahyuni',
            'rating' => 5,
            'comment' => 'Sangat bersih dan nyaman sekali, pelayanan dari staff homestay sangat membantu saat check-in larut malam.',
        ]);

        Review::create([
            'name' => 'Tri Adi Fitri',
            'rating' => 5,
            'comment' => 'Sangat elegan, modern, namun tenang. Kamarnya bersih, parkir luas, dan dekat ke pusat kota. Rekomendasi sekali!',
        ]);

        Review::create([
            'name' => 'Rian Hidayat',
            'rating' => 4,
            'comment' => 'Fasilitas kolam renang sangat bersih dan taman-tamannya tertata rapi. Anak-anak sangat betah menginap di sini.',
        ]);
    }
}
