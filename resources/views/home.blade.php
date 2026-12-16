@extends('layouts.app')
@section('content')
<div class="band"><div class="wrap hero">
  <div>
    <span class="chip">Platform Tiket Event Resmi</span>
    <h1>Temukan Event Seru, Beli Tiketnya di TIKETIN</h1>
    <p class="mut" style="max-width:460px">Jelajahi konser, festival, seminar, hingga workshop kreatif di berbagai kota Indonesia — lengkap dengan pratinjau pandangan dari kursi dan antrean yang transparan.</p>
    <div class="row" style="margin-top:24px"><a class="btn p" href="{{ route('explore') }}">Jelajahi Semua Event</a><a class="btn" href="{{ route('tickets') }}">Tiket Saya</a></div>
  </div>
  <a class="img" href="{{ route('event', 1) }}">
    <div class="ph" style="height:340px;font-size:72px">♪</div>
    <div class="row" style="padding:16px 20px"><div><span class="pri sm" style="font-weight:600">Sorotan Utama • Mode War Tiket</span><div style="font-weight:600;font-size:17px">Simfoni Senja Jakarta 2026 — Balai Sarbini</div></div><span class="sp"></span><b class="pri">Mulai Rp 250.000</b></div>
  </a>
</div></div>

<section class="sec"><div class="wrap">
  <div class="hd"><h2>Kategori Event</h2><a href="{{ route('explore') }}">Lihat Semua Kategori</a></div>
  <div class="grid g6">
    @foreach (['Konser' => '♪', 'Festival' => '✦', 'Seminar' => '▣', 'Workshop' => '✎', 'Pameran' => '◐', 'Talkshow' => '◉'] as $c => $i)
      <a class="card cat" href="{{ route('explore', ['c' => $c]) }}"><i>{{ $i }}</i>{{ $c }}</a>
    @endforeach
  </div>
</div></section>

@foreach (['Event Pilihan' => $pilihan, 'Event Terdekat' => $terdekat, 'Event Populer' => $populer, 'Event Terbaru' => $terbaru] as $judul => $list)
  <section class="sec {{ $loop->iteration == 3 ? 'alt' : '' }}"><div class="wrap">
    <div class="hd"><h2>{{ $judul }}</h2><a href="{{ route('explore') }}">Lihat Semua</a></div>
    <div class="grid">@foreach ($list as $e) @include('partials.card', ['e' => $e]) @endforeach</div>
  </div></section>
@endforeach
@endsection
