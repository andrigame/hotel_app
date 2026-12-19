<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['nama' => 'Superior Room', 'kapasitas' => 2, 'harga_dasar' => 650000, 'jumlah_unit' => 4,
                'deskripsi' => 'Kamar nyaman dengan tempat tidur queen.', 'fasilitas' => 'AC,WiFi,TV,Water Heater'],
            ['nama' => 'Deluxe Room', 'kapasitas' => 2, 'harga_dasar' => 850000, 'jumlah_unit' => 4,
                'deskripsi' => 'Kamar luas dengan balkon dan pemandangan kolam.', 'fasilitas' => 'AC,WiFi,TV,Balkon,Minibar'],
            ['nama' => 'Suite', 'kapasitas' => 4, 'harga_dasar' => 1800000, 'jumlah_unit' => 2,
                'deskripsi' => 'Suite keluarga dengan ruang tamu terpisah.', 'fasilitas' => 'AC,WiFi,TV,Bathtub,Ruang Tamu'],
        ];

        $ids = [];
        foreach ($types as $type) {
            $ids[$type['nama']] = RoomType::updateOrCreate(['nama' => $type['nama']], $type)->id;
        }

        $rooms = [
            ['101', 1, 'Superior Room', 'tersedia'], ['102', 1, 'Superior Room', 'tersedia'],
            ['103', 1, 'Superior Room', 'perawatan'], ['104', 1, 'Superior Room', 'tersedia'],
            ['201', 2, 'Deluxe Room', 'tersedia'], ['202', 2, 'Deluxe Room', 'tersedia'],
            ['203', 2, 'Deluxe Room', 'tersedia'], ['205', 2, 'Deluxe Room', 'perawatan'],
            ['301', 3, 'Suite', 'tersedia'], ['302', 3, 'Suite', 'tersedia'],
        ];

        foreach ($rooms as [$nomor, $lantai, $tipe, $status]) {
            Room::updateOrCreate(
                ['nomor_kamar' => $nomor],
                ['room_type_id' => $ids[$tipe], 'lantai' => $lantai, 'status' => $status],
            );
        }
    }
}
