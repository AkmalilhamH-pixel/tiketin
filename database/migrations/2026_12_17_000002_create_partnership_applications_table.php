<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partnership_applications', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('organizer_name');
            $t->string('company')->nullable();
            $t->string('contact_name');
            $t->string('email');
            $t->string('whatsapp', 20);
            $t->string('event_type');
            $t->unsignedInteger('expected_visitors');
            $t->date('event_date');
            $t->string('location');
            $t->text('description')->nullable();
            $t->string('document_path')->nullable();
            $t->string('document_name')->nullable();
            $t->string('status')->default('menunggu'); // menunggu | diproses | disetujui | ditolak
            $t->timestamps();
            $t->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partnership_applications');
    }
};
