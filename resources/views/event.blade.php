@extends('layouts.app')
@section('title', $event->title.' — TIKETIN')
@section('content')
<div class="wrap">
  <div class="crumb"><a href="{{ route('home') }}">Beranda</a> / <a href="{{ route('explore', ['c' => $event->category]) }}">{{ $event->category }}</a> / {{ $event->title }}</div>
  <div class="dl">
    <div class="d">
      <div class="poster ph">{{ $event->icon }}</div>
      <div style="margin-top:24px"><span class="chip">{{ $event->category }}</span></div>
      <h1 style="font-size:32px;margin:12px 0">{{ $event->title }}</h1>
      <div class="info">
        <div><b class="sm">Tanggal & Waktu</b><br>{{ $event->starts_at->translatedFormat('l, j F Y') }} • 19:00 – 22:30 WIB</div>
        <div><b class="sm">Lokasi & Alamat</b><br>{{ $event->venue }}, {{ $event->city }}</div>
      </div>
      <div class="row"><span class="av l" style="background:var(--tint);color:var(--pri)">{{ strtoupper(substr($event->organizer, 0, 2)) }}</span>
        <div><span class="mut sm">Diselenggarakan oleh</span><br><b>{{ $event->organizer }}</b> <span class="pri sm">• Penyelenggara Terverifikasi</span></div></div>

      {{-- ===== DENAH KURSI + PRATINJAU VIEW ===== --}}
      <section class="card pv" id="pv">
        <div class="row"><h3 style="font-size:18px">Pilih Kursi & Pratinjau View</h3><span class="sp"></span><span class="chip">Lihat sebelum membeli</span></div>
        @if ($mine)
          <div class="war"><b>⏱</b><div>Kamu sedang menahan kursi <b>{{ $mine->seats->pluck('label')->join(', ') }}</b>. <a href="{{ route('checkout', $mine) }}" style="text-decoration:underline;font-weight:600">Lanjutkan pembayaran</a></div></div>
        @endif
        <div class="pvview"><div id="sv"></div><p class="mut" style="margin-top:10px" id="sd">Arahkan kursor atau ketuk kursi untuk melihat pandangan dari posisi itu.</p></div>
        <div class="seatmap">
          <div class="stagebar">PANGGUNG</div>
          @foreach ($event->tiers->sortBy('zone') as $t)
            <div class="zl"><span>{{ $t->name }}</span><span>@rp($t->price)</span></div>
            @foreach ($seats->where('tier_id', $t->id)->groupBy('row') as $row => $rs)
              <div class="sr"><b>{{ $row }}</b>
                @foreach ($rs as $s)
                  @php
                    $st = $s->status === 'sold' ? 'taken'
                        : ($s->status === 'locked' ? (($mine && $s->order_id === $mine->id) ? 'mine' : 'held') : 'free');
                  @endphp
                  <button type="button" class="seat {{ $st }} {{ $loop->iteration === intdiv($s->cols, 2) ? 'gap' : '' }}"
                    data-id="{{ $s->id }}" data-label="{{ $s->label }}" data-tier="{{ $t->id }}" data-z="{{ $t->zone }}"
                    data-g="{{ $s->g }}" data-n="{{ $s->number }}" data-cols="{{ $s->cols }}" data-price="{{ $t->price }}"
                    aria-label="Kursi {{ $s->label }}, {{ ['free' => 'tersedia', 'taken' => 'terjual', 'held' => 'sedang ditahan', 'mine' => 'ditahan untukmu'][$st] }}">{{ $s->number }}</button>
                @endforeach
              </div>
            @endforeach
          @endforeach
          <div class="leg"><span><i style="background:var(--card)"></i>Tersedia</span><span><i style="background:var(--pri)"></i>Dipilih</span><span><i style="background:var(--wabg)"></i>Ditahan pembeli lain</span><span><i style="background:var(--gr)"></i>Terjual</span><span><i style="background:var(--okbg);border-color:var(--ok)"></i>Ditahan untukmu</span></div>
          <p class="sm" id="picked" style="margin-top:10px"></p>
        </div>
      </section>

      <h3>Deskripsi Event</h3>
      <p>{{ $event->title }} menghadirkan pengalaman terbaik di {{ $event->venue }}. Nikmati rangkaian acara pilihan dengan tata suara dan tata cahaya berstandar profesional.</p>
      <h3>Syarat & Ketentuan</h3>
      <ul><li>Satu e-tiket berlaku untuk satu orang dan wajib dipindai di pintu masuk utama.</li><li>Wajib menunjukkan kartu identitas resmi yang sesuai dengan nama pemesan.</li><li>Tiket yang sudah dibeli tidak dapat dikembalikan atau ditukar jadwal.</li><li>Kursi yang kamu pilih dikunci {{ config('tiketin.lock_minutes') }} menit setelah menekan tombol beli.</li></ul>
    </div>

    <aside class="card tiers">
      <div class="row"><h3 style="font-size:20px">Pilih Kategori Tiket</h3><span class="sp"></span><span class="sm" style="font-weight:600">{{ $event->tiers->count() }} Kategori</span></div>
      @if ($event->is_war)
        <div class="war"><b>⚡</b><div><b>Mode War Tiket aktif.</b> Kamu akan masuk antrean dengan nomor urut dan estimasi waktu. Setelah giliranmu tiba, kursi dikunci {{ config('tiketin.lock_minutes') }} menit untuk pembayaran.</div></div>
      @endif
      @foreach ($event->tiers->sortBy('price') as $t)
        @php $left = $seats->where('tier_id', $t->id)->where('status', 'available')->count(); @endphp
        <div class="tier {{ $left ? '' : 'off' }}" data-tier="{{ $t->id }}" data-z="{{ $t->zone }}">
          <div style="flex:1"><div class="n">{{ $t->name }} @unless($left)<span class="badge">Habis</span>@endunless</div>
            <div class="mut sm">{{ $left ? "Tersedia $left kursi • {$t->note}" : "{$t->note} • 0 tersisa" }}</div><b>@rp($t->price)</b></div>
          @if ($left)<span class="badge cnt">Pilih kursi</span>@endif
        </div>
      @endforeach
      <div class="sumrow"><span class="mut" id="sl">Belum ada kursi dipilih</span><b class="big" id="st">Rp 0</b></div>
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
