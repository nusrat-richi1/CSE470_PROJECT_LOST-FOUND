<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Notifications</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Page-scoped styles (backend untouched) -->
  <style>
    .notifindex .shell{ max-width:1000px; margin:24px auto; padding:0 16px; }
    .notifindex h1{ margin:0 0 12px 0; color:var(--text-0); }
    .notifindex .muted{ color:var(--muted); }

    /* Alerts */
    .notifindex .alert-success{
      background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0;
      padding:10px 12px; border-radius:12px; margin:0 0 14px 0;
    }

    /* Top actions */
    .notifindex .top-actions{
      display:flex; flex-wrap:wrap; gap:10px; margin-bottom:12px;
    }

    /* Cards */
    .notifindex .card{
      background:#fff; border:1px solid var(--border); border-radius:16px;
      box-shadow: var(--shadow); padding:14px; margin:10px 0;
    }
    .notifindex .card.unread{
      background:var(--primary-50);
      border-color:var(--primary-200);
    }
    .notifindex .row{ display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
    .notifindex .title{
      color:var(--text-0); font-weight:800;
    }

    /* Buttons */
    .notifindex .btn{
      display:inline-flex; align-items:center; justify-content:center; gap:10px;
      min-height:44px; padding:10px 16px; border-radius:12px;
      border:1px solid transparent;
      background: linear-gradient(180deg, var(--primary-500), var(--primary-600));
      color:#fff; font-weight:800; text-decoration:none;
      box-shadow:0 10px 24px rgba(47,128,237,.24);
      transition: transform .08s ease, box-shadow .15s ease, filter .15s ease;
    }
    .notifindex .btn:hover{ filter:brightness(1.06); box-shadow:0 14px 30px rgba(47,128,237,.30); transform:translateY(-1px); }
    .notifindex .btn:active{ transform:translateY(0); }

    .notifindex .btn-link,
    .notifindex button.btn-link{
      background:#fff; color:var(--primary-800);
      border:1px solid var(--primary-200);
      padding:6px 10px; border-radius:10px; cursor:pointer;
      text-decoration:none; display:inline-flex; align-items:center; gap:6px;
    }
    .notifindex .btn-link:hover{ border-color:var(--primary-300); }

    .notifindex .footer{ margin-top:12px; }
  </style>

  <!-- Theme (colors) -->
  <link rel="stylesheet" href="{{ asset('css/blue-theme.css') }}">
</head>
<body class="notifindex">
@include('partials.topbar')

<div class="shell">
  <h1>Notifications</h1>

  @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
  @endif

  <div class="top-actions">
    <form class="inline" method="POST" action="{{ route('notifications.readAll') }}">
      @csrf
      <button type="submit" class="btn">Mark all as read</button>
    </form>
  </div>

  @forelse($notifications as $n)
    <div class="card {{ $n->read_at ? '' : 'unread' }}">
      <div class="row">
        <div class="title">{{ data_get($n->data,'title','Notification') }}</div>
        <span class="muted">— {{ $n->created_at->diffForHumans() }}</span>
      </div>

      <div style="white-space:pre-wrap; margin-top:6px;">
        {{ data_get($n->data,'body','') }}
      </div>

      <div style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap;">
        @if(data_get($n->data,'url'))
          <a class="btn-link" href="{{ data_get($n->data,'url') }}">Open</a>
        @endif

        @if(is_null($n->read_at))
          <form class="inline" method="POST" action="{{ route('notifications.read', $n->id) }}">
            @csrf
            <button type="submit" class="btn-link">Mark read</button>
          </form>
        @else
          <span class="muted">Read</span>
        @endif
      </div>
    </div>
  @empty
    <p class="muted">No notifications.</p>
  @endforelse

  <div class="footer">
    {{ $notifications->links() }}
  </div>
</div>
</body>
</html>
