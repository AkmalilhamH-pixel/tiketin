@foreach ($order->seats->groupBy('tier_id') as $group)
  <div class="ln"><span>Tiket {{ $group->first()->tier->name }} ({{ $group->count() }}x @rp($group->first()->tier->price))<br><small>Kursi {{ $group->pluck('label')->join(', ') }}</small></span><span>@rp($group->count() * $group->first()->tier->price)</span></div>
@endforeach
<div class="ln"><span>Subtotal Tiket</span><span>@rp($order->subtotal)</span></div>
<div class="ln"><span>Biaya Layanan Platform</span><span>@rp($order->fee)</span></div>
<div class="ln t"><span>Total Pembayaran</span><b>@rp($order->total)</b></div>
