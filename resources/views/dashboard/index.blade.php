<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>

  <!-- Page-scoped styles (frontend only; keeps backend intact) -->
  <style>
    .dash .wrap{max-width:1100px;margin:22px auto;padding:0 16px;}

    /* Header */
    .dash h1{ margin:0 0 6px 0; font-size:28px; color:var(--text-0); }
    .dash .intro{ color:var(--muted); margin:0 0 16px 0; }

    /* KPI cards */
    .dash .stats{
      display:grid; grid-template-columns:repeat(4,1fr); gap:14px;
    }
    @media (max-width:900px){ .dash .stats{ grid-template-columns:repeat(2,1fr); } }
    @media (max-width:560px){ .dash .stats{ grid-template-columns:1fr; } }

    .dash .kpi{
      background: #fff;
      border:1px solid var(--border);
      border-radius:14px;
      box-shadow: var(--shadow);
      padding:16px;
    }
    .dash .kpi .label{ color:var(--muted); font-size:13px; }
    .dash .kpi .num{ font-size:30px; font-weight:800; color:var(--text-0); }

    /* Section card */
    .dash .card{
      background:#fff; border:1px solid var(--border); border-radius:14px;
      box-shadow: var(--shadow); padding:14px; margin-top:16px;
    }
    .dash .card-head{
      display:flex; justify-content:space-between; align-items:center; gap:10px;
      margin-bottom:8px;
    }
    .dash .card-head h2{ margin:0; font-size:20px; color:var(--text-0); }

    /* Table */
    .dash table{ width:100%; border-collapse:collapse; }
    .dash th{ background:var(--primary-50); color:var(--text-0); font-weight:600; }
    .dash th, .dash td{ border:1px solid var(--border); padding:8px; vertical-align:top; }
    .dash tbody tr:hover{ background:var(--primary-50); }

    .dash img.thumb{
      width:90px; max-height:90px; object-fit:cover; border:1px solid var(--border); border-radius:10px;
    }

    /* Action buttons */
    .dash .btn-row{
      display:flex; flex-wrap:wrap; gap:8px; align-items:center;
    }
    .dash .btn, .dash .btn-link, .dash button[type=submit]{
      display:inline-flex; align-items:center; justify-content:center;
      gap:8px; padding:8px 12px;
      border-radius:10px; cursor:pointer; text-decoration:none;
      transition: transform .08s ease, box-shadow .15s ease, filter .15s ease;
      border:1px solid var(--primary-200);
      background: linear-gradient(180deg, var(--primary-500), var(--primary-600));
      color:#fff;
      box-shadow:0 8px 20px rgba(47,128,237,.22);
    }
    .dash .btn:hover, .dash button[type=submit]:hover{
      filter:brightness(1.05); box-shadow:0 10px 24px rgba(47,128,237,.28); transform:translateY(-1px);
    }
    .dash .btn:active, .dash button[type=submit]:active{ transform:translateY(0); }
    .dash .btn-link{ background:#fff; color:var(--primary-700); border:1px solid var(--primary-200); }
    .dash .btn-link:hover{ border-color:var(--primary-300); }

    /* Pills for state */
    .dash .pill{
      display:inline-block; padding:3px 8px; border-radius:999px;
      background:var(--primary-100); color:var(--primary-700); border:1px solid var(--primary-200);
      font-weight:600; font-size:12px;
    }

    /* Alerts */
    .dash .alert-success{ color:#065f46; background:#ecfdf5; border:1px solid #a7f3d0; padding:10px 12px; border-radius:10px; }
    .dash .alert-error{ color:#7a0b1b; background:#ffe9ea; border:1px solid #ffd0d5; padding:10px 12px; border-radius:10px; }
  </style>

  <!-- Theme colors (keep after page <style> so variables apply) -->
  <link rel="stylesheet" href="{{ asset('css/blue-theme.css') }}">
</head>
<body class="dash">
@include('partials.topbar')

<div class="wrap">
  @if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif
  @if ($errors->any())
    <div class="alert-error"><ul style="margin:0 0 0 18px">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <h1>Welcome, {{ $user->name }}</h1>
  <p class="intro">Quick overview of your activity.</p>

  <!-- KPIs -->
  <div class="stats">
    <div class="kpi">
      <div class="label">Active Items</div>
      <div class="num">{{ $activeCount }}</div>
    </div>
    <div class="kpi">
      <div class="label">Closed Items</div>
      <div class="num">{{ $closedCount }}</div>
    </div>
    <div class="kpi">
      <div class="label">Reports You Submitted</div>
      <div class="num">{{ $reportsSubmittedCount }}</div>
    </div>
    <div class="kpi">
      <div class="label">Reports On Your Items</div>
      <div class="num">{{ $reportsOnMineCount }}</div>
    </div>
  </div>

  <!-- Your Items -->
  <div class="card">
    <div class="card-head">
      <h2>Your Items</h2>
      <a class="btn" href="{{ route('items.create') }}">Post Lost/Found Item</a>
    </div>

    @if($myItems->count() === 0)
      <p class="muted">You haven’t posted any items yet.</p>
    @else
      <table>
        <thead>
          <tr>
            <th>Image</th><th>Title</th><th>Status</th><th>Date</th><th>Location</th><th>State</th><th>Actions</th>
          </tr>
        </thead>
        <tbody>
        @foreach($myItems as $item)
          @php
            $imgUrl = $item->image
              ? (\Illuminate\Support\Str::startsWith($item->image,'items/')
                    ? \Illuminate\Support\Facades\Storage::url($item->image)
                    : asset('images/'.$item->image))
              : null;
            $closeLabel = $item->status === 'Lost' ? 'Claimed' : 'Returned';
          @endphp
          <tr>
            <td>@if($imgUrl)<img src="{{ $imgUrl }}" class="thumb" alt="img">@endif</td>
            <td><a href="{{ route('items.show', $item) }}">{{ $item->title }}</a></td>
            <td>{{ $item->status }}</td>
            <td>{{ optional($item->date)->format('Y-m-d') }}</td>
            <td>{{ $item->location }}</td>
            <td>
              @if($item->resolution)
                <span class="pill">{{ $item->resolution }}</span><br>
                <small class="muted">{{ optional($item->closed_at)->format('Y-m-d H:i') }}</small>
              @else
                <span class="pill">Active</span>
              @endif
            </td>
            <td>
              <div class="btn-row">
                <a class="btn-link" href="{{ route('items.edit', $item) }}">Edit</a>

                <form method="POST" action="{{ route('items.destroy', $item) }}"
                      onsubmit="return confirm('Delete this item?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn-link">Delete</button>
                </form>

                @if(!$item->resolution)
                  <form method="POST" action="{{ route('items.close', $item) }}"
                        onsubmit="return confirm('Mark as {{ $closeLabel }}?');">
                    @csrf
                    <input type="hidden" name="resolution" value="{{ $closeLabel }}">
                    <button type="submit" class="btn-link">Mark as {{ $closeLabel }}</button>
                  </form>
                @else
                  <form method="POST" action="{{ route('items.reopen', $item) }}"
                        onsubmit="return confirm('Reopen this item?');">
                    @csrf
                    <button type="submit" class="btn-link">Reopen</button>
                  </form>
                @endif
              </div>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>

      <div style="margin-top:10px">{{ $myItems->links() }}</div>
    @endif
  </div>

  <!-- Reports on your items -->
  <div class="card">
    <h2 style="margin-top:0">Recent Reports On Your Items</h2>
    @if($reportsOnMine->isEmpty())
      <p class="muted">No reports received yet.</p>
    @else
      <table>
        <thead>
          <tr><th>Item</th><th>By</th><th>Status</th><th>Created</th></tr>
        </thead>
        <tbody>
        @foreach($reportsOnMine as $r)
          <tr>
            <td><a href="{{ route('items.show', $r->item) }}">{{ $r->item->title }}</a></td>
            <td>{{ $r->reporter->name ?? 'Unknown' }}</td>
            <td>{{ $r->status }}</td>
            <td>{{ $r->created_at->format('Y-m-d H:i') }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    @endif
  </div>

  <!-- Reports you submitted -->
  <div class="card">
    <h2 style="margin-top:0">Reports You Submitted</h2>
    @if($submittedReports->isEmpty())
      <p class="muted">You haven’t submitted any reports yet.</p>
    @else
      <table>
        <thead>
          <tr><th>Item</th><th>Status</th><th>Created</th></tr>
        </thead>
        <tbody>
        @foreach($submittedReports as $r)
          <tr>
            <td><a href="{{ route('items.show', $r->item) }}">{{ $r->item->title }}</a></td>
            <td>{{ $r->status }}</td>
            <td>{{ $r->created_at->format('Y-m-d H:i') }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    @endif
  </div>

</div>
</body>
</html>
