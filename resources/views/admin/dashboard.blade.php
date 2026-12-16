@extends('admin.layout', ['section' => null])
@section('title', 'Dashboard Ringkasan')
@section('body')
<div class="kpi">@foreach ($kpi as [$l, $v])<div class="card"><span class="mut sm" style="font-weight:600">{{ $l }}</span><b>{{ $v }}</b></div>@endforeach</div>
<div class="card"><div class="hd" style="padding:20px 24px 0"><h3>Transaksi Terbaru</h3><a href="{{ route('admin', 'transaksi') }}">Lihat Semua</a></div>
  <div class="tw"><table><thead><tr><th>No. Pesanan</th><th>Pembeli</th><th>Event</th><th>Total</th><th>Status</th></tr></thead><tbody>
    @foreach ($orders as $o)<tr><td class="mono">{{ $o->code }}</td><td>{{ $o->buyer_name }}</td><td>{{ $o->event->title }}</td><td>@rp($o->total)</td>
      <td><span class="badge {{ ['paid' => 'ok', 'pending' => 'wa', 'expired' => 'er'][$o->status] }}">{{ ucfirst($o->status) }}</span></td></tr>@endforeach
  </tbody></table></div></div>
@endsection
