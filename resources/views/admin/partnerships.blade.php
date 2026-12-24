@extends('admin.layout', ['section' => 'kerjasama'])
@section('title', 'Pengajuan Kerja Sama')
@section('body')
<div class="seg">
  <a class="btn s {{ $status ? '' : 'p' }}" href="{{ route('admin.partnership') }}">Semua</a>
  @foreach (\App\Models\PartnershipApplication::STATUSES as $k => $l)<a class="btn s {{ $status === $k ? 'p' : '' }}" href="{{ route('admin.partnership', ['status' => $k]) }}">{{ $l }}</a>@endforeach
</div>
<div class="card tw"><table>
  <thead><tr><th>Masuk</th><th>Penyelenggara</th><th>Jenis Event</th><th>Tanggal Event</th><th>Status</th><th></th></tr></thead>
  <tbody>@forelse ($items as $a)
    <tr><td>{{ $a->created_at->translatedFormat('j M Y') }}</td><td>{{ $a->organizer_name }}</td><td>{{ $a->event_type }}</td><td>{{ $a->event_date->translatedFormat('j M Y') }}</td>
      <td><span class="badge {{ \App\Models\PartnershipApplication::BADGES[$a->status] }}">{{ \App\Models\PartnershipApplication::STATUSES[$a->status] }}</span></td>
      <td><a class="btn s" href="{{ route('admin.partnership.show', $a) }}">Detail</a></td></tr>
  @empty<tr><td colspan="6" class="mut">Belum ada pengajuan.</td></tr>@endforelse</tbody>
</table></div>
@endsection
