<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Post Lost or Found Item</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Page-scoped styles (frontend only; backend untouched) -->
  <style>
    .itemcreate .shell{
      max-width: 980px;
      margin: 24px auto;
      padding: 0 16px;
    }

    .itemcreate .panel{
      background:#fff;
      border:1px solid var(--border);
      border-radius:18px;
      box-shadow: var(--shadow);
      overflow:hidden;
      display:grid;
      grid-template-columns: 1fr;
    }
    @media (min-width: 960px){
      .itemcreate .panel{ grid-template-columns: 1.1fr .9fr; }
    }

    /* Left: form */
    .itemcreate .body{
      padding:26px 24px;
    }
    .itemcreate .title{
      margin:0 0 6px 0; color:var(--text-0);
      font-size:26px; letter-spacing:.2px;
    }
    .itemcreate .lead{ margin:0 0 16px 0; color:var(--muted); }

    /* Right: soft gradient info */
    .itemcreate .side{
      background: linear-gradient(180deg, var(--primary-100), #ffffff);
      border-left:1px solid var(--border);
      padding:26px 24px;
    }
    .itemcreate .side h3{ margin:0 0 6px; color:var(--text-0); }
    .itemcreate .side p{ margin:0; color:var(--muted); }

    /* Alerts */
    .itemcreate .alert-error{
      margin:0 0 14px 0;
      background:#ffe9ea;
      color:#7a0b1b;
      border:1px solid #ffd0d5;
      border-radius:12px;
      padding:10px 12px;
    }
    .itemcreate .alert-error ul{ margin:0 0 0 18px; }

    /* Form fields */
    .itemcreate form{
      display:grid; gap:14px; max-width:520px;
    }
    .itemcreate .field label{
      display:block; font-weight:700; color:var(--text-0); margin-bottom:6px;
    }
    .itemcreate input[type=text],
    .itemcreate input[type=date],
    .itemcreate input[type=file],
    .itemcreate select,
    .itemcreate textarea{
      width:100%;
      border:1px solid var(--border);
      border-radius:12px;
      padding:12px;
      background:#fff;
      outline:none;
      font-size:15px;
      transition: box-shadow .15s ease, border-color .15s ease;
    }
    .itemcreate textarea{ min-height:130px; resize:vertical; }
    .itemcreate input:focus,
    .itemcreate select:focus,
    .itemcreate textarea:focus{
      border-color:var(--primary-300);
      box-shadow:0 0 0 3px rgba(62,160,255,.22);
    }

    /* Vertical blue primary button */
    .itemcreate .actions{
      display:flex; flex-direction:column; gap:10px; margin-top:6px; max-width:520px;
    }
    .itemcreate .btn{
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
    .itemcreate .btn:hover{ filter:brightness(1.06); box-shadow:0 16px 34px rgba(47,128,237,.32); transform:translateY(-2px); }
    .itemcreate .btn:active{ transform:translateY(0); }

    /* Small helper text */
    .itemcreate .hint{ color:var(--muted); font-size:12px; margin-top:4px; }
  </style>

  <!-- Theme (colors) -->
  <link rel="stylesheet" href="{{ asset('css/blue-theme.css') }}">
</head>
<body class="itemcreate">
@include('partials.topbar')

<div class="shell">
  <div class="panel">
    <div class="body">
      <h2 class="title">Post Lost or Found Item</h2>
      <p class="lead">Add details so people can quickly recognize and recover the item.</p>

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
      <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="field">
          <label for="title">Title</label>
          <input id="title" type="text" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="field">
          <label for="description">Description</label>
          <textarea id="description" name="description" required>{{ old('description') }}</textarea>
          <div class="hint">Include identifying marks, color, brand, or where it was last seen.</div>
        </div>

        <div class="field">
          <label for="category">Category</label>
          <input id="category" type="text" name="category" value="{{ old('category') }}" required>
        </div>

        <div class="field">
          <label for="location">Location</label>
          <input id="location" type="text" name="location" value="{{ old('location') }}" required>
        </div>

        <div class="field">
          <label for="date">Date</label>
          <input id="date" type="date" name="date" value="{{ old('date') }}" required>
        </div>

        <div class="field">
          <label for="status">Status</label>
          <select id="status" name="status" required>
            <option value="Lost"  {{ old('status')==='Lost' ? 'selected':'' }}>Lost</option>
            <option value="Found" {{ old('status')==='Found'? 'selected':'' }}>Found</option>
          </select>
        </div>

        <div class="field">
          <label for="image">Image</label>
          <input id="image" type="file" name="image" accept="image/*">
          <div class="hint">Accepted: JPG, PNG, GIF, WEBP (max 5MB).</div>
        </div>

        <div class="actions">
          <button type="submit" class="btn">Post Item</button>
        </div>
      </form>
    </div>

    <div class="side" aria-hidden="true">
      <h3>Tips for better matches</h3>
      <p>Clear, well-lit photos and specific descriptions help others recognize items faster. Add a rough time and exact area to improve visibility.</p>
    </div>
  </div>
</div>
</body>
</html>
