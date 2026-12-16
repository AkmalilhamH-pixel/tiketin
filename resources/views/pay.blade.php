@extends('layouts.app')
@section('title', 'Pembayaran — TIKETIN')
@section('content')
@include('partials.steps', ['n' => 2, 'order' => $order])
<div class="cl" style="margin-top:24px">
  <div class="card pad row" style="grid-column:1/-1">
    <div><span class="sm mut">Nomor Pesanan</span><div class="mono" style="font-size:16px">{{ $order->code }}</div></div><span class="sp"></span>
    <div style="text-align:right"><span class="sm mut">Batas Waktu Pembayaran</span><div style="font-weight:600">{{ $order->expires_at->format('H:i') }} WIB</div></div><span class="badge wa">Menunggu Pembayaran</span></div>
  <form method="POST" action="{{ route('pay.confirm', $order) }}" id="payf" class="card pad">@csrf
    <h3 style="font-size:20px">Pilih Metode Pembayaran</h3>
    <input type="hidden" name="method" id="method" value="bank">
    <div class="meth" id="mt"><button type="button" data-m="bank" class="on">Bank Transfer</button><button type="button" data-m="ewallet">E-Wallet</button><button type="button" data-m="qris">QRIS</button></div>
    <div class="ins" id="mi"></div>
  </form>
  <aside class="card pad"><h3 style="font-size:20px;margin-bottom:12px">Ringkasan Pembayaran</h3>
    <div class="row" style="padding-bottom:14px"><div class="thumb" style="width:52px;height:52px">{{ $order->event->icon }}</div><div><b>{{ $order->event->title }}</b><div class="mut sm">Kursi {{ $order->seats->pluck('label')->join(', ') }}</div></div></div>
    @include('partials.lines', ['order' => $order])
    <button class="btn p w" form="payf" style="margin-top:14px">Saya Sudah Membayar</button></aside>
</div>
@endsection
@push('js')<script>TK.payMethods('{{ $order->code }}')</script>@endpush
