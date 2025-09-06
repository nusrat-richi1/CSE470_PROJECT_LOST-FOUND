<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Page-scoped styles (frontend only; backend untouched) -->
  <style>
    .home .shell{
      max-width:1000px; margin:22px auto; padding:0 16px;
    }

    .home .hero{
      background: linear-gradient(180deg, var(--primary-100), #ffffff);
      border:1px solid var(--border);
      border-radius:28px;
      box-shadow: var(--shadow);
      padding:36px 28px;
      display:grid; gap:22px;
    }
    @media(min-width:980px){
      .home .hero{ grid-template-columns: 1.15fr .85fr; align-items:center; }
    }

    .home .hero h1{
      margin:0 0 10px 0; color:var(--text-0);
      font-size:40px; line-height:1.1; letter-spacing:.2px;
    }
    .home .lead{
      color:var(--muted); font-size:18px; margin:0 0 22px 0;
    }

    /* Vertical, full-width CTA stack */
    .home .vstack{
      display:flex; flex-direction:column; gap:14px;
      width:100%; max-width:420px;
    }

    /* Make every button BLUE, big, and full width.
       Theme loads after this, so we use higher specificity + !important
       only for sizing so colors still come from the theme. */
    .home .vstack .btn{
      display:flex; align-items:center; justify-content:center; gap:12px;
      width:100%;
      min-height:56px;
      padding:16px 22px !important;     /* bigger */
      border-radius:16px !important;     /* softer corners */
      font-weight:800 !important;        /* bolder */
      font-size:17px !important;         /* bigger text */
      text-decoration:none;
      box-shadow:0 14px 32px rgba(47,128,237,.28);
      transform:translateY(0);
      transition: transform .08s ease, box-shadow .15s ease, filter .15s ease;
    }
    .home .vstack .btn:hover{
      filter:brightness(1.06);
      box-shadow:0 18px 38px rgba(47,128,237,.34);
      transform:translateY(-2px);
    }
    .home .vstack .btn:active{ transform:translateY(0); }

    /* Icons inside buttons (optional, keeps a premium feel) */
    .home .btn .icon{ width:22px; height:22px; display:inline-block; line-height:0; }

    /* Right info card (decorative; no backend deps) */
    .home .card{
      background:#fff; border:1px solid var(--border); border-radius:20px;
      box-shadow: var(--shadow); padding:20px;
    }
    .home .card h3{ margin:0 0 8px; color:var(--text-0); font-size:20px; }
    .home .card p{ margin:0; color:var(--muted); font-size:15px; }

    /* Flash message */
    .home .alert-success{
      background:#ecfdf5; color:#065f46; border:1px solid #a7f3d0;
      padding:12px 14px; border-radius:12px; margin:0 0 16px 0;
    }

    .home .inline-form{ display:block; margin:0; } /* vertical stack -> block */
  </style>

  <!-- Theme (keeps the blue brand styling) -->
  <link rel="stylesheet" href="{{ asset('css/blue-theme.css') }}">
</head>
<body class="home">
@include('partials.topbar')

<div class="shell">
  @if(session('success'))
    <div class="alert-success">{{ session('success') }}</div>
  @endif

  <section class="hero" aria-labelledby="hero-title">
    <div>
      <h1 id="hero-title">Welcome</h1>
      <p class="lead">Find lost items, report issues, and reconnect people with their belongings—fast and safely.</p>

      <!-- ALL BLUE BUTTONS, STACKED VERTICALLY -->
      <div class="vstack">
        <!-- Primary CTA -->
        <a class="btn" href="{{ route('items.index') }}">
          <span class="icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M4 6h16v2H4zM4 11h16v2H4zM4 16h10v2H4z"/></svg>
          </span>
          Browse Items
        </a>

        @auth
          <a class="btn" href="{{ route('dashboard') }}">
            <span class="icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M3 3h8v8H3zM13 3h8v5h-8zM13 10h8v11h-8zM3 13h8v8H3z"/></svg>
            </span>
            Dashboard
          </a>

          <form class="inline-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn">
              <span class="icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M10 17l1.41-1.41L8.83 13H21v-2H8.83l2.58-2.59L10 7l-5 5 5 5zM3 19h6v2H3a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h6v2H3z"/></svg>
              </span>
              Logout
            </button>
          </form>

          <span class="muted" style="margin-top:6px;">Hello, <strong>{{ auth()->user()->name }}</strong>!</span>
        @else
          <a class="btn" href="{{ route('register.form') }}">
            <span class="icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M15 8a5 5 0 1 1-10 0 5 5 0 0 1 10 0zM4 20a7 7 0 0 1 14 0v1H4v-1zm16-9h-2V9h-2v2h-2v2h2v2h2v-2h2z"/></svg>
            </span>
            Register
          </a>
          <a class="btn" href="{{ route('login.form') }}">
            <span class="icon" aria-hidden="true">
              <svg viewBox="0 0 24 24" width="22" height="22" fill="currentColor"><path d="M10 17l1.41-1.41L8.83 13H21v-2H8.83l2.58-2.59L10 7l-5 5 5 5z"/></svg>
            </span>
            Login
          </a>
        @endauth
      </div>
    </div>

    <!-- Decorative right panel (optional) -->
    <div class="card" aria-hidden="true">
      <h3>Fast. Simple. Helpful.</h3>
      <p>Post a lost or found item, message owners privately, and keep the community safe with reports.</p>
    </div>
  </section>
</div>
</body>
</html>
