<header class="ck"><div class="wrap">
  <a href="{{ route('event', $order->event_id) }}" class="mut" style="font-weight:600">← Kembali</a>
  <a class="logo" href="{{ route('home') }}"><i>▤</i>TIKETIN</a>
  <div class="steps">@foreach (['Data Pemesan', 'Pembayaran', 'E-Tiket'] as $i => $s)@if($i)<hr>@endif<span class="{{ $i + 1 <= $n ? 'on' : '' }}"><em>{{ $i + 1 }}</em><b>{{ $s }}</b></span>@endforeach</div>
  <span class="lock" data-exp="{{ $order->expires_at->getTimestampMs() }}" data-after="{{ route('event', $order->event_id) }}">Kursi terkunci 10:00</span>
</div></header>
