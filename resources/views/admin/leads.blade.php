@extends('admin.layout')
@section('title', 'Guide sign-ups')

@section('content')
@php $isOwner = auth()->user()->isOwner(); @endphp
<div class="page-head">
  <div>
    <h1>Guide sign-ups</h1>
    <p>People who asked for the free Found quick start and agreed to get emails from you. {{ $total }} in total.</p>
  </div>
  @if($isOwner && $total)
    <a class="btn btn-ghost" href="{{ route('admin.leads.export') }}"><i class="fa-solid fa-file-csv"></i> Download CSV</a>
  @endif
</div>

<div class="table-wrap">
  @if($leads->count())
    <div class="list">
      @foreach($leads as $l)
        <div class="list-row" style="padding:14px 16px">
          <div class="avatar">{{ mb_strtoupper(mb_substr($l->name ?: $l->email, 0, 1)) }}</div>
          <div class="grow" style="min-width:0">
            <strong>{{ $l->name ?: 'No name' }}</strong>
            <div class="small muted ellipsis">{{ $l->email }}</div>
          </div>
          <div style="display:flex;flex-direction:column;align-items:flex-end;gap:6px">
            <span class="small muted" title="{{ $l->created_at->format('M j, Y H:i') }}">{{ $l->created_at->diffForHumans(null, true) }} · {{ $l->downloads }} {{ \Illuminate\Support\Str::plural('download', $l->downloads) }}</span>
            <div style="display:flex;gap:6px">
              <a class="icon-btn" href="mailto:{{ $l->email }}" title="Email" aria-label="Email"><i class="fa-solid fa-envelope"></i></a>
              @if($isOwner)
                <form method="POST" action="{{ route('admin.leads.destroy', $l) }}" class="inline" data-confirm="Remove {{ $l->email }} from the list?">@csrf @method('DELETE')<button class="icon-btn" type="submit" title="Remove" aria-label="Remove"><i class="fa-solid fa-trash"></i></button></form>
              @endif
            </div>
          </div>
        </div>
      @endforeach
    </div>
    <div style="margin-top:16px">{{ $leads->links() }}</div>
  @else
    <div class="empty"><i class="fa-regular fa-file"></i>No sign-ups yet.</div>
  @endif
</div>
@endsection
