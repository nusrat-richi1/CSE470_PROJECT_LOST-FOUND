<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>View Item</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Page-scoped styles (frontend only; backend untouched) -->
  <style>
    .itemshow .shell{ max-width:1050px; margin:24px auto; padding:0 16px; }
    .itemshow .title{ margin:0; color:var(--text-0); font-size:30px; letter-spacing:.2px; }
    .itemshow .muted{ color:var(--muted); }
    .itemshow .meta{ margin:6px 0 14px; color:var(--muted); }

    /* Alerts */
    .itemshow .alert-success{
      background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0;
      padding:10px 12px; border-radius:12px; margin:0 0 14px 0;
    }
    .itemshow .alert-error{
      color:#7a0b1b; background:#ffe9ea; border:1px solid #ffd0d5;
      padding:10px 12px; border-radius:12px; margin:0 0 14px 0;
    }

    /* Layout */
    .itemshow .panel{
      background:#fff; border:1px solid var(--border); border-radius:18px;
      box-shadow: var(--shadow); overflow:hidden; padding:20px;
    }
    .itemshow .grid{
      display:grid; gap:20px; grid-template-columns: 1fr;
    }
    @media(min-width:980px){ .itemshow .grid{ grid-template-columns: 1.2fr .8fr; } }

    /* Image & details */
    .itemshow .imgwrap{
      background:#fff; border:1px solid var(--border); border-radius:14px; padding:12px;
    }
    .itemshow img.item{
      display:block; width:100%; max-width:560px; height:auto;
      border:1px solid var(--border); border-radius:12px; margin:0 auto;
    }
    .itemshow .card{
      border:1px solid var(--border); border-radius:14px; padding:14px; margin-top:12px;
      background:#fff; box-shadow: var(--shadow-sm, 0 1px 2px rgba(0,0,0,.04));
    }
    .itemshow .badge, .itemshow .pill{
      display:inline-block; padding:4px 10px; border-radius:999px; font-size:12px; font-weight:700;
      border:1px solid var(--primary-200); background:var(--primary-100); color:var(--primary-800);
    }

    /* Forms */
    .itemshow textarea, .itemshow input, .itemshow select{
      width:100%; border:1px solid var(--border); border-radius:12px; padding:12px; background:#fff; outline:none;
      font-size:15px; transition: box-shadow .15s ease, border-color .15s ease;
    }
    .itemshow textarea{ min-height:120px; resize:vertical; }
    .itemshow textarea:focus, .itemshow input:focus, .itemshow select:focus{
      border-color:var(--primary-300); box-shadow:0 0 0 3px rgba(62,160,255,.22);
    }

    /* Vertical blue buttons */
    .itemshow .vstack{ display:flex; flex-direction:column; gap:10px; }
    .itemshow .btn{
      display:flex; align-items:center; justify-content:center; gap:10px;
      width:100%; min-height:52px; padding:14px 18px;
      border-radius:14px; border:1px solid transparent;
      background: linear-gradient(180deg, var(--primary-500), var(--primary-600));
      color:#fff; font-weight:800; font-size:16px; text-decoration:none;
      box-shadow:0 12px 28px rgba(47,128,237,.26);
      transform:translateY(0);
      transition: transform .08s ease, box-shadow .15s ease, filter .15s ease;
    }
    .itemshow .btn:hover{ filter:brightness(1.06); box-shadow:0 16px 34px rgba(47,128,237,.32); transform:translateY(-2px); }
    .itemshow .btn:active{ transform:translateY(0); }

    /* Small pill button (for comment delete) */
    .itemshow .btn-link{
      background:#fff; color:var(--primary-700);
      border:1px solid var(--primary-200);
      padding:6px 10px; border-radius:10px; cursor:pointer;
      text-decoration:none; display:inline-flex; align-items:center; gap:6px;
    }
    .itemshow .btn-link:hover{ border-color:var(--primary-300); }

    .itemshow .back{ margin-top:18px; display:inline-block; color:var(--primary-700); font-weight:700; }
    .itemshow .back:hover{ color:var(--primary-600); }
    .itemshow .hint{ color:var(--muted); font-size:12px; margin-top:6px; }

    /* Comments */
    .itemshow .comment{ border:1px solid var(--border); border-radius:12px; padding:10px; margin:8px 0; background:#f8fbff; }
    .itemshow .comment .meta{ font-size:12px; color:var(--muted); }
  </style>

  <!-- Theme (colors) -->
  <link rel="stylesheet" href="{{ asset('css/blue-theme.css') }}">
</head>
<body class="itemshow">
@include('partials.topbar')

<div class="shell">
  @if(session('success')) <div class="alert-success">{{ session('success') }}</div> @endif
  @if ($errors->any())
    <div class="alert-error"><ul style="margin:0 0 0 18px">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <div class="panel">
    <h1 class="title">{{ $item->title }}</h1>
    <p class="meta">
      <span class="badge">{{ $item->status }}</span>
      @if($item->resolution)
        • Closed as <strong>{{ $item->resolution }}</strong>
      @endif
      • {{ $item->date }}
      • Posted by <strong>{{ $item->user->name ?? 'Unknown' }}</strong>
    </p>

    @php
      $imgUrl = $item->image
        ? (\Illuminate\Support\Str::startsWith($item->image,'items/')
              ? \Illuminate\Support\Facades\Storage::url($item->image)
              : asset('images/'.$item->image))
        : null;
      $markAs = $item->status === 'Lost' ? 'Claimed' : 'Returned';

      // Eager-load users for comments right here (keeps backend untouched)
      $comments = $item->comments()->with('user')->latest()->get();
    @endphp

    <div class="grid">
      <div>
        @if($imgUrl)
          <div class="imgwrap">
            <img src="{{ $imgUrl }}" alt="item image" class="item">
          </div>
        @endif

        <div class="card">
          <h3 style="margin:0 0 8px;color:var(--text-0)">Details</h3>
          <p><strong>Category:</strong> {{ $item->category }}</p>
          <p><strong>Location:</strong> {{ $item->location }}</p>
          <p style="white-space:pre-wrap">{{ $item->description }}</p>
        </div>

        <!-- COMMENTS -->
        <div class="card">
          <h3 style="margin:0 0 8px;color:var(--text-0)">
            Comments
            <span class="muted">({{ $comments->count() }})</span>
          </h3>

          @forelse($comments as $c)
            <div class="comment">
              <div><strong>{{ $c->user->name ?? 'User' }}</strong></div>
              <div style="white-space:pre-wrap">{{ $c->body }}</div>
              <div class="meta">{{ $c->created_at->format('Y-m-d H:i') }} • {{ $c->created_at->diffForHumans() }}</div>

              @auth
                @if(auth()->id() === $c->user_id || auth()->id() === $item->user_id)
                  <form method="POST" action="{{ route('comments.destroy', $c) }}" style="margin-top:6px"
                        onsubmit="return confirm('Delete this comment?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-link">Delete</button>
                  </form>
                @endif
              @endauth
            </div>
          @empty
            <p class="muted" style="margin:6px 0 0">No comments yet.</p>
          @endforelse

          @auth
            <hr style="border:none;border-top:1px solid var(--border); margin:12px 0">
            <form method="POST" action="{{ route('comments.store', $item) }}">
              @csrf
              <label for="body"><strong>Add a comment</strong></label>
              <textarea id="body" name="body" rows="3" required>{{ old('body') }}</textarea>
              <div style="margin-top:10px">
                <button type="submit" class="btn">Post Comment</button>
              </div>
            </form>
          @else
            <p class="muted" style="margin-top:10px">
              Please <a href="{{ route('login.form') }}">log in</a> to comment.
            </p>
          @endauth
        </div>
        <!-- /COMMENTS -->
      </div>

      <div>
        @auth
          @if(auth()->id() === $item->user_id)
            <!-- OWNER ACTIONS -->
            <div class="card">
              <h3 style="margin:0 0 10px;color:var(--text-0)">Owner Actions</h3>
              <div class="vstack">
                <a class="btn" href="{{ route('items.edit', $item) }}">Edit</a>

                <form method="POST" action="{{ route('items.destroy', $item) }}"
                      onsubmit="return confirm('Delete this item?');">
                  @csrf @method('DELETE')
                  <button type="submit" class="btn">Delete</button>
                </form>

                @if(!$item->resolution)
                  <form method="POST" action="{{ route('items.close', $item) }}"
                        onsubmit="return confirm('Mark as {{ $markAs }}?');">
                    @csrf
                    <input type="hidden" name="resolution" value="{{ $markAs }}">
                    <button type="submit" class="btn">Mark as {{ $markAs }}</button>
                  </form>
                @else
                  <form method="POST" action="{{ route('items.reopen', $item) }}"
                        onsubmit="return confirm('Reopen this item?');">
                    @csrf
                    <button type="submit" class="btn">Reopen</button>
                  </form>
                  <div class="hint">Closed at: {{ optional($item->closed_at)->format('Y-m-d H:i') }}</div>
                @endif
              </div>
            </div>
          @else
            <!-- NON-OWNER: messaging + reporting -->
            <div class="card">
              <h3 style="margin:0 0 10px;color:var(--text-0)">Message Owner</h3>
              <form method="POST" action="{{ route('messages.start') }}">
                @csrf
                <input type="hidden" name="to_user_id" value="{{ $item->user_id }}">
                <input type="hidden" name="item_id" value="{{ $item->id }}">
                <label>Your Message</label>
                <textarea name="body" rows="4" required>{{ old('body') }}</textarea>
                <div style="margin-top:10px">
                  <button type="submit" class="btn">Send Message</button>
                </div>
              </form>
            </div>

            <div class="card">
              <h3 style="margin:0 0 10px;color:var(--text-0)">Report this item</h3>
              <form method="POST" action="{{ route('reports.store', $item) }}">
                @csrf
                <label>Reason (optional)</label>
                <textarea name="reason" rows="3" placeholder="Why are you reporting this?">{{ old('reason') }}</textarea>
                <div style="margin-top:10px">
                  <button type="submit" class="btn">Report to Admins</button>
                </div>
              </form>
            </div>
          @endif
        @endauth
      </div>
    </div>

    <a class="back" href="{{ route('items.index') }}">← Back to all items</a>
  </div>
</div>
</body>
</html>
