<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\QueueEntry;
use App\Models\Seat;
use App\Services\SeatLocker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BuyController extends Controller
{
    /** Tombol "Beli Tiket" / "Masuk Antrean": event biasa langsung kunci kursi, event War masuk antrean. */
    public function join(Request $r, Event $event)
    {
        $r->validate([
            'seats' => 'nullable|array|max:6', 'seats.*' => 'integer',
            'qty' => 'nullable|array', 'qty.*' => 'integer|min:0|max:6',
        ]);
        $ids = array_values(array_unique(array_map('intval', $r->input('seats', []))));
        $qty = array_filter(array_map('intval', $r->input('qty', [])));

        $total = count($ids) + array_sum($qty);
        if ($total < 1 || $total > 6) {
            return back()->with('err', 'Pilih 1 sampai 6 tiket per transaksi.');
        }
        // kuota hanya boleh untuk kategori tanpa nomor kursi milik event ini
        abort_unless($event->tiers()->where('kind', 'quota')->whereIn('id', array_keys($qty))->count() === count($qty), 422);
        $selection = $qty ? ['seats' => $ids, 'qty' => $qty] : $ids;

        SeatLocker::release();
        SeatLocker::dropPending($r->user(), $event); // pilih ulang = lepas kunci lama

        if (! $event->is_war) {
            $order = SeatLocker::lock($r->user(), $event, $selection);
            return $order ? redirect()->route('checkout', $order)
                          : back()->with('err', 'Tiket pilihanmu baru saja diambil pembeli lain. Silakan pilih ulang.');
        }

        $free = Seat::where('event_id', $event->id)->whereIn('id', $ids)->where('status', 'available')->count();
        foreach ($qty as $tierId => $n) {
            if (Seat::where(['tier_id' => $tierId, 'status' => 'available'])->count() < $n) $free = -1;
        }
        if ($free !== count($ids)) {
            return back()->with('err', 'Ada kursi yang sudah tidak tersedia. Silakan pilih ulang.');
        }

        $entry = DB::transaction(function () use ($r, $event, $selection) {
            Event::whereKey($event->id)->lockForUpdate()->first(); // serialisasi nomor antrean
            $number = (QueueEntry::where('event_id', $event->id)->max('number') ?? config('tiketin.queue_offset')) + 1;
            $ahead = config('tiketin.queue_offset') + QueueEntry::where('event_id', $event->id)->where('status', 'waiting')->count();
            $wait = (int) ceil($ahead / config('tiketin.queue_rate')) * 5; // detik

            return QueueEntry::create([
                'event_id' => $event->id, 'user_id' => $r->user()->id, 'number' => $number,
                'selection' => $selection, 'ready_at' => now()->addSeconds($wait),
            ]);
        });

        return redirect()->route('queue', $entry);
    }

    public function queue(Request $r, QueueEntry $entry)
    {
        abort_unless($entry->user_id === $r->user()->id, 403);
        return view('queue', ['entry' => $entry->load('event')]);
    }

    /** Dipanggil JavaScript tiap 2 detik. Saat giliran tiba, kursi langsung dikunci. */
    public function status(Request $r, QueueEntry $entry)
    {
        abort_unless($entry->user_id === $r->user()->id, 403);

        if ($entry->status === 'done') {
            return ['state' => 'ready', 'url' => route('checkout', $entry->order)];
        }
        if ($entry->status === 'cancelled') {
            return ['state' => 'conflict', 'url' => route('event', $entry->event_id)];
        }

        $left = max(0, $entry->ready_at->timestamp - now()->timestamp);
        if ($left > 0) {
            return ['state' => 'waiting', 'number' => $entry->number, 'wait' => $left,
                    'ahead' => (int) ceil($left / 5 * config('tiketin.queue_rate'))];
        }

        $order = SeatLocker::lock($r->user(), $entry->event, $entry->selection);
        if ($order) {
            $entry->update(['status' => 'done', 'order_id' => $order->id]);
            return ['state' => 'ready', 'url' => route('checkout', $order)];
        }

        $entry->update(['status' => 'cancelled']);
        return ['state' => 'conflict', 'url' => route('event', $entry->event_id),
                'msg' => 'Kursi pilihanmu sudah diambil pembeli lain. Silakan pilih ulang.'];
    }
}
