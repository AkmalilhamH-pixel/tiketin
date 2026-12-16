@extends('layouts.app')
@section('title', 'Checkout — TIKETIN')
@section('content')
@include('partials.steps', ['n' => 1, 'order' => $order])
<div class="cl"><h1>Checkout Pemesanan Tiket</h1>
  <div>
    <div class="card pad row" style="gap:20px;margin-bottom:24px"><div class="thumb">{{ $order->event->icon }}</div>
      <div><span class="pri sm">Event Dipilih</span><h3 style="font-size:20px">{{ $order->event->title }}</h3>
        <div class="mut sm">{{ $order->event->starts_at->translatedFormat('l, j F Y') }} • {{ $order->event->venue }}, {{ $order->event->city }}</div>
        <b class="sm">Kursi: {{ $order->seats->pluck('label')->join(', ') }}</b></div></div>
    <form class="card pad" id="cf" method="POST" action="{{ route('checkout.save', $order) }}">@csrf
      <h3 style="font-size:20px">Data Pemesan</h3><p class="mut sm">Pastikan data sesuai identitas resmi. E-tiket akan dikirimkan ke email Anda.</p>
      <div class="fld"><label>Nama Lengkap</label><input class="inp" name="buyer_name" required value="{{ old('buyer_name', $order->buyer_name) }}"></div>
      <div class="fld"><label>Alamat Email</label><input class="inp" type="email" name="buyer_email" required value="{{ old('buyer_email', $order->buyer_email) }}"></div>
      <div class="fld"><label>Nomor Telepon (WhatsApp)</label><input class="inp" name="buyer_phone" required value="{{ old('buyer_phone', $order->buyer_phone) }}"></div>
      @if ($errors->any())<p class="sm" style="color:var(--er);margin-top:10px">{{ $errors->first() }}</p>@endif
    </form>
  </div>
  <aside class="card pad"><h3 style="font-size:20px;margin-bottom:12px">Ringkasan Pesanan</h3>
    @include('partials.lines', ['order' => $order])
    <button class="btn p w" form="cf" style="margin-top:14px">Lanjutkan Pembayaran</button></aside>
</div>
@endsection
