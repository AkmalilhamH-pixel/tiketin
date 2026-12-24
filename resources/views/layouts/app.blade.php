<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'TIKETIN — Tiket Event Tanpa Panik')</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<script>document.documentElement.dataset.theme=localStorage.getItem('tk_theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light')</script>
</head>
<body>
<header class="top"><div class="wrap">
  <a class="logo" href="{{ route('home') }}"><i>▤</i>TIKETIN</a>
  <nav class="nav">
    <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'on' : '' }}">Beranda</a>
    <a href="{{ route('explore') }}" class="{{ request()->routeIs('explore') ? 'on' : '' }}">Jelajahi Event</a>
    <a href="{{ route('partnership') }}" class="{{ request()->routeIs('partnership') ? 'on' : '' }}">Kerjasama dengan Kami</a>
  </nav>
  <form class="search" action="{{ route('explore') }}"><input name="q" value="{{ request('q') }}" placeholder="Cari event yang ingin kamu kunjungi" aria-label="Cari event"></form>
  <div class="row" style="margin-left:auto">
    <button class="theme" id="th" aria-label="Ganti mode gelap/terang">☾</button>
    @auth
      <a class="row" href="{{ route('tickets') }}"><span class="av">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span><b>{{ auth()->user()->name }}</b></a>
    @else
      <a class="btn" href="{{ route('login') }}">Masuk</a><a class="btn p" href="{{ route('login') }}">Daftar</a>
    @endauth
  </div>
</div></header>

@yield('content')

<footer><div class="wrap">
  <div class="cols">
    <div><a class="logo" href="{{ route('home') }}"><i>▤</i>TIKETIN</a><p class="mut" style="margin-top:12px;max-width:340px">Platform penemuan dan pembelian tiket event resmi di Indonesia untuk konser, festival, seminar, workshop, pameran, dan talkshow.</p></div>
    <div><h4>About Us</h4><ul><li>Tentang TIKETIN</li><li><a href="{{ route('partnership') }}">Kerjasama dengan Kami</a></li><li>Karier</li></ul></div>
    <div><h4>Bantuan</h4><ul><li>Pusat Bantuan & FAQ</li><li>Cara Pembelian Tiket</li><li>Syarat & Ketentuan</li></ul></div>
    <div><h4>Kontak</h4><ul><li>halo@tiketin.id</li><li>+62 21 5088 1234</li></ul></div>
  </div>
  <div class="copy"><span>© 2026 TIKETIN Indonesia. Seluruh hak cipta dilindungi.</span>
    @auth <span class="row">@if(auth()->user()->is_admin)<a href="{{ route('admin') }}">Panel Admin</a>@endif
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn s">Keluar</button></form></span> @endauth
  </div>
</div></footer>

<div id="toast" role="status"></div>
<script>window.FLASH=@json(session('err') ?? session('ok'))</script>
<script src="{{ asset('js/tiketin.js') }}"></script>
@stack('js')
</body>
</html>
