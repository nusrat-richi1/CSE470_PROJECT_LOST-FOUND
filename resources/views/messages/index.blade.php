<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Messages</title>

  <!-- Page-scoped styles (frontend only; backend untouched) -->
  <style>
    .msgindex .shell{ max-width:1000px; margin:24px auto; padding:0 16px; }
    .msgindex h1{ margin:0 0 12px 0; color:var(--text-0); }

    /* Card wrapper */
    .msgindex .card{
      background:#fff; border:1px solid var(--border); border-radius:16px;
      box-shadow: var(--shadow); padding:14px;
    }

    .msgindex .muted{ color:var(--muted); }

    /* Table */
    .msgindex table{ width:100%; border-collapse:collapse; }
    .msgindex th{ background:var(--primary-50); color:var(--text-0); font-weight:700; }
    .msgindex th, .msgindex td{ border:1px solid var(--border); padding:12px; vertical-align:top; text-align:left; }
    .msgindex tbody tr:hover{ background:var(--primary-50); }

    /* Badge */
    .msgindex .badge{
      display:inline-block; padding:4px 10px; border-radius:999px;
      border:1px solid var(--primary-200); background:var(--primary-100);
      color:var(--primary-800); font-size:12px; font-weight:800;
    }

    /* Row link styling */
    .msgindex a.thread{
      color:var(--primary-800); font-weight:800; text-decoration:none;
    }
    .msgindex a.thread:hover{ color:var(--primary-600); text-decoration:underline; }

    /* Pagination spacing */
    .msgindex .pager{ margin-top:12px; }
  </style>

  <!-- Theme (colors) -->
  <link rel="stylesheet" href="{{ asset('css/blue-theme.css') }}">
</head>
<body class="msgindex">
@include('partials.topbar')

<div class="shell">
  <h1>Inbox</h1>

  <div class="card">
    <table>
      <thead>
        <tr><th>Conversation</th><th>Last Message</th><th>Unread</th></tr>
      </thead>
      <tbody>
        @forelse($conversations as $c)
          @php
            $mePivot   = $c->participants->firstWhere('id',$userId)?->pivot;
            $lastRead  = $mePivot?->last_read_at;
            $others    = $c->participants->where('id','!=',$userId)->pluck('name')->join(', ');
            $latest    = $c->messages->sortByDesc('created_at')->first();
            $unread    = $c->messages
                            ->where('user_id','!=',$userId)
                            ->filter(fn($m)=> is_null($lastRead) || $m->created_at->gt($lastRead))
                            ->count();
          @endphp
          <tr>
            <td>
              <a class="thread" href="{{ route('messages.show', $c) }}">
                With: {{ $others ?: 'Unknown' }}
                @if($c->item)
                  — about: <strong>{{ $c->item->title }}</strong>
                @endif
              </a>
            </td>
            <td>
              @if($latest)
                <div><strong>{{ $latest->user?->name }}:</strong> {{ \Illuminate\Support\Str::limit($latest->body, 120) }}</div>
                <div class="muted">{{ $latest->created_at->diffForHumans() }}</div>
              @else
                <span class="muted">No messages yet</span>
              @endif
            </td>
            <td>
              @if($unread > 0)
                <span class="badge">{{ $unread }}</span>
              @else
                <span class="muted">0</span>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="3">No conversations.</td></tr>
        @endforelse
      </tbody>
    </table>

    <div class="pager">
      {{ $conversations->links() }}
    </div>
  </div>
</div>
</body>
</html>
