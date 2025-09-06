<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Report Item</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <style>
    /* ===== Color palette: navy / blue / sky / white ===== */
    :root{
      --navy:#0a2540;
      --blue:#2f80ed;
      --blue-600:#1f6fe0;
      --sky:#e9f3ff;
      --sky-2:#f6faff;
      --white:#ffffff;
      --ink:#102a43;
      --muted:#6b7a8c;
      --border:#dbe8f7;
      --shadow:0 10px 28px rgba(26, 86, 219, .12);
    }

    html,body{
      background:
        radial-gradient(1300px 600px at 110% -10%, var(--sky), transparent 55%),
        radial-gradient(1200px 600px at -10% 0%, var(--sky-2), transparent 55%),
        var(--white);
      color:var(--ink);
      font-family: ui-sans-serif, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial;
      line-height:1.5;
      margin:0;
      padding:0;
    }

    .wrap{
      max-width: 920px;
      margin: 24px auto;
      padding: 0 16px;
    }

    .page-header{
      display:flex;align-items:center;gap:14px;flex-wrap:wrap;
      margin:0 0 14px 0;
    }
    .back-link{
      text-decoration:none;
      color:var(--blue);
      font-weight:600;
    }
    .panel{
      background:#fff;
      border:1px solid var(--border);
      border-radius:16px;
      box-shadow:var(--shadow);
      overflow:hidden;
    }
    .panel__head{
      background: linear-gradient(180deg, var(--sky), #fff);
      padding:18px 20px;
      border-bottom:1px solid var(--border);
    }
    .panel__title{
      margin:0;
      color:var(--navy);
      font-size:22px;
      letter-spacing:.2px;
    }
    .item-meta{
      margin-top:6px;
      color:var(--muted);
      font-size:14px;
    }
    .panel__body{ padding:20px; }

    .form{
      display:grid; gap:14px;
    }
    .field label{
      display:block; font-weight:600; color:var(--navy); margin-bottom:6px;
    }
    select, textarea{
      width:100%;
      border:1px solid var(--border);
      background:#fff;
      border-radius:12px;
      padding:12px 12px;
      font-size:15px;
      outline:none;
      transition: box-shadow .15s ease, border-color .15s ease;
    }
    select:focus, textarea:focus{
      border-color:var(--blue);
      box-shadow:0 0 0 3px rgba(47,128,237,.18);
    }
    .hint{ color:var(--muted); font-size:13px; }

    .actions{ display:flex; gap:10px; align-items:center; margin-top:6px; }
    .btn{
      -webkit-appearance:none; appearance:none;
      border:1px solid transparent;
      background: linear-gradient(180deg, var(--blue), var(--blue-600));
      color:#fff; font-weight:600;
      padding:10px 16px; border-radius:12px;
      cursor:pointer; box-shadow:0 6px 18px rgba(47,128,237,.22);
      transition: transform .08s ease, box-shadow .15s ease, filter .15s ease;
    }
    .btn:hover{ filter:brightness(1.05); box-shadow:0 8px 22px rgba(47,128,237,.28); }
    .btn:active{ transform: translateY(1px); }

    /* Alerts */
    .alert-error{
      margin: 12px 0 0;
      background:#ffe9ea;
      color:#7a0b1b;
      border:1px solid #ffd0d5;
      border-radius:12px;
      padding:10px 12px;
    }
    .alert-error ul{ margin:0 0 0 18px; }
  </style>
</head>
<body>
@include('partials.topbar')

<div class="wrap">
  <div class="page-header">
    <a class="back-link" href="{{ route('items.show', $item) }}">← Back to item</a>
  </div>

  <div class="panel">
    <div class="panel__head">
      <h1 class="panel__title">Report Item: {{ $item->title }}</h1>
      <div class="item-meta">
        Status: <strong>{{ $item->status }}</strong>
        &nbsp;•&nbsp; Location: {{ $item->location }}
        &nbsp;•&nbsp; Date: {{ optional($item->date)->format('Y-m-d') }}
      </div>
    </div>

    <div class="panel__body">
      @if ($errors->any())
        <div class="alert-error">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form class="form" method="POST" action="{{ route('reports.store', $item) }}">
        @csrf

        <div class="field">
          <label for="reason">Reason</label>
          <select id="reason" name="reason" required>
            <option value="">Select a reason</option>
            @foreach (['Scam/Spam','Inappropriate','Fake','Other'] as $r)
              <option value="{{ $r }}" {{ old('reason')===$r ? 'selected' : '' }}>{{ $r }}</option>
            @endforeach
          </select>
          <div class="hint">Choose the primary reason you’re reporting this item.</div>
        </div>

        <div class="field">
          <label for="details">Details <span class="hint">(optional)</span></label>
          <textarea id="details" name="details" placeholder="Describe the issue...">{{ old('details') }}</textarea>
        </div>

        <div class="actions">
          <button type="submit" class="btn">Submit Report</button>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
