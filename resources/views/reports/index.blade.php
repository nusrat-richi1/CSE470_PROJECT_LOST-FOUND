<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8"><title>Admin - Reports</title>
  <style>
    .wrap{max-width:1100px;margin:0 auto}
    table{width:100%;border-collapse:collapse}
    th,td{border:1px solid #bbb;padding:8px;text-align:left;vertical-align:top}
    .muted{color:#777;font-size:12px}
    form.inline{display:inline}
  </style>
  <link rel="stylesheet" href="{{ asset('css/blue-theme.css') }}">
</head>
<body>
@include('partials.topbar')

<div class="wrap">
  <h1>Reports (Admin)</h1>

  <form method="GET" action="{{ route('admin.reports.index') }}" style="margin-bottom:12px;">
    Status:
    <select name="status">
      <option value="">Any</option>
      @foreach (['Open','Resolved','Dismissed'] as $s)
        <option value="{{ $s }}" {{ request('status')===$s ? 'selected':'' }}>{{ $s }}</option>
      @endforeach
    </select>
    Item ID:
    <input type="text" name="item" value="{{ request('item') }}" style="width:100px;">
    <button type="submit" class="btn">Filter</button>
    <a href="{{ route('admin.reports.index') }}"><button type="button" class="btn">Reset</button></a>
  </form>

  <table>
    <thead>
      <tr>
        <th>ID</th><th>Item</th><th>Reporter</th><th>Reason</th>
        <th>Details</th><th>Status</th><th>Admin Notes</th><th>Actions</th>
      </tr>
    </thead>
    <tbody>
    @forelse($reports as $r)
      <tr>
        <td>#{{ $r->id }}</td>
        <td>
          <a href="{{ route('items.show', $r->item) }}">{{ $r->item->title }}</a><br>
          <span class="muted">Item ID: {{ $r->item_id }} | Owner: {{ optional($r->item->user)->name }}</span>
        </td>
        <td>{{ optional($r->reporter)->name ?? 'Unknown' }}</td>
        <td>{{ $r->reason }}</td>
        <td style="max-width:300px;white-space:pre-wrap">{{ $r->details }}</td>
        <td>{{ $r->status }}</td>
        <td style="max-width:300px;white-space:pre-wrap">{{ $r->admin_notes }}</td>
        <td>
          <form method="POST" action="{{ route('admin.reports.resolve', $r) }}" class="inline">
            @csrf
            <select name="status">
              @foreach (['Open','Resolved','Dismissed'] as $s)
                <option value="{{ $s }}" {{ $r->status===$s ? 'selected':'' }}>{{ $s }}</option>
              @endforeach
            </select><br>
            <textarea name="admin_notes" placeholder="Notes..." style="width:220px;height:70px;">{{ old('admin_notes',$r->admin_notes) }}</textarea><br>
            <button type="submit" class="btn">Save</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="8">No reports.</td></tr>
    @endforelse
    </tbody>
  </table>

  <div style="margin-top:10px;">
    {{ $reports->links() }}
  </div>
</div>
</body>
</html>
