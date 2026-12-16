@extends('layouts.app')
@section('title', 'Tiket Saya — TIKETIN')
@section('content')
<div class="wrap"><div class="acc">
  <aside class="card pad side" style="align-self:start">
    <div class="row" style="padding-bottom:16px;border-bottom:1px solid var(--line);margin-bottom:12px"><span class="av l">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span><div><b>{{ auth()->user()->name }}</b><div class="mut sm">{{ auth()->user()->email }}</div></div></div>
    <a href="{{ route('tickets') }}" class="on">Tiket Saya</a>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn w" style="margin-top:12px">Keluar</button></form>
  </aside>
  <div class="card pad"><h1 style="font-size:28px">Tiket Saya</h1>
    <div class="tabs"><a class="{{ request('f') ? '' : 'on' }}" href="{{ route('tickets') }}">Semua ({{ $all }})</a><a class="{{ request('f') === 'a' ? 'on' : '' }}" href="{{ route('tickets', ['f' => 'a']) }}">Aktif ({{ $active }})</a><a class="{{ request('f') === 's' ? 'on' : '' }}" href="{{ route('tickets', ['f' => 's']) }}">Selesai ({{ $finished }})</a></div>
    @forelse ($orders as $o)
      <div class="tr {{ $o->event->starts_at->isPast() ? 'done' : '' }}"><div class="thumb" style="width:96px;height:96px">{{ $o->event->icon }}</div>
        <div style="flex:1"><span class="mono sm mut">{{ $o->code }}</span> <span class="badge ok">{{ $o->event->starts_at->isPast() ? 'Selesai' : 'Lunas • Aktif' }}</span>
          <h3>{{ $o->event->title }}</h3><div class="mut sm">{{ $o->event->starts_at->translatedFormat('j M Y') }} • {{ $o->event->venue }}, {{ $o->event->city }}</div>
          <b class="pri sm">Kursi {{ $o->seats->pluck('label')->join(', ') }}</b></div>
        <a class="btn p" href="{{ route('ticket', $o) }}">Lihat E-Tiket</a></div>
    @empty <p class="mut">Belum ada tiket di sini. Jelajahi event dan pesan tiket pertamamu.</p> @endforelse
  </div>
</div></div>
@endsection
