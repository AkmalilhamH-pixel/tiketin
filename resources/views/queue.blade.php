@extends('layouts.app')
@section('title', 'Antrean War Tiket — TIKETIN')
@section('content')
<div class="wrap">
  <div class="card q" id="queue" data-url="{{ route('queue.status', $entry) }}">
    <span class="chip">Mode War Tiket</span>
    <h2 style="font-size:22px;margin:14px 0 4px">{{ $entry->event->title }}</h2>
    <p class="mut">Tetap di halaman ini. Nomor urutmu tersimpan di server, jadi aman kalau halaman tidak sengaja disegarkan.</p>
    <p class="mut" style="margin-top:28px">Nomor antreanmu</p>
    <div class="no">#{{ $entry->number }}</div>
    <div class="bar"><i id="qb" style="width:0"></i></div>
    <div class="stats">
      <div><b id="qa">–</b><span class="mut sm">Antrean di depanmu</span></div>
      <div><b id="qe">–</b><span class="mut sm">Estimasi waktu tunggu</span></div>
      <div><b id="qs">Menunggu</b><span class="mut sm">Status</span></div>
    </div>
    <p class="sm mut" style="margin-top:20px">Begitu giliranmu tiba, kursi pilihanmu dikunci selama <b>{{ config('tiketin.lock_minutes') }} menit</b> agar tidak diambil orang lain saat kamu membayar.</p>
    <a class="btn" style="margin-top:20px" href="{{ route('event', $entry->event_id) }}">Kembali ke event</a>
  </div>
</div>
@endsection
