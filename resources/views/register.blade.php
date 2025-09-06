<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Register</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Page-scoped styles (frontend only; won't affect other pages) -->
  <style>
    .auth .shell{
      max-width: 960px;
      margin: 24px auto;
      padding: 0 16px;
    }

    .auth .panel{
      background:#fff;
      border:1px solid var(--border);
      border-radius:18px;
      box-shadow: var(--shadow);
      overflow:hidden;
      display:grid;
      grid-template-columns: 1fr;
    }
    @media (min-width: 900px){
      .auth .panel{ grid-template-columns: 1.1fr .9fr; }
    }

    .auth .side{
      background: linear-gradient(180deg, var(--primary-100), #ffffff);
      border-right:1px solid var(--border);
      padding:26px 24px;
    }
    .auth .side h1{
      margin:0 0 6px 0; color:var(--text-0);
      font-size:28px; letter-spacing:.2px;
    }
    .auth .side p{ margin:0; color:var(--muted); }

    .auth .body{
      padding:26px 24px;
    }

    .auth .alert-error{
      margin:0 0 14px 0;
      background:#ffe9ea;
      color:#7a0b1b;
      border:1px solid #ffd0d5;
      border-radius:12px;
      padding:10px 12px;
    }
    .auth .alert-error ul{ margin:0 0 0 18px; }

    .auth form{
      display:grid; gap:14px;
      max-width: 460px;
    }
    .auth .field label{
      display:block; font-weight:700; color:var(--text-0); margin-bottom:6px;
    }
    .auth input[type=text],
    .auth input[type=email],
    .auth input[type=password]{
      width:100%;
      border:1px solid var(--border);
      border-radius:12px;
      padding:12px 12px;
      background:#fff;
      outline:none;
      font-size:15px;
      transition: box-shadow .15s ease, border-color .15s ease;
    }
    .auth input:focus{
      border-color:var(--primary-300);
      box-shadow:0 0 0 3px rgba(62,160,255,.22);
    }

    /* Vertical blue buttons */
    .auth .actions{
      display:flex; flex-direction:column; gap:10px; margin-top:6px;
      max-width:460px;
    }
    .auth .btn{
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
    .auth .btn:hover{ filter:brightness(1.06); box-shadow:0 16px 34px rgba(47,128,237,.32); transform:translateY(-2px); }
    .auth .btn:active{ transform:translateY(0); }

    .auth .alt{
      text-align:center;
      color:var(--muted);
      margin-top:4px;
    }
    .auth .alt a{
      color:var(--primary-700); text-decoration:none; font-weight:700;
    }
    .auth .alt a:hover{ color:var(--primary-600); }
  </style>

  <!-- Theme (colors) -->
  <link rel="stylesheet" href="{{ asset('css/blue-theme.css') }}">
</head>
<body class="auth">
@include('partials.topbar')

<div class="shell">
  <div class="panel">
    <div class="side">
      <h1>Create Account</h1>
      <p>Join the community—post, find, and report items with confidence.</p>
    </div>

    <div class="body">
      @if ($errors->any())
        <div class="alert-error">
          <ul>
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('register.submit') }}">
        @csrf

        <div class="field">
          <label for="name">Name</label>
          <input id="name" type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="field">
          <label for="email">Email</label>
          <input id="email" type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="field">
          <label for="password">Password</label>
          <input id="password" type="password" name="password" required>
        </div>

        <div class="field">
          <label for="password_confirmation">Confirm Password</label>
          <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>

        <div class="actions">
          <button type="submit" class="btn">Register</button>
          <div class="alt">
            Already have an account?
            <a href="{{ route('login.form') }}">Login</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>
