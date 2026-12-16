<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone')->nullable();
            $t->boolean('is_admin')->default(false);
        });

        Schema::create('events', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('category');
            $t->date('starts_at');
            $t->string('venue');
            $t->string('city');
            $t->string('organizer');
            $t->unsignedInteger('price');           // harga mulai
            $t->boolean('is_war')->default(false);  // Mode War Tiket
            $t->boolean('is_popular')->default(false);
            $t->timestamps();
        });

        Schema::create('tiers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->unsignedInteger('price');
            $t->unsignedTinyInteger('zone');        // 0 = terdepan ... 3 = paling belakang
            $t->string('note')->nullable();
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->string('status')->default('pending'); // pending | paid | expired
            $t->unsignedInteger('subtotal');
            $t->unsignedInteger('fee');
            $t->unsignedInteger('total');
            $t->string('buyer_name');
            $t->string('buyer_email');
            $t->string('buyer_phone')->nullable();
            $t->string('method')->nullable();
            $t->timestamp('expires_at');
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });

        Schema::create('seats', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->foreignId('tier_id')->constrained()->cascadeOnDelete();
            $t->char('row', 1);
            $t->unsignedTinyInteger('number');
            $t->unsignedTinyInteger('cols');         // jumlah kursi di baris ini
            $t->string('status')->default('available'); // available | locked | sold
            $t->timestamp('locked_until')->nullable();
            $t->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $t->unique(['event_id', 'row', 'number']);
            $t->index(['status', 'locked_until']);
        });

        Schema::create('queue_entries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('event_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unsignedInteger('number');
            $t->json('selection');                   // id kursi yang dipilih
            $t->string('status')->default('waiting'); // waiting | done | cancelled
            $t->timestamp('ready_at');
            $t->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $t->timestamps();
            $t->unique(['event_id', 'number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue_entries');
        Schema::dropIfExists('seats');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('tiers');
        Schema::dropIfExists('events');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['phone', 'is_admin']));
    }
};
