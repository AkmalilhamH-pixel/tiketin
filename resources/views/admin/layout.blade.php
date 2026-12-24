<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') — TIKETIN Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">
<script>document.documentElement.dataset.theme=localStorage.getItem('tk_theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light')</script>
</head>
<body>
<div class="adm">
  <aside class="sb">
    <a class="logo" href="{{ route('home') }}"><i>▤</i>TIKETIN</a><span class="mut sm" style="margin:2px 0 0 46px">Admin Panel</span>
    <nav>
      @foreach ([null => 'Dashboard', 'event' => 'Kelola Event', 'penyelenggara' => 'Data Penyelenggara', 'kuota' => 'Kategori dan Kuota Tiket', 'transaksi' => 'Transaksi', 'pengguna' => 'Data Pengguna', 'laporan' => 'Laporan Penjualan'] as $k => $l)
        <a href="{{ route('admin', $k) }}" class="{{ request()->routeIs('admin') && ($section ?? null) == $k ? 'on' : '' }}">{{ $l }}</a>
      @endforeach
      <a href="{{ route('admin.partnership') }}" class="{{ request()->routeIs('admin.partnership*') ? 'on' : '' }}">Pengajuan Kerja Sama</a>
    </nav>
    <a href="{{ route('home') }}" class="mut" style="padding:10px 14px">← Keluar ke situs</a>
  </aside>
  <div class="am">
    <div class="ah"><h1>@yield('title')</h1><span class="sp"></span><button class="theme" id="th" aria-label="Ganti mode">☾</button>
      <span class="av" style="background:var(--pri);color:var(--on)">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span><div><b>{{ auth()->user()->name }}</b><div class="mut sm">Super Admin</div></div></div>
    <div class="ab">@yield('body')</div>
  </div>
</div>
<div id="toast" role="status"></div>
<script>window.FLASH=@json(session('ok'))</script>
<script src="{{ asset('js/tiketin.js') }}"></script>
</body>
</html>
