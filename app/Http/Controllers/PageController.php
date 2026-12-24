<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\Tier;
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

    /** Denah kursi satu section, dimuat saat dibutuhkan (venue besar punya ribuan kursi). */
    public function seats(Request $r, Event $event, Tier $tier)
    {
        abort_unless($tier->event_id === $event->id && ! $tier->isQuota(), 404);
        SeatLocker::release();

        $mine = $r->user() ? Order::where(['user_id' => $r->user()->id, 'event_id' => $event->id, 'status' => 'pending'])->pluck('id') : collect();

        return $tier->seats()->where('section', (string) $r->query('section'))->orderBy('row')->orderBy('number')->get()
            ->map(fn ($s) => [
                'id' => $s->id, 'row' => $s->row, 'n' => $s->number, 'cols' => $s->cols, 'label' => $s->label,
                'state' => match ($s->status) { 'available' => 'free', 'sold' => 'taken', default => $mine->contains($s->order_id) ? 'mine' : 'held' },
            ]);
    }

    public function event(Request $r, Event $event)
    {
        SeatLocker::release();

        $mine = $r->user() ? Order::where(['user_id' => $r->user()->id, 'event_id' => $event->id, 'status' => 'pending'])
            ->where('expires_at', '>', now())->first() : null;

        $event->load(['tiers' => fn ($q) => $q->withCount([
            'seats as total',
            'seats as left' => fn ($s) => $s->where('status', 'available'),
        ])]);

        $sections = $event->seats()->select('tier_id', 'section')->distinct()->orderBy('section')->get()->groupBy('tier_id');
        $layout = config('venue.layouts.'.$event->venue_type);

        return view('event', [
            'event' => $event,
            'venue' => [
                'layout' => $event->has_stage ? $layout : null,
                'seatsUrl' => url("/event/{$event->id}/kursi"),
                'tiers' => $event->tiers->sortBy('zone')->values()->map(fn ($t) => [
                    'id' => $t->id, 'name' => $t->name, 'price' => $t->price, 'note' => $t->note,
                    'quota' => $t->isQuota(), 'area' => $t->area, 'left' => $t->left, 'total' => $t->total,
                    'color' => config('venue.colors.'.$t->area, '#7a6590'),
                    'sections' => $sections->get($t->id, collect())->pluck('section')->values(),
                ]),
            ],
            'mine' => $mine,
            'related' => Event::where('id', '!=', $event->id)->orderByRaw('category = ? desc', [$event->category])->take(4)->get(),
        ]);
    }
}
