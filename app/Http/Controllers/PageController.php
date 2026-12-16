<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Services\SeatLocker;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home', [
            'pilihan' => Event::whereIn('id', [1, 2, 3, 4])->get(),
            'terdekat' => Event::where('starts_at', '>=', today())->orderBy('starts_at')->take(4)->get(),
            'populer' => Event::where('is_popular', true)->take(4)->get(),
            'terbaru' => Event::latest('id')->take(4)->get(),
        ]);
    }

    public function explore(Request $r)
    {
        $q = Event::query()
            ->when($r->c, fn ($x) => $x->where('category', $r->c))
            ->when($r->city, fn ($x) => $x->where('city', $r->city))
            ->when($r->q, fn ($x) => $x->where(fn ($y) => $y->where('title', 'like', "%{$r->q}%")->orWhere('venue', 'like', "%{$r->q}%")))
            ->when($r->p === 'a', fn ($x) => $x->where('price', '<', 150000))
            ->when($r->p === 'b', fn ($x) => $x->whereBetween('price', [150000, 350000]))
            ->when($r->p === 'c', fn ($x) => $x->where('price', '>', 350000));

        match ($r->sort) {
            'd' => $q->orderBy('starts_at'),
            'lo' => $q->orderBy('price'),
            'hi' => $q->orderByDesc('price'),
            default => $q->orderByDesc('is_popular')->orderBy('id'),
        };

        return view('explore', [
            'events' => $q->paginate(9)->withQueryString(),
            'cities' => Event::distinct()->orderBy('city')->pluck('city'),
        ]);
    }

    public function event(Request $r, Event $event)
    {
        SeatLocker::release();

        $mine = $r->user() ? Order::where(['user_id' => $r->user()->id, 'event_id' => $event->id, 'status' => 'pending'])
            ->where('expires_at', '>', now())->first() : null;

        return view('event', [
            'event' => $event->load('tiers'),
            'seats' => $event->seats()->get(),
            'mine' => $mine,
            'related' => Event::where('id', '!=', $event->id)->orderByRaw('category = ? desc', [$event->category])->take(4)->get(),
        ]);
    }
}
