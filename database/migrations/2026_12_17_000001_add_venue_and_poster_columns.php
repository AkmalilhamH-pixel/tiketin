<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $t) {
            $t->string('poster')->nullable();
            $t->string('venue_type')->nullable();          // arena | hall | open (tanpa panggung)
            $t->boolean('has_stage')->default(false);      // menentukan tombol View Panggung
        });

        Schema::table('tiers', function (Blueprint $t) {
            $t->string('kind')->default('seated');         // seated = bernomor, quota = tanpa nomor kursi
            $t->string('area')->nullable();                // kunci area di config/venue.php
        });

        Schema::table('seats', function (Blueprint $t) {
            $t->string('section', 12)->default('');        // '' = tanpa section, 'GA..' = kuota
        });

        Schema::table('seats', function (Blueprint $t) {
            $t->unsignedSmallInteger('number')->change();  // kuota standing bisa ribuan
            $t->unique(['event_id', 'section', 'row', 'number']); // buat dulu, baru hapus yang lama (aman untuk MySQL)
        });

        Schema::table('seats', function (Blueprint $t) {
            $t->dropUnique(['event_id', 'row', 'number']);
            $t->index(['tier_id', 'status']);
        });
    }

    public function down(): void
    {
        // Indeks lama tidak bisa dipulihkan jika sudah ada nomor kursi sama di section berbeda.
        $dup = DB::table('seats')->select('event_id', 'row', 'number')->groupBy('event_id', 'row', 'number')->havingRaw('count(*) > 1')->exists();
        if ($dup) {
            throw new RuntimeException('Rollback dibatalkan agar data kursi tidak rusak. Pulihkan database dari backup.');
        }

        Schema::table('seats', function (Blueprint $t) {
            $t->unique(['event_id', 'row', 'number']);
            $t->dropIndex(['tier_id', 'status']);
        });
        Schema::table('seats', fn (Blueprint $t) => $t->dropUnique(['event_id', 'section', 'row', 'number']));
        Schema::table('seats', fn (Blueprint $t) => $t->dropColumn('section'));
        Schema::table('tiers', fn (Blueprint $t) => $t->dropColumn(['kind', 'area']));
        Schema::table('events', fn (Blueprint $t) => $t->dropColumn(['poster', 'venue_type', 'has_stage']));
    }
};
