<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = [
            [
                'name' => 'Deluxe Room',
                'slug' => 'deluxe-room',
                'type' => 'Suite',
                'price' => 1500000.00,
                'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?auto=format&fit=crop&w=800&q=80',
                'description' => 'Kamar Deluxe menawarkan kemewahan maksimal dengan kasur ukuran King, ruang santai, pemandangan kota/kolam renang yang menakjubkan, dan fasilitas kamar super lengkap.',
                'rating' => 4.95,
                'capacity' => 2,
                'bed_type' => 'King Bed',
                'view' => 'City & Pool View',
                'size' => '45 m²',
                'amenities' => ['Wifi Gratis', 'AC Sejuk', 'TV Kabel', 'Minibar & Kulkas', 'Brankas Pribadi', 'Sarapan Pagi', 'Akses Kolam Renang', 'Kopi & Teh Maker'],
            ],
            [
                'name' => 'Executive Room',
                'slug' => 'executive-room',
                'type' => 'Executive',
                'price' => 1250000.00,
                'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=800&q=80',
                'description' => 'Dirancang untuk pelancong bisnis dan keluarga yang menginginkan kenyamanan eksklusif. Menyediakan area meja kerja yang ergonomis, kasur Queen, dan layanan kamar premium.',
                'rating' => 4.88,
                'capacity' => 2,
                'bed_type' => 'Queen Bed',
                'view' => 'City View',
                'size' => '38 m²',
                'amenities' => ['Wifi Gratis', 'AC Sejuk', 'TV Kabel', 'Minibar & Kulkas', 'Sarapan Pagi', 'Kopi & Teh Maker', 'Meja Kerja'],
            ],
            [
                'name' => 'Premier Room',
                'slug' => 'premier-room',
                'type' => 'Premier',
                'price' => 900000.00,
                'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?auto=format&fit=crop&w=800&q=80',
                'description' => 'Kamar Premier menyajikan pemandangan taman asri dengan balkon pribadi. Pilihan sempurna untuk menikmati ketenangan udara pagi sambil menikmati secangkir teh hangat.',
                'rating' => 4.75,
                'capacity' => 2,
                'bed_type' => 'Double Bed',
                'view' => 'Garden View',
                'size' => '35 m²',
                'amenities' => ['Wifi Gratis', 'AC Sejuk', 'TV Kabel', 'Balkon Pribadi', 'Sarapan Pagi', 'Kopi & Teh Maker'],
            ],
            [
                'name' => 'Superior Room',
                'slug' => 'superior-room',
                'type' => 'Standard',
                'price' => 800000.00,
                'image' => 'https://images.unsplash.com/photo-1598928506311-c55ded91a20c?auto=format&fit=crop&w=800&q=80',
                'description' => 'Pilihan kamar modern dengan harga bersahabat. Superior Room memberikan esensi kenyamanan beristirahat dengan fasilitas utama yang fungsional dan bersih.',
                'rating' => 4.65,
                'capacity' => 2,
                'bed_type' => 'Double Bed',
                'view' => 'Garden View',
                'size' => '30 m²',
                'amenities' => ['Wifi Gratis', 'AC Sejuk', 'TV Kabel', 'Kopi & Teh Maker'],
            ],
            [
                'name' => 'Private Room',
                'slug' => 'private-room',
                'type' => 'Single',
                'price' => 500000.00,
                'image' => 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80',
                'description' => 'Sempurna untuk solo traveler yang membutuhkan privasi total dan suasana hening. Dilengkapi kasur Single yang nyaman serta pencahayaan alami yang menenangkan.',
                'rating' => 4.50,
                'capacity' => 1,
                'bed_type' => 'Single Bed',
                'view' => 'Courtyard View',
                'size' => '22 m²',
                'amenities' => ['Wifi Gratis', 'AC Sejuk', 'Meja Kecil', 'Air Mineral'],
            ],
        ];

        foreach ($rooms as $roomData) {
            Room::create($roomData);
        }
    }
}
