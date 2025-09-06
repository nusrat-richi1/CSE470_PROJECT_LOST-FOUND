<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Conversation</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Page-only styles (backend untouched) -->
  <style>
    .msgshow .shell{ max-width:1000px; margin:24px auto; padding:0 16px; }
    .msgshow .toplink{ display:inline-block; margin-bottom:10px; color:var(--primary-700); font-weight:800; text-decoration:none; }
    .msgshow .toplink:hover{ color:var(--primary-600); text-decoration:underline; }

    .msgshow h1{ margin:0 0 10px 0; color:var(--text-0); }
    .msgshow .muted{ color:var(--muted); }

    /* Alerts */
    .msgshow .alert-success{
      background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0;
      padding:10px 12px; border-radius:12px; margin:0 0 14px 0;
    }
    .msgshow .alert-error{
      color:#7a0b1b; background:#ffe9ea; border:1px solid #ffd0d5;
      padding:10px 12px; border-radius:12px; margin:0 0 14px 0;
    }

    /* Conversation card */
    .msgshow .card{
      background:#fff; border:1px solid var(--border); border-radius:16px;
      box-shadow: var(--shadow); padding:16px;
    }

    /* Message list */
    .msgshow .stream{
      display:flex; flex-direction:column; gap:12px;
      max-height:60vh; overflow:auto; padding-right:6px; margin-bottom:12px;
    }
    .msgshow .row{
      display:flex; gap:10px; align-items:flex-end;
    }
    .msgshow .row.them{ justify-content:flex-start; }
    .msgshow .row.me{ justify-content:flex-end; }

    .msgshow .bubble{
      max-width:72%;
      border:1px solid var(--border);
      border-radius:16px;
      padding:10px 12px;
      background:#fff;
      box-shadow: var(--shadow-sm, 0 1px 2px rgba(0,0,0,.04));
    }
    .msgshow .row.them .bubble{
      background:var(--primary-50);
      border-color:var(--primary-200);
    }
    .msgshow .row.me .bubble{
      background: linear-gradient(180deg, var(--primary-100), #fff);
      border-color:var(--primary-300);
    }
    .msgshow .sender{ font-weight:800; color:var(--text-0); margin-bottom:4px; }
    .msgshow .body{ white-space:pre-wrap; color:var(--text-0); }
    .msgshow .stamp{ margin-top:6px; font-size:12px; color:var(--muted); }

    /* Composer */
    .msgshow .composer{
      display:grid; gap:10px; margin-top:8px;
    }
    .msgshow textarea{
      width:100%; min-height:110px; resize:vertical;
      border:1px solid var(--border); border-radius:12px; padding:12px; background:#fff; outline:none;
      font-size:15px; transition: box-shadow .15s ease, border-color .15s ease;
    }
    .msgshow textarea:focus{ border-color:var(--primary-300); box-shadow:0 0 0 3px rgba(62,160,255,.22); }

    /* Vertical blue button */
    .msgshow .btn{
      display:flex; align-items:center; justify-content:center; gap:10px;
      width:100%;
      min-height:50px;
      padding:12px 18px;
      border-radius:14px;
      border:1px solid transparent;
      background: linear-gradient(180deg, var(--primary-500), var(--primary-600));
      color:#fff; font-weight:800; font-size:16px; text-decoration:none;
      box-shadow:0 12px 28px rgba(47,128,237,.26);
      transform:translateY(0);
      transition: transform .08s ease, box-shadow .15s ease, filter .15s ease;
    }
    .msgshow .btn:hover{ filter:brightness(1.06); box-shadow:0 16px 34px rgba(47,128,237,.32); transform:translateY(-2px); }
    .msgshow .btn:active{ transform:translateY(0); }
  </style>

  <!-- Theme (colors) -->
  <link rel="stylesheet" href="{{ asset('css/blue-theme.css') }}">
</head>
<body class="msgshow">
@include('partials.topbar')

<div class="shell">
  <a class="toplink" href="{{ route('messages.index') }}">← Back to Inbox</a>

  <h1>
    Conversation
    @php
      $others = $conversation->participants->where('id','!=',$user->id)->pluck('name')->join(', ');
    @endphp
    with {{ $others ?: 'Unknown' }}
    @if($conversation->item)
      <span class="muted">— about: {{ $conversation->item->title }}</span>
    @endif
  </h1>

  @if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif
  @if ($errors->any())
    <div class="alert-error"><ul style="margin:0 0 0 18px">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <div class="card">
    <div class="stream">
      @forelse($conversation->messages as $m)
        <div class="row {{ $m->user_id === $user->id ? 'me' : 'them' }}">
          <div class="bubble">
            <div class="sender">{{ $m->user?->name }}</div>
            <div class="body">{{ $m->body }}</div>
            <div class="stamp">{{ $m->created_at->format('Y-m-d H:i') }} ({{ $m->created_at->diffForHumans() }})</div>
          </div>
        </div>
      @empty
        <p class="muted">No messages yet.</p>
      @endforelse
    </div>

    <!-- Composer (backend unchanged) -->
    <form class="composer" method="POST" action="{{ route('messages.send', $conversation) }}">
      @csrf
      <label for="body" style="font-weight:800; color:var(--text-0)">Reply:</label>
      <textarea id="body" name="body" required>{{ old('body') }}</textarea>
      <button type="submit" class="btn">Send</button>
    </form>
  </div>
</div>
</body>
</html>
