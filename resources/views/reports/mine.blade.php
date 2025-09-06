<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8"><title>My Reports</title>
  <style>
    .wrap{max-width:1000px;margin:0 auto}
    table{width:100%;border-collapse:collapse}
    th,td{border:1px solid #bbb;padding:8px;text-align:left}
  </style>
</head>
<body>
@include('partials.topbar')

<div class="wrap">
  <h1>My Reports</h1>

  <table>
    <thead>
      <tr><th>Item</th><th>Reason</th><th>Status</th><th>Submitted</th></tr>
    </thead>
    <tbody>
      @forelse($reports as $r)
        <tr>
          <td><a href="{{ route('items.show', $r->item) }}">{{ $r->item->title }}</a></td>
          <td>{{ $r->reason }}</td>
          <td>{{ $r->status }}</td>
          <td>{{ $r->created_at->format('Y-m-d H:i') }}</td>
        </tr>
      @empty
        <tr><td colspan="4">No reports yet.</td></tr>
      @endforelse
    </tbody>
  </table>

  <div style="margin-top:10px;">
    {{ $reports->links() }}
  </div>
</div>
</body>
</html>
