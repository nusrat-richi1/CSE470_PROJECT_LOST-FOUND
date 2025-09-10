<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Lost & Found</title>

  <!-- Page-scoped styles (frontend only; backend untouched) -->
  <style>
    .list .shell{ max-width:1100px; margin:24px auto; padding:0 16px; }
    .list h1{ margin:0 0 12px 0; color:var(--text-0); }

    /* Alerts */
    .list .alert-success{
      background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0;
      padding:10px 12px; border-radius:12px; margin:0 0 14px 0;
    }
    .list .alert-error{
      color:#7a0b1b; background:#ffe9ea; border:1px solid #ffd0d5;
      padding:10px 12px; border-radius:12px; margin:0 0 14px 0;
    }

    /* Card wrapper */
    .list .card{
      background:#fff; border:1px solid var(--border); border-radius:16px;
      box-shadow: var(--shadow); padding:14px;
    }
    .list .card-head{
      display:flex; justify-content:space-between; align-items:center; gap:10px;
      margin-bottom:8px;
    }
    .list .muted{ color:var(--muted); }

    /* Buttons */
    .list .btn{
      display:inline-flex; align-items:center; justify-content:center; gap:10px;
      min-height:44px; padding:10px 16px; border-radius:12px;
      border:1px solid transparent;
      background: linear-gradient(180deg, var(--primary-500), var(--primary-600));
      color:#fff; font-weight:800; text-decoration:none;
      box-shadow:0 10px 24px rgba(47,128,237,.24);
      transition: transform .08s ease, box-shadow .15s ease, filter .15s ease;
    }
    .list .btn:hover{ filter:brightness(1.06); box-shadow:0 14px 30px rgba(47,128,237,.30); transform:translateY(-1px); }
    .list .btn:active{ transform:translateY(0); }

    /* Inline link-style buttons (keep existing structure) */
    .list .btn-link,
    .list button.btn-link{
      background:#fff; color:var(--primary-700);
      border:1px solid var(--primary-200);
      padding:6px 10px; border-radius:10px; cursor:pointer;
      text-decoration:none; display:inline-flex; align-items:center; gap:6px;
    }
    .list .btn-link:hover{ border-color:var(--primary-300); }

    /* Table */
    .list table{ width:100%; border-collapse:collapse; }
    .list th{ background:var(--primary-50); color:var(--text-0); font-weight:700; }
    .list th, .list td{ border:1px solid var(--border); padding:10px; vertical-align:top; }
    .list tbody tr:hover{ background:var(--primary-50); }

    .list img.thumb{
      width:120px; max-height:120px; object-fit:cover;
      border:1px solid var(--border); border-radius:10px;
    }

    /* Badges / pills */
    .list .badge{
      display:inline-block; padding:3px 8px; border-radius:999px;
      border:1px solid var(--primary-200); background:var(--primary-100);
      color:var(--primary-800); font-size:12px; font-weight:700;
    }
    .list .pill{
      display:inline-block; padding:3px 8px; border-radius:999px;
      background:var(--primary-100); color:var(--primary-700); border:1px solid var(--primary-200);
      font-weight:700; font-size:12px;
    }

    .list .actions{ display:flex; flex-wrap:wrap; gap:8px; align-items:center; }
    .list .top-actions{ margin:0 0 12px 0; }

    /* Filters bar */
    .list .filters{ margin:12px 0 16px; }
    .list .filters form{ display:grid; gap:10px; }
    .list .filters .grid{
      display:grid; gap:10px;
      grid-template-columns: repeat(6, minmax(0,1fr));
    }
    .list .filters label{ font-weight:800; color:var(--text-0); display:block; margin-bottom:4px; }
    .list .filters input[type="text"],
    .list .filters input[type="date"],
    .list .filters select{
      width:100%; border:1px solid var(--border); border-radius:10px; padding:9px 10px; background:#fff; outline:none;
      transition: box-shadow .15s ease, border-color .15s ease;
    }
    .list .filters input:focus,
    .list .filters select:focus{ border-color:var(--primary-300); box-shadow:0 0 0 3px rgba(62,160,255,.22); }
    .list .filters .row-actions{ display:flex; gap:10px; flex-wrap:wrap; justify-content:flex-end; }
    @media (max-width: 980px){
      .list .filters .grid{ grid-template-columns: repeat(2, minmax(0,1fr)); }
    }
    @media (max-width: 560px){
      .list .filters .grid{ grid-template-columns: 1fr; }
    }
  </style>

  <!-- Theme MUST load after the page <style> so variables apply -->
  <link rel="stylesheet" href="{{ asset('css/blue-theme.css') }}">
</head>
<body class="list">
@include('partials.topbar')

<div class="shell">
  <h1>Lost &amp; Found</h1>

  @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert-error"><ul style="margin:0 0 0 18px">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <div class="top-actions">
    @auth
      <a class="btn" href="{{ route('items.create') }}">Post Lost/Found Item</a>
    @endauth
  </div>

  <!-- NEW: Filters (GET) — drives ItemController@index logic without changing backend -->
  <div class="card filters">
    <form method="GET" action="{{ route('items.index') }}">
      <div class="grid">
        <div>
          <label for="q">Search</label>
          <input id="q" type="text" name="q" value="{{ request('q','') }}" placeholder="Title, description, location">
        </div>
        <div>
          <label for="status">Status</label>
          <select id="status" name="status">
            <option value="">Any</option>
            <option value="Lost"  {{ request('status')==='Lost' ? 'selected':'' }}>Lost</option>
            <option value="Found" {{ request('status')==='Found'? 'selected':'' }}>Found</option>
          </select>
        </div>
        <div>
          <label for="category">Category</label>
          <select id="category" name="category">
            <option value="">Any</option>
            @foreach(($categories ?? []) as $cat)
              <option value="{{ $cat }}" {{ request('category')===$cat ? 'selected':'' }}>{{ $cat }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label for="location">Location</label>
          <input id="location" type="text" name="location" value="{{ request('location','') }}" placeholder="Area, campus…">
        </div>
        <div>
          <label for="from">From</label>
          <input id="from" type="date" name="from" value="{{ request('from') }}">
        </div>
        <div>
          <label for="to">To</label>
          <input id="to" type="date" name="to" value="{{ request('to') }}">
        </div>
        <div>
          <label for="state">State</label>
          <select id="state" name="state">
            <option value="">Any</option>
            <option value="active" {{ request('state')==='active' ? 'selected':'' }}>Active</option>
            <option value="closed" {{ request('state')==='closed' ? 'selected':'' }}>Closed</option>
          </select>
        </div>
      </div>

      <div class="row-actions" style="margin-top:6px;">
        <a class="btn-link" href="{{ route('items.index') }}">Reset</a>
        <button type="submit" class="btn">Apply Filters</button>
      </div>
    </form>
  </div>
  <!-- /Filters -->

  <div class="card">
    <table>
      <thead>
        <tr>
          <th>Image</th>
          <th>Title</th>
          <th>Status</th>
          <th>Date</th>
          <th>Location</th>
          <th>Posted By</th>
          <th>Reports</th>
          <th>State</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      @foreach($items as $item)
        @php
          $imgUrl = $item->image
            ? (\Illuminate\Support\Str::startsWith($item->image,'items/')
                  ? \Illuminate\Support\Facades\Storage::url($item->image)
                  : asset('images/'.$item->image))
            : null;
          // Compute label once to avoid quote issues in JS confirm
          $markAs = $item->status === 'Lost' ? 'Claimed' : 'Returned';
        @endphp
        <tr>
          <td>@if($imgUrl)<img src="{{ $imgUrl }}" class="thumb" alt="img">@endif</td>
          <td><a href="{{ route('items.show', $item) }}">{{ $item->title }}</a></td>
          <td>{{ $item->status }}</td>
          <td>{{ optional($item->date)->format('Y-m-d') }}</td>
          <td>{{ $item->location }}</td>
          <td>{{ $item->user->name ?? 'Unknown' }}</td>
          <td>
            @if(($item->reports_count ?? 0) > 0)
              <span class="badge"><strong>{{ $item->reports_count }}</strong> report{{ $item->reports_count > 1 ? 's' : '' }}</span>
            @else
              <span class="muted">0</span>
            @endif
          </td>
          <td>
            @if($item->resolution)
              <span class="pill">{{ $item->resolution }}</span><br>
              <small class="muted">{{ optional($item->closed_at)->format('Y-m-d H:i') }}</small>
            @else
              <span class="pill">Active</span>
            @endif
          </td>
          <td>
            <div class="actions">
              <a class="" href="{{ route('items.show', $item) }}">View</a>

              @auth
                @if(auth()->id() === $item->user_id)
                  <a class="btn-link" href="{{ route('items.edit', $item) }}">Edit</a>

                  <form method="POST" action="{{ route('items.destroy', $item) }}"
                        onsubmit="return confirm('Delete this item?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-link">Delete</button>
                  </form>

                  @if(!$item->resolution)
                    <form method="POST" action="{{ route('items.close', $item) }}"
                          onsubmit="return confirm('Mark as {{ $markAs }}?');">
                      @csrf
                      <input type="hidden" name="resolution" value="{{ $markAs }}">
                      <button type="submit" class="btn-link">Mark as {{ $markAs }}</button>
                    </form>
                  @else
                    <form method="POST" action="{{ route('items.reopen', $item) }}"
                          onsubmit="return confirm('Reopen this item?');">
                      @csrf
                      <button type="submit" class="btn-link">Reopen</button>
                    </form>
                  @endif

                @else
                  {{-- Report as POST (no reports.create link) --}}
                  <form method="POST" action="{{ route('reports.store', $item) }}"
                        onsubmit="return confirm('Report this item to admins?');">
                    @csrf
                    <input type="hidden" name="reason" value="Flagged from list">
                    <button type="submit" class="btn-link">Report</button>
                  </form>
                @endif
              @endauth
            </div>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>

    <div style="margin-top:12px">
      {{ $items->links() }}
    </div>
  </div>
</div>
</body>
</html>
