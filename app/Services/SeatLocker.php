<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Order;
use App\Models\Seat;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Inti fitur "kunci kursi 10 menit".
 * Semua perubahan status kursi terjadi di sini, di dalam transaksi database.
 */
class SeatLocker
{
    /** Lepas kursi & pesanan yang waktunya sudah habis. */
    public static function release(): void
    {
        Seat::where('status', 'locked')->where('locked_until', '<', now())
            ->update(['status' => 'available', 'locked_until' => null, 'order_id' => null]);

        Order::where('status', 'pending')->where('expires_at', '<', now())
            ->update(['status' => 'expired']);
    }

    /** Batalkan pesanan tertunda milik user pada event ini (mis. saat memilih ulang kursi). */
    public static function dropPending(User $user, Event $event): void
    {
        $orders = Order::where(['user_id' => $user->id, 'event_id' => $event->id, 'status' => 'pending'])->get();
        foreach ($orders as $o) {
            Seat::where('order_id', $o->id)->where('status', 'locked')
                ->update(['status' => 'available', 'locked_until' => null, 'order_id' => null]);
            $o->update(['status' => 'expired']);
        }
    }

    /** Kunci kursi untuk user. Mengembalikan Order, atau null jika ada kursi yang sudah diambil. */
    public static function lock(User $user, Event $event, array $seatIds): ?Order
    {
        self::release();

        return DB::transaction(function () use ($user, $event, $seatIds) {
            $seats = Seat::with('tier')->where('event_id', $event->id)
                ->whereIn('id', $seatIds)->lockForUpdate()->get();

            if ($seats->count() !== count(array_unique($seatIds)) || $seats->contains(fn ($s) => $s->status !== 'available')) {
                return null;
            }

            $subtotal = $seats->sum(fn ($s) => $s->tier->price);
            $fee = config('tiketin.fee');

            $order = Order::create([
                'code' => 'TKT-'.now()->format('Ymd').'-'.random_int(1000, 9999),
                'user_id' => $user->id, 'event_id' => $event->id,
                'subtotal' => $subtotal, 'fee' => $fee, 'total' => $subtotal + $fee,
                'buyer_name' => $user->name, 'buyer_email' => $user->email, 'buyer_phone' => $user->phone,
                'expires_at' => now()->addMinutes(config('tiketin.lock_minutes')),
            ]);

            Seat::whereIn('id', $seats->pluck('id'))->update([
                'status' => 'locked', 'locked_until' => $order->expires_at, 'order_id' => $order->id,
            ]);

            return $order;
        });
    }
}
