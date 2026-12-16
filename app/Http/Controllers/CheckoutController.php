<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Seat;
use App\Services\SeatLocker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    /** Pastikan pesanan milik user dan kunci 10 menit belum habis. */
    private function guard(Request $r, Order $order)
    {
        abort_unless($order->user_id === $r->user()->id, 403);
        SeatLocker::release();

        if ($order->fresh()->status !== 'pending') {
            return redirect()->route('event', $order->event_id)
                ->with('err', 'Waktu pembayaran habis. Kursi dilepas, silakan pilih ulang.');
        }
        return null;
    }

    public function form(Request $r, Order $order)
    {
        return $this->guard($r, $order) ?? view('checkout', ['order' => $order->load('event', 'seats.tier')]);
    }

    public function buyer(Request $r, Order $order)
    {
        if ($go = $this->guard($r, $order)) return $go;

        $order->update($r->validate(['buyer_name' => 'required|max:100', 'buyer_email' => 'required|email', 'buyer_phone' => 'required|max:20']));

        return redirect()->route('pay', $order);
    }

    public function pay(Request $r, Order $order)
    {
        return $this->guard($r, $order) ?? view('pay', ['order' => $order->load('event', 'seats.tier')]);
    }

    public function confirm(Request $r, Order $order)
    {
        if ($go = $this->guard($r, $order)) return $go;

        DB::transaction(function () use ($r, $order) {
            Seat::where('order_id', $order->id)->update(['status' => 'sold', 'locked_until' => null]);
            $order->update(['status' => 'paid', 'paid_at' => now(), 'method' => $r->input('method', 'bank')]);
        });

        return redirect()->route('ticket', $order)->with('ok', 'Pembayaran diterima. E-tiket diterbitkan.');
    }
}
