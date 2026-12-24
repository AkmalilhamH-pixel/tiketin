<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Seat;
use App\Models\Tier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Memasang poster, konfigurasi venue, dan area tiket pada event yang sudah ada.
 * Aman dijalankan berulang: tidak menghapus tiket, kursi, atau pesanan apa pun.
 */
class VenueSeeder extends Seeder
{
    public function run(): void
    {
        // judul => [nomor poster, tipe venue, punya panggung, kuota Festival (khusus arena)]
        $events = [
            'Simfoni Senja Jakarta 2026'     => [1, 'hall', true],
            'Pekan Musik & Budaya Bandung'   => [2, 'arena', true, 3000],
            'Konferensi Produk Digital ID'   => [3, 'hall', true],
            'Pameran Seni Rupa Ruang Kita'   => [4, 'open', false],
            'Workshop Fotografi Jalanan'     => [5, 'open', false],
            'Talkshow Ekonomi Kreatif 2026'  => [6, 'hall', true],
            'Konser Gema Nusantara'          => [7, 'arena', true, 5000],
            'Pasar Komunitas & Akustik'      => [8, 'open', false],
            'Seminar Karier & AI Terapan'    => [9, 'hall', true],
            'Jogja Indie Music Fest'         => [10, 'arena', true, 2500],
            'Indonesia UI/UX Summit 2027'    => [11, 'hall', true],
            'Ekshibisi Arsitektur Tropis'    => [12, 'open', false],
            'Kelas Keramik & Tembikar'       => [13, 'open', false],
            'Forum Penulis & Penerbit Indie' => [14, 'open', false],
            'Festival Kopi Nusantara Bali'   => [15, 'open', false],
            'Malam Jazz Dago Pakar'          => [16, 'hall', true],
        ];

        foreach ($events as $title => $cfg) {
            if ($event = Event::where('title', $title)->first()) {
                DB::transaction(fn () => $this->setup($event, ...$cfg));
            }
        }
    }

    private function setup(Event $event, int $poster, string $type, bool $stage, int $festival = 0): void
    {
        $event->update(['poster' => "images/events/event-{$poster}.jpg", 'venue_type' => $type, 'has_stage' => $stage]);

        foreach ($event->tiers()->whereNull('area')->get() as $tier) {
            $area = match (true) {
                $tier->zone === 0 => 'vvip',
                $tier->zone === 1 => 'vip',
                $tier->zone === 2 => $type === 'arena' ? 'tribun_bawah' : 'regular',
                default => 'balkon',
            };
            $tier->update(['area' => $area]);

            // Venue tanpa panggung dijual per kuota. Kategori yang sudah dipesan dibiarkan bernomor
            // supaya nomor kursi pada e-tiket lama tidak berubah.
            if (! $stage && ! $tier->seats()->whereNotNull('order_id')->exists()) {
                $tier->update(['kind' => 'quota', 'note' => 'Tiket masuk tanpa nomor kursi']);
                $tier->seats()->update(['section' => "GA{$tier->id}"]);
            }
        }

        if ($type !== 'arena' || $event->tiers()->where('area', 'festival')->exists()) {
            return;
        }

        $base = $event->price;

        $standing = $this->tier($event, 'Festival (Standing)', (int) (round($base * 1.25 / 5000) * 5000), 1, 'quota', 'festival', 'Berdiri, tanpa nomor kursi');
        $this->fill($event, $standing, "GA{$standing->id}", ['S'], $festival);

        if ($lower = $event->tiers()->where('area', 'tribun_bawah')->first()) {
            $lower->update(['name' => 'Tribun Bawah', 'note' => 'Tempat duduk bernomor']);
            $lower->seats()->where('section', '')->update(['section' => '102']); // kursi lama = tribun tengah
            $big = $festival >= 5000;
            foreach (['101', '103'] as $section) {
                $this->fill($event, $lower, $section, range('A', $big ? 'L' : 'F'), 20);
            }
        }

        if ($festival >= 5000) { // kelas stadion: tambah tribun atas
            $upper = $this->tier($event, 'Tribun Atas', $base, 3, 'seated', 'tribun_atas', 'Tempat duduk bernomor, pandangan menyeluruh');
            foreach (['201', '202', '203'] as $section) {
                $this->fill($event, $upper, $section, range('A', 'N'), 28);
            }
        }
    }

    private function tier(Event $event, string $name, int $price, int $zone, string $kind, string $area, string $note): Tier
    {
        return Tier::create(['event_id' => $event->id] + compact('name', 'price', 'zone', 'kind', 'area', 'note'));
    }

    private function fill(Event $event, Tier $tier, string $section, array $rows, int $cols): void
    {
        $units = [];
        foreach ($rows as $row) {
            for ($n = 1; $n <= $cols; $n++) {
                $units[] = ['event_id' => $event->id, 'tier_id' => $tier->id, 'section' => $section, 'row' => $row,
                    'number' => $n, 'cols' => min($cols, 255), 'status' => 'available'];
            }
        }
        foreach (array_chunk($units, 500) as $chunk) {
            Seat::insert($chunk);
        }
    }
}
