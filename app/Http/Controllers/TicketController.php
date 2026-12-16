<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $r)
    {
        $orders = Order::with('event', 'seats.tier')->where('user_id', $r->user()->id)->where('status', 'paid')->latest('paid_at')->get();
        $done = fn ($o) => $o->event->starts_at->isPast();

        $list = match ($r->f) {
            'a' => $orders->reject($done),
            's' => $orders->filter($done),
            default => $orders,
        };

        return view('tickets', ['orders' => $list, 'all' => $orders->count(), 'active' => $orders->reject($done)->count(), 'finished' => $orders->filter($done)->count()]);
    }

    public function show(Request $r, Order $order)
    {
        abort_unless($order->user_id === $r->user()->id && $order->status === 'paid', 404);
        return view('ticket', ['order' => $order->load('event', 'seats.tier', 'user')]);
    }
}
