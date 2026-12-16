@extends('layouts.app')
@section('title', 'Jelajahi Event — TIKETIN')
@section('content')
<form method="GET" class="wrap">
  <div class="row" style="padding:36px 0 24px;border-bottom:1px solid var(--line);margin-bottom:32px">
    <div><h1 style="font-size:32px">Jelajahi Semua Event</h1><p class="mut">Menampilkan {{ $events->total() }} event pilihan yang sedang tersedia di seluruh Indonesia.</p></div>
    <span class="sp"></span>
    <label class="mut sm">Urutkan:&nbsp;
      <select name="sort" class="inp" style="width:170px;display:inline-block" onchange="this.form.submit()">
        @foreach (['' => 'Terpopuler', 'd' => 'Terdekat', 'lo' => 'Harga terendah', 'hi' => 'Harga tertinggi'] as $v => $l)
          <option value="{{ $v }}" @selected(request('sort') === $v)>{{ $l }}</option>
        @endforeach
      </select>
    </label>
  </div>
  <input type="hidden" name="q" value="{{ request('q') }}">
  <div class="layout">
    <aside class="card filter">
      <div class="row"><h3>Filter Event</h3><span class="sp"></span><a href="{{ route('explore') }}" class="pri sm" style="font-weight:600">Reset</a></div>
      <h4>Kategori Event</h4>
      @foreach (['' => 'Semua Kategori', 'Konser' => 'Konser', 'Festival' => 'Festival', 'Seminar' => 'Seminar', 'Workshop' => 'Workshop', 'Pameran' => 'Pameran', 'Talkshow' => 'Talkshow'] as $v => $l)
        <label><input type="radio" name="c" value="{{ $v }}" @checked((string) request('c') === (string) $v) onchange="this.form.submit()">{{ $l }}</label>
      @endforeach
      <h4>Kota</h4>
      <select name="city" onchange="this.form.submit()"><option value="">Semua Kota</option>
        @foreach ($cities as $c)<option @selected(request('city') === $c)>{{ $c }}</option>@endforeach
      </select>
      <h4>Harga Tiket</h4>
      @foreach (['' => 'Semua Harga', 'a' => 'Di bawah Rp 150.000', 'b' => 'Rp 150.000 – Rp 350.000', 'c' => 'Di atas Rp 350.000'] as $v => $l)
        <label><input type="radio" name="p" value="{{ $v }}" @checked((string) request('p') === (string) $v) onchange="this.form.submit()">{{ $l }}</label>
      @endforeach
    </aside>
    <div>
      <div class="grid g3">
        @forelse ($events as $e) @include('partials.card', ['e' => $e]) @empty <p class="mut">Belum ada event yang cocok. Coba ubah filter atau kata kunci.</p> @endforelse
      </div>
      @if ($events->lastPage() > 1)
        <div class="pg">@foreach ($events->getUrlRange(1, $events->lastPage()) as $n => $url)
          <a class="btn s {{ $n == $events->currentPage() ? 'on' : '' }}" href="{{ $url }}">{{ $n }}</a>
        @endforeach</div>
      @endif
    </div>
  </div>
</form>
@endsection
