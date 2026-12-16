<a class="card ev" href="{{ route('event', $e) }}">
  <div class="ph">{{ $e->icon }}</div>
  <div class="b">
    <span class="pri sm" style="font-weight:600">{{ $e->category }}</span>
    <span class="t">{{ $e->title }}</span>
    <span class="mut sm">{{ $e->starts_at->translatedFormat('j M Y') }} • {{ $e->venue }}, {{ $e->city }}</span>
    <div class="f"><span>@rp($e->price)</span><span>Lihat Detail</span></div>
  </div>
</a>
