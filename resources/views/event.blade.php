@extends('layouts.app')
@section('title', $event->title.' — TIKETIN')
@section('content')
<div class="wrap">
  <div class="crumb"><a href="{{ route('home') }}">Beranda</a> / <a href="{{ route('explore', ['c' => $event->category]) }}">{{ $event->category }}</a> / {{ $event->title }}</div>
  <div class="dl">
    <div class="d">
      @include('partials.poster', ['e' => $event, 'class' => 'pimg poster', 'lazy' => 'eager'])
      <div style="margin-top:24px"><span class="chip">{{ $event->category }}</span></div>
      <h1 style="font-size:32px;margin:12px 0">{{ $event->title }}</h1>
      <div class="info">
        <div><b class="sm">Tanggal & Waktu</b><br>{{ $event->starts_at->translatedFormat('l, j F Y') }} • 19:00 – 22:30 WIB</div>
        <div><b class="sm">Lokasi & Alamat</b><br>{{ $event->venue }}, {{ $event->city }}</div>
      </div>
      <div class="row"><span class="av l" style="background:var(--tint);color:var(--pri)">{{ strtoupper(substr($event->organizer, 0, 2)) }}</span>
        <div><span class="mut sm">Diselenggarakan oleh</span><br><b>{{ $event->organizer }}</b> <span class="pri sm">• Penyelenggara Terverifikasi</span></div></div>

      {{-- ===== VIEW PANGGUNG & PEMILIHAN KURSI ===== --}}
      @if ($mine)
        <div class="war"><b>⏱</b><div>Kamu sedang menahan <b>{{ $mine->load('seats')->seat_summary }}</b>. <a href="{{ route('checkout', $mine) }}" style="text-decoration:underline;font-weight:600">Lanjutkan pembayaran</a></div></div>
      @endif
      @if ($event->has_stage)
        <button type="button" class="btn p" id="openview" aria-expanded="false" aria-controls="pv" style="margin-top:20px">View Panggung</button>
      @endif
      @if ($event->has_stage || $event->tiers->where('kind', 'seated')->isNotEmpty())
        <section class="card pv" id="pv" hidden>
          <h3 style="font-size:18px">{{ $event->has_stage ? 'Denah Venue & Pratinjau View' : 'Pilih Kursi' }}</h3>
          <p class="mut sm">Pilih area{{ $event->has_stage ? ' pada denah atau tombol di bawah' : '' }}. Maksimal 6 tiket per transaksi.</p>
          <div class="vgrid {{ $event->has_stage ? '' : 'one' }}">
            @if ($event->has_stage)<div id="vmap"></div>@endif
            <div>
              <div class="seg" id="vareas"></div>
              <div id="vinfo" aria-live="polite"></div>
            </div>
          </div>
          <div id="vdetail"></div>
        </section>
      @endif

      <h3>Deskripsi Event</h3>
      <p>{{ $event->title }} menghadirkan pengalaman terbaik di {{ $event->venue }}. Nikmati rangkaian acara pilihan dengan tata suara dan tata cahaya berstandar profesional.</p>
      <h3>Syarat & Ketentuan</h3>
      <ul><li>Satu e-tiket berlaku untuk satu orang dan wajib dipindai di pintu masuk utama.</li><li>Wajib menunjukkan kartu identitas resmi yang sesuai dengan nama pemesan.</li><li>Tiket yang sudah dibeli tidak dapat dikembalikan atau ditukar jadwal.</li><li>Tiket yang kamu pilih dikunci {{ config('tiketin.lock_minutes') }} menit setelah menekan tombol beli.</li></ul>
    </div>

    <aside class="card tiers">
      <div class="row"><h3 style="font-size:20px">Pilih Kategori Tiket</h3><span class="sp"></span><span class="sm" style="font-weight:600">{{ $event->tiers->count() }} Kategori</span></div>
      @if ($event->is_war)
        <div class="war"><b>⚡</b><div><b>Mode War Tiket aktif.</b> Kamu akan masuk antrean dengan nomor urut dan estimasi waktu. Setelah giliranmu tiba, tiket dikunci {{ config('tiketin.lock_minutes') }} menit untuk pembayaran.</div></div>
      @endif
      @foreach ($event->tiers->sortBy('price') as $t)
        <div class="tier {{ $t->left ? '' : 'off' }}" data-tier="{{ $t->id }}">
          <div style="flex:1"><div class="n">{{ $t->name }} @unless($t->left)<span class="badge">Habis</span>@endunless</div>
            <div class="mut sm">Tersedia {{ number_format($t->left, 0, ',', '.') }} dari {{ number_format($t->total, 0, ',', '.') }} • {{ $t->note }}</div><b>@rp($t->price)</b></div>
          @if ($t->left)
            @if ($t->isQuota())
              <div class="qty" data-qty="{{ $t->id }}"><button type="button" data-d="-1" aria-label="Kurangi tiket {{ $t->name }}">−</button><b>0</b><button type="button" data-d="1" aria-label="Tambah tiket {{ $t->name }}">+</button></div>
            @else
              <button type="button" class="badge cnt">Pilih kursi</button>
            @endif
          @endif
        </div>
      @endforeach
      <div class="sumrow"><span class="mut" id="sl">Belum ada tiket dipilih</span><b class="big" id="st">Rp 0</b></div>
      <form id="buyform" method="POST" action="{{ route('buy', $event) }}">@csrf<div id="inputs"></div></form>
      @auth
        <button class="btn p w" id="buy" form="buyform" style="margin-top:16px" disabled>{{ $event->is_war ? 'Masuk Antrean War Tiket' : 'Beli Tiket' }}</button>
      @else
        <a class="btn p w" href="{{ route('login') }}" style="margin-top:16px">Masuk untuk Membeli</a>
      @endauth
    </aside>
  </div>
  <div class="hd" style="margin-top:56px"><h2>Event Terkait</h2></div>
  <div class="grid">@foreach ($related as $e) @include('partials.card', ['e' => $e]) @endforeach</div>
</div>
@endsection
@push('js')
<script>window.VENUE=@json($venue)</script>
<script src="{{ asset('js/venue.js') }}"></script>
@endpush
