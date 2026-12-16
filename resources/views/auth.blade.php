@extends('layouts.app')
@section('title', 'Masuk — TIKETIN')
@section('content')
<div class="wrap">
  <div style="text-align:center;margin-top:48px"><h1 style="font-size:30px">Selamat Datang di TIKETIN</h1><p class="mut">Masuk ke akun Anda atau daftar akun baru untuk mulai membeli tiket event favorit.</p></div>
  <div class="auth">
    <form class="card pad" method="POST" action="{{ route('login') }}" style="align-self:start">@csrf
      <h2>Masuk</h2><p class="mut sm">Demo: risma@email.com / password</p>
      <div class="fld"><label>Email</label><input class="inp" type="email" name="email" required value="{{ old('email') }}" placeholder="nama@email.com"></div>
      <div class="fld"><label>Kata Sandi</label><input class="inp" type="password" name="password" required placeholder="Masukkan kata sandi"></div>
      @error('email')<p class="sm" style="color:var(--er);margin-top:8px">{{ $message }}</p>@enderror
      <div class="row" style="margin:14px 0"><label class="row sm mut"><input type="checkbox" name="remember" value="1"> Ingat saya</label></div>
      <button class="btn p w">Masuk</button>
    </form>
    <form class="card pad" method="POST" action="{{ route('register') }}">@csrf
      <h2>Daftar Akun Baru</h2><p class="mut sm">Buat akun TIKETIN untuk akses cepat ke e-tiket Anda.</p>
      @foreach (['name' => ['Nama Lengkap', 'text'], 'email' => ['Email', 'email'], 'phone' => ['Nomor Telepon', 'text'], 'password' => ['Kata Sandi (min. 8 karakter)', 'password']] as $f => [$l, $t])
        <div class="fld"><label>{{ $l }}</label><input class="inp" type="{{ $t }}" name="{{ $f }}" required value="{{ $t === 'password' ? '' : old($f) }}">
          @if ($errors->register->has($f))<p class="sm" style="color:var(--er)">{{ $errors->register->first($f) }}</p>@endif</div>
      @endforeach
      <button class="btn p w" style="margin-top:18px">Daftar</button>
    </form>
  </div>
</div>
@endsection
