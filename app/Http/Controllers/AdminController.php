<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Order;
use App\Models\Seat;
use App\Models\Tier;
use App\Models\User;
use App\Services\SeatLocker;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    private function rp($n) { return 'Rp '.number_format($n, 0, ',', '.'); }

    public function __invoke(Request $r, ?string $section = null)
    {
        abort_unless($r->user()->is_admin, 403);
        SeatLocker::release();

        $paid = Order::where('status', 'paid');

        return match ($section) {
            null => view('admin.dashboard', [
                'kpi' => [
                    ['Total Event', Event::count()], ['Pembeli Terdaftar', User::where('is_admin', false)->count()],
                    ['Kursi Terjual', Seat::where('status', 'sold')->count()], ['Total Pendapatan', $this->rp((clone $paid)->sum('total'))],
                ],
                'orders' => Order::with('event')->latest()->take(6)->get(),
            ]),
            'event' => $this->table('event', 'Kelola Event', ['Event', 'Kategori', 'Penyelenggara', 'Tanggal', 'Mode War'],
                Event::orderBy('starts_at')->get()->map(fn ($e) => [$e->title, $e->category, $e->organizer, $e->starts_at->translatedFormat('j M Y'), $e->is_war ? 'Aktif' : '-'])),
            'penyelenggara' => $this->table('penyelenggara', 'Data Penyelenggara', ['Penyelenggara', 'Jumlah Event'],
                Event::selectRaw('organizer, count(*) as n')->groupBy('organizer')->get()->map(fn ($e) => [$e->organizer, $e->n.' Event'])),
            'kuota' => $this->table('kuota', 'Kategori dan Kuota Tiket', ['Event', 'Kategori', 'Harga', 'Kuota', 'Terjual', 'Sisa'],
                Tier::with('event')->withCount(['seats as total', 'seats as sold' => fn ($q) => $q->where('status', 'sold'), 'seats as left' => fn ($q) => $q->where('status', 'available')])
                    ->get()->map(fn ($t) => [$t->event->title, $t->name, $this->rp($t->price), $t->total, $t->sold, $t->left])),
            'transaksi' => $this->table('transaksi', 'Transaksi', ['Nomor Pesanan', 'Pembeli', 'Event', 'Kursi', 'Total', 'Status'],
                Order::with('event', 'seats')->latest()->get()->map(fn ($o) => [$o->code, $o->buyer_name, $o->event->title, $o->seats->pluck('label')->join(', ') ?: '-', $this->rp($o->total), ucfirst($o->status)])),
            'pengguna' => $this->table('pengguna', 'Data Pengguna', ['Nama', 'Email', 'Telepon', 'Terdaftar', 'Peran'],
                User::latest()->get()->map(fn ($u) => [$u->name, $u->email, $u->phone, $u->created_at->translatedFormat('j M Y'), $u->is_admin ? 'Admin' : 'Pembeli'])),
            'laporan' => $this->table('laporan', 'Laporan Penjualan', ['Event', 'Tiket Terjual', 'Pendapatan Kotor', 'Komisi (5%)'],
                Event::get()->map(function ($e) {
                    $sum = Order::where(['event_id' => $e->id, 'status' => 'paid'])->sum('subtotal');
                    return [$e->title, Seat::where(['event_id' => $e->id, 'status' => 'sold'])->count(), $this->rp($sum), $this->rp($sum * .05)];
                })),
            default => abort(404),
        };
    }

    private function table(string $section, string $title, array $head, $rows)
    {
        return view('admin.table', compact('section', 'title', 'head', 'rows'));
    }
}
