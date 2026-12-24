<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Seat;
use App\Models\Tier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Risma Safina', 'email' => 'risma@email.com', 'phone' => '0812-8840-9211', 'password' => 'password']);
        User::create(['name' => 'Nadia Kusuma', 'email' => 'admin@tiketin.id', 'phone' => '021-5088-1234', 'password' => 'password', 'is_admin' => true]);

        $events = [
            ['Simfoni Senja Jakarta 2026', 'Konser', '2026-12-19', 'Balai Sarbini', 'Jakarta', 250000, 'Harmoni Nusantara Live'],
            ['Pekan Musik & Budaya Bandung', 'Festival', '2026-12-26', 'Lapangan Gasibu', 'Bandung', 175000, 'Kreasi Priangan'],
            ['Konferensi Produk Digital ID', 'Seminar', '2027-01-10', 'ICE BSD', 'Tangerang', 450000, 'Asosiasi Produk ID'],
            ['Pameran Seni Rupa Ruang Kita', 'Pameran', '2027-01-15', 'Galeri Nasional', 'Jakarta', 85000, 'Ruang Kreatif Jogja'],
            ['Workshop Fotografi Jalanan', 'Workshop', '2026-12-15', 'Kota Tua', 'Jakarta', 150000, 'Komunitas Lensa Kota'],
            ['Talkshow Ekonomi Kreatif 2026', 'Talkshow', '2026-12-17', 'Taman Ismail Marzuki', 'Jakarta', 95000, 'Kreasi Priangan'],
            ['Konser Gema Nusantara', 'Konser', '2026-12-20', 'GBK Senayan', 'Jakarta', 350000, 'Harmoni Nusantara Live'],
            ['Pasar Komunitas & Akustik', 'Festival', '2026-12-12', 'M Bloc Space', 'Jakarta', 60000, 'Komunitas Lensa Kota'],
            ['Seminar Karier & AI Terapan', 'Seminar', '2026-12-13', 'Ciputra Artpreneur', 'Jakarta', 200000, 'Asosiasi Produk ID'],
            ['Jogja Indie Music Fest', 'Festival', '2026-12-28', 'Kridosono', 'Yogyakarta', 185000, 'Ruang Kreatif Jogja'],
            ['Indonesia UI/UX Summit 2027', 'Seminar', '2027-01-22', 'Surabaya Convention', 'Surabaya', 320000, 'Asosiasi Produk ID'],
            ['Ekshibisi Arsitektur Tropis', 'Pameran', '2027-01-30', 'Museum MACAN', 'Jakarta', 110000, 'Ruang Kreatif Jogja'],
            ['Kelas Keramik & Tembikar', 'Workshop', '2027-02-06', 'Kemang', 'Jakarta', 275000, 'Komunitas Lensa Kota'],
            ['Forum Penulis & Penerbit Indie', 'Talkshow', '2027-02-14', 'Perpustakaan Jakarta', 'Jakarta', 75000, 'Kreasi Priangan'],
            ['Festival Kopi Nusantara Bali', 'Festival', '2027-02-21', 'Sanur', 'Denpasar', 120000, 'Kreasi Priangan'],
            ['Malam Jazz Dago Pakar', 'Konser', '2027-02-27', 'Dago Tea House', 'Bandung', 225000, 'Kreasi Priangan'],
        ];

        // zona => [baris, kursi per baris]
        $layout = [0 => ['AB', 10], 1 => ['CDE', 12], 2 => ['FGHI', 14], 3 => ['JKL', 16]];
        mt_srand(7);

        foreach ($events as $i => [$title, $cat, $date, $venue, $city, $price, $org]) {
            $id = $i + 1;
            $event = Event::create([
                'id' => $id, 'title' => $title, 'category' => $cat, 'starts_at' => $date, 'venue' => $venue,
                'city' => $city, 'price' => $price, 'organizer' => $org,
                'is_war' => in_array($id, [1, 7]), 'is_popular' => in_array($id, [7, 10, 11, 12]),
            ]);

            $tiers = $id === 1
                ? [['Early Bird', 250000, 3, 'Periode: 1 – 15 Nov 2026'], ['Regular', 350000, 2, 's.d. 18 Des 2026'], ['VIP', 550000, 1, 'Kursi Depan Panggung'], ['VVIP Lounge', 950000, 0, 'Akses Lounge & Meet']]
                : [['Regular', $price, 2, 'Tribun / area umum'], ['VIP', (int) (round($price * 1.6 / 5000) * 5000), 1, 'Dekat panggung'], ['VVIP', (int) (round($price * 2.6 / 5000) * 5000), 0, 'Area terdepan']];

            foreach ($tiers as [$name, $p, $zone, $note]) {
                $tier = Tier::create(['event_id' => $event->id, 'name' => $name, 'price' => $p, 'zone' => $zone, 'note' => $note]);
                [$rows, $cols] = $layout[$zone];
                $batch = [];
                foreach (str_split($rows) as $row) {
                    for ($n = 1; $n <= $cols; $n++) {
                        $sold = ($id === 1 && $zone === 3) || mt_rand(1, 100) <= 34; // Early Bird event 1 sudah habis
                        $batch[] = ['event_id' => $event->id, 'tier_id' => $tier->id, 'row' => $row, 'number' => $n,
                            'cols' => $cols, 'status' => $sold ? 'sold' : 'available', 'locked_until' => null, 'order_id' => null];
                    }
                }
                Seat::insert($batch);
            }
        }

        // poster, konfigurasi venue, dan area standing/tribun
        $this->call(VenueSeeder::class);
    }
}
