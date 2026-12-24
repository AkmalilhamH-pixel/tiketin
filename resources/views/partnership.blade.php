@extends('layouts.app')
@section('title', 'Kerjasama dengan Kami — TIKETIN')
@section('content')
<div class="wrap">
  <div class="phero">
    <span class="chip">Untuk Penyelenggara Event</span>
    <h1>Kerjasama dengan TIKETIN</h1>
    <p class="mut">Punya konser, festival, seminar, workshop, atau pameran? Jadilah partner kami dan jual tiketmu lewat TIKETIN. Ceritakan rencana acaramu, lalu tim kami akan meninjaunya.</p>
    <a class="btn p" href="#ajukan">Ajukan Kerja Sama</a>
  </div>

  <div class="hd"><h2>Keuntungan bermitra</h2></div>
  <div class="grid g3">
    @foreach ([
        'Penjualan tiket online' => 'Halaman event dengan poster, kategori tiket, harga, dan kuota yang jelas bagi pembeli.',
        'Antrean War Tiket' => 'Penjualan yang ramai diatur lewat nomor antrean agar pembelian lebih tertib.',
        'Kunci kursi saat bayar' => 'Tiket pilihan pembeli ditahan selama pembayaran sehingga tidak terjual dua kali.',
        'Denah venue interaktif' => 'Area standing, VIP, dan tribun dengan pratinjau pandangan ke panggung.',
        'E-tiket dengan kode' => 'Setiap pesanan lunas mendapat e-tiket bernomor unik untuk dicek di pintu masuk.',
        'Rekap penjualan' => 'Data transaksi, kuota, dan pendapatan tercatat di satu tempat.',
    ] as $judul => $isi)
      <div class="card pad"><h3 style="font-size:16px;margin-bottom:6px">{{ $judul }}</h3><p class="mut">{{ $isi }}</p></div>
    @endforeach
  </div>

  <div class="hd" style="margin-top:40px"><h2>Layanan untuk penyelenggara</h2></div>
  <div class="card pad steps3">
    <div><b>1. Pengajuan</b><p class="mut">Isi formulir dan lampirkan proposal bila ada.</p></div>
    <div><b>2. Peninjauan</b><p class="mut">Tim kami meninjau data lalu menghubungi penanggung jawab.</p></div>
    <div><b>3. Penyiapan penjualan</b><p class="mut">Setelah disetujui, disusun kategori tiket, kuota, dan denah venue.</p></div>
    <div><b>Biaya</b><p class="mut">Komisi platform 5% dari penjualan tiket.</p></div>
  </div>

  <div class="card pad pform" id="ajukan">
    <h2 style="font-size:22px">Formulir Pengajuan Kerja Sama</h2>
    <p class="mut sm">Kolom bertanda * wajib diisi.</p>
    @if (session('ok'))<div class="note ok" role="status"><b>{{ session('ok') }}</b> Tim kami akan menghubungi email atau WhatsApp yang kamu cantumkan.</div>@endif
    @if ($errors->any())<div class="note er" role="alert"><b>Periksa kembali isian berikut:</b><ul>@foreach ($errors->all() as $m)<li>{{ $m }}</li>@endforeach</ul></div>@endif

    <form method="POST" action="{{ route('partnership.store') }}" enctype="multipart/form-data" class="fgrid">@csrf
      @foreach ([
          ['organizer_name', 'Nama penyelenggara *', 'text', 'required maxlength=120'],
          ['company', 'Nama perusahaan / komunitas (opsional)', 'text', 'maxlength=150'],
          ['contact_name', 'Nama penanggung jawab *', 'text', 'required maxlength=100'],
          ['email', 'Email aktif *', 'email', 'required'],
          ['whatsapp', 'Nomor WhatsApp *', 'tel', 'required placeholder=081234567890'],
      ] as [$name, $label, $type, $attr])
        <div class="fld"><label for="{{ $name }}">{{ $label }}</label><input class="inp" id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" {{ $attr }}></div>
      @endforeach
      <div class="fld"><label for="event_type">Jenis event *</label>
        <select class="inp" id="event_type" name="event_type" required><option value="">Pilih jenis event</option>
          @foreach (\App\Models\PartnershipApplication::EVENT_TYPES as $t)<option @selected(old('event_type') === $t)>{{ $t }}</option>@endforeach
        </select></div>
      <div class="fld"><label for="expected_visitors">Perkiraan jumlah pengunjung *</label><input class="inp" id="expected_visitors" name="expected_visitors" type="number" min="1" value="{{ old('expected_visitors') }}" required></div>
      <div class="fld"><label for="event_date">Tanggal pelaksanaan *</label><input class="inp" id="event_date" name="event_date" type="date" min="{{ now()->toDateString() }}" value="{{ old('event_date') }}" required></div>
      <div class="fld full"><label for="location">Lokasi event *</label><input class="inp" id="location" name="location" maxlength="200" value="{{ old('location') }}" required></div>
      <div class="fld full"><label for="description">Deskripsi / informasi tambahan</label><textarea class="inp" id="description" name="description" rows="5" maxlength="3000">{{ old('description') }}</textarea></div>
      <div class="fld full"><label for="document">Proposal / dokumen pendukung (opsional)</label><input id="document" name="document" type="file" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.jpeg,.png"><div class="mut sm">PDF, DOC, PPT, JPG, atau PNG. Maksimal 5 MB.</div></div>
      <div class="full"><button class="btn p">Ajukan Kerja Sama</button></div>
    </form>
  </div>
</div>
@endsection
