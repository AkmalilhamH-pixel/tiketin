@extends('admin.layout')
@section('title', $title)
@section('body')
<div class="card tw"><table>
  <thead><tr>@foreach ($head as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
  <tbody>@forelse ($rows as $r)<tr>@foreach ($r as $c)<td>{{ $c }}</td>@endforeach</tr>@empty<tr><td colspan="{{ count($head) }}" class="mut">Belum ada data.</td></tr>@endforelse</tbody>
</table></div>
@endsection
