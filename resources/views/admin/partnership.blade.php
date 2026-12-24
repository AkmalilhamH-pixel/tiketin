@extends('admin.layout', ['section' => 'kerjasama'])
@section('title', 'Detail Pengajuan')
@section('body')
<p style="margin-bottom:16px"><a class="pri" href="{{ route('admin.partnership') }}">← Kembali ke daftar</a></p>
<div class="card pad">
  <h2 style="font-size:20px">{{ $a->organizer_name }}</h2>
  <div class="kv">
    @foreach (['Perusahaan / komunitas' => $a->company ?: '-', 'Penanggung jawab' => $a->contact_name, 'Email' => $a->email, 'WhatsApp' => $a->whatsapp,
        'Jenis event' => $a->event_type, 'Perkiraan pengunjung' => number_format($a->expected_visitors, 0, ',', '.'),
        'Tanggal pelaksanaan' => $a->event_date->translatedFormat('j F Y'), 'Lokasi' => $a->location] as $l => $v)
      <div><small>{{ $l }}</small>{{ $v }}</div>
    @endforeach
  </div>
  <p style="margin-top:18px"><b class="sm">Deskripsi</b><br><span style="white-space:pre-line">{{ $a->description ?: '-' }}</span></p>
  <p style="margin-top:14px"><b class="sm">Dokumen</b><br>
    @if ($a->document_path)<a class="pri" href="{{ route('admin.partnership.document', $a) }}">Unduh {{ $a->document_name }}</a>@else - @endif</p>
  <form method="POST" action="{{ route('admin.partnership.update', $a) }}" class="row" style="margin-top:22px">@csrf @method('PATCH')
    <label for="status"><b>Status</b></label>
    <select class="inp" id="status" name="status" style="width:180px">
      @foreach (\App\Models\PartnershipApplication::STATUSES as $k => $l)<option value="{{ $k }}" @selected($a->status === $k)>{{ $l }}</option>@endforeach
    </select>
    <button class="btn p">Simpan Status</button>
  </form>
</div>
@endsection
