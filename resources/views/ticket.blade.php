@extends('layouts.app')
@section('title', 'E-Tiket — TIKETIN')
@section('content')
<div class="wrap"><div class="row" style="padding:24px 0"><a href="{{ route('tickets') }}" class="mut" style="font-weight:600">← Kembali ke Tiket Saya</a><span class="sp"></span><button class="btn p" onclick="print()">Unduh E-Tiket</button></div></div>
<div class="card tk" style="margin-top:0">
  <div class="h"><div><b style="font-size:18px">TIKETIN E-TIKET RESMI</b><div class="sm" style="opacity:.85">Tunjukkan kode QR ini kepada petugas di pintu masuk</div></div><span class="badge ok">Tiket Aktif • Valid</span></div>
  <div class="bd">
    <div>
      <div class="row" style="gap:18px"><div class="thumb" style="width:96px;height:96px">{{ $order->event->icon }}</div><div><span class="pri sm">{{ $order->event->category }}</span><h2 style="font-size:26px;line-height:1.25">{{ $order->event->title }}</h2></div></div>
      <div class="kv"><div><small>Nama Pemegang Tiket</small><b>{{ $order->buyer_name }}</b></div><div><small>Nomor Pesanan</small><span class="mono">{{ $order->code }}</span></div>
        <div><small>Kategori Tiket</small><b class="pri">{{ $order->seats->pluck('tier.name')->unique()->join(', ') }} ({{ $order->seats->count() }} tiket)</b></div>
        <div><small>Tanggal & Waktu</small>{{ $order->event->starts_at->translatedFormat('l, j F Y') }} • 19:00 WIB</div></div>
      <div class="kv"><div><small>Kursi</small><b>{{ $order->seats->pluck('label')->join(', ') }}</b></div><div><small>Lokasi Venue</small>{{ $order->event->venue }}, {{ $order->event->city }}</div></div>
    </div>
    <div class="qr"><div data-qr="{{ $order->code }}"></div><div class="mono" style="margin-top:12px">{{ $order->code }}</div><div class="sm mut">Pindai kode QR saat memasuki area event</div></div>
  </div>
</div>
@endsection
