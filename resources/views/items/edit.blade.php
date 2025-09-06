<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Item</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Page-scoped styles (frontend only; backend untouched) -->
  <style>
    .itemedit .shell{
      max-width: 980px;
      margin: 24px auto;
      padding: 0 16px;
    }

    .itemedit .panel{
      background:#fff;
      border:1px solid var(--border);
      border-radius:18px;
      box-shadow: var(--shadow);
      overflow:hidden;
      display:grid;
      grid-template-columns: 1fr;
    }
    @media (min-width: 960px){
      .itemedit .panel{ grid-template-columns: 1.1fr .9fr; }
    }

    /* Left: form */
    .itemedit .body{
      padding:26px 24px;
    }
    .itemedit .title{
      margin:0 0 6px 0; color:var(--text-0);
      font-size:26px; letter-spacing:.2px;
    }
    .itemedit .lead{ margin:0 0 16px 0; color:var(--muted); }

    /* Right: soft gradient info */
    .itemedit .side{
      background: linear-gradient(180deg, var(--primary-100), #ffffff);
      border-left:1px solid var(--border);
      padding:26px 24px;
    }
    .itemedit .side h3{ margin:0 0 6px; color:var(--text-0); }
    .itemedit .side p{ margin:0; color:var(--muted); }

    /* Alerts */
    .itemedit .alert-error{
      margin:0 0 14px 0;
      background:#ffe9ea;
      color:#7a0b1b;
      border:1px solid #ffd0d5;
      border-radius:12px;
      padding:10px 12px;
    }
    .itemedit .alert-error ul{ margin:0 0 0 18px; }

    /* Form fields */
    .itemedit form{
      display:grid; gap:14px; max-width:520px;
    }
    .itemedit .field label{
      display:block; font-weight:700; color:var(--text-0); margin-bottom:6px;
    }
    .itemedit input[type=text],
    .itemedit input[type=date],
    .itemedit input[type=file],
    .itemedit select,
    .itemedit textarea{
      width:100%;
      border:1px solid var(--border);
      border-radius:12px;
      padding:12px;
      background:#fff;
      outline:none;
      font-size:15px;
      transition: box-shadow .15s ease, border-color .15s ease;
    }
    .itemedit textarea{ min-height:130px; resize:vertical; }
    .itemedit input:focus,
    .itemedit select:focus,
    .itemedit textarea:focus{
      border-color:var(--primary-300);
      box-shadow:0 0 0 3px rgba(62,160,255,.22);
    }

    /* Current image preview */
    .itemedit .preview{
      margin:6px 0 0; display:inline-block;
      border:1px solid var(--border); border-radius:12px; overflow:hidden;
    }
    .itemedit .preview img{
      display:block; max-width:220px; height:auto;
    }
    .itemedit .hint{ color:var(--muted); font-size:12px; margin-top:4px; }

    /* Vertical blue primary button */
    .itemedit .actions{
      display:flex; flex-direction:column; gap:10px; margin-top:6px; max-width:520px;
    }
    .itemedit .btn{
      display:flex; align-items:center; justify-content:center; gap:10px;
      width:100%;
      min-height:52px;
      padding:14px 18px;
      border-radius:14px;
      border:1px solid transparent;
      background: linear-gradient(180deg, var(--primary-500), var(--primary-600));
      color:#fff; font-weight:800; font-size:16px;
      text-decoration:none;
      box-shadow:0 12px 28px rgba(47,128,237,.26);
      transform:translateY(0);
      transition: transform .08s ease, box-shadow .15s ease, filter .15s ease;
    }
    .itemedit .btn:hover{ filter:brightness(1.06); box-shadow:0 16px 34px rgba(47,128,237,.32); transform:translateY(-2px); }
    .itemedit .btn:active{ transform:translateY(0); }
  </style>

  <!-- Theme (colors) -->
  <link rel="stylesheet" href="{{ asset('css/blue-theme.css') }}">
</head>
<body class="itemedit">
@include('partials.topbar')

<div class="shell">
  <div class="panel">
    <div class="body">
      <h2 class="title">Edit Item</h2>
      <p class="lead">Update details to keep your post accurate and helpful.</p>

      @if ($errors->any())
        <div class="alert-error">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <!-- Backend stays identical: method, action, enctype, field names -->
      <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="field">
          <label for="title">Title</label>
          <input id="title" type="text" name="title" value="{{ old('title', $item->title) }}" required>
        </div>

        <div class="field">
          <label for="description">Description</label>
          <textarea id="description" name="description" required>{{ old('description', $item->description) }}</textarea>
          <div class="hint">Include identifying marks, color, brand, or where it was last seen.</div>
        </div>

        <div class="field">
          <label for="category">Category</label>
          <input id="category" type="text" name="category" value="{{ old('category', $item->category) }}" required>
        </div>

        <div class="field">
          <label for="location">Location</label>
          <input id="location" type="text" name="location" value="{{ old('location', $item->location) }}" required>
        </div>

        <div class="field">
          <label for="date">Date</label>
          <input id="date" type="date" name="date" value="{{ old('date', optional($item->date)->format('Y-m-d')) }}" required>
        </div>

        <div class="field">
          <label for="status">Status</label>
          <select id="status" name="status" required>
            <option value="Lost"  {{ old('status',$item->status)==='Lost'  ? 'selected':'' }}>Lost</option>
            <option value="Found" {{ old('status',$item->status)==='Found' ? 'selected':'' }}>Found</option>
          </select>
        </div>

        @if($item->image_url)
          <div class="field">
            <label>Current Image</label>
            <div class="preview">
              <img src="{{ $item->image_url }}" alt="image">
            </div>
            <label style="display:block; margin-top:10px;">
              <input type="checkbox" name="remove_image" value="1">
              Remove current image
            </label>
          </div>
        @endif

        <div class="field">
          <label for="image">New Image (optional)</label>
          <input id="image" type="file" name="image" accept="image/*">
          <div class="hint">Accepted: JPG, PNG, GIF, WEBP (max 5MB).</div>
        </div>

        <div class="actions">
          <button type="submit" class="btn">Save Changes</button>
        </div>
      </form>
    </div>

    <div class="side" aria-hidden="true">
      <h3>Tip</h3>
      <p>When marking an item as returned or claimed, keep the description updated so others know the outcome.</p>
    </div>
  </div>
</div>
</body>
</html>
