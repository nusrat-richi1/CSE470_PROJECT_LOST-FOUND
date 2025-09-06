@php
  $unreadCount = auth()->check() ? auth()->user()->unreadNotifications()->count() : 0;
  $isAdmin = auth()->check() ? (auth()->user()->is_admin ?? false) : false;
@endphp

<style>
  /* Topbar (scoped to this partial) */
  .topbar{ position:sticky; top:0; z-index:50; background:#fff;
           border-bottom:1px solid var(--border, #e5e7eb); box-shadow: var(--shadow, 0 6px 20px rgba(0,0,0,.06)); }
  .topbar .inner{ max-width:1100px; margin:0 auto; padding:10px 16px;
                  display:flex; align-items:center; justify-content:space-between; gap:10px; flex-wrap:wrap; }
  .topbar .brand{ font-weight:900; letter-spacing:.2px; color:var(--primary-800, #1e40af); text-decoration:none; }
  .topbar .brand:hover{ color:var(--primary-600, #2563eb); }

  .topbar .links{ display:flex; align-items:center; gap:8px; flex-wrap:wrap; }

  .topbar .link,
  .topbar .btn-link{
    display:inline-flex; align-items:center; gap:8px;
    padding:8px 12px; min-height:38px;
    border-radius:12px; border:1px solid var(--primary-200, #bfdbfe);
    background:var(--primary-50, #eff6ff);
    color:var(--primary-800, #1e40af); font-weight:800; text-decoration:none;
    transition: filter .12s ease, box-shadow .12s ease, transform .08s ease, border-color .12s ease;
  }
  .topbar .link:hover,
  .topbar .btn-link:hover{ filter:brightness(1.04); border-color:var(--primary-300, #93c5fd); }

  .topbar .link.active{
    background:linear-gradient(180deg, var(--primary-500, #3b82f6), var(--primary-600, #2563eb));
    color:#fff; border-color:transparent;
    box-shadow:0 10px 24px rgba(47,128,237,.24);
  }

  .topbar .badge{
    display:inline-block; padding:2px 8px; border-radius:999px;
    background:var(--primary-600, #2563eb); color:#fff; font-size:12px; font-weight:900;
  }

  /* Logout button styled like a link-pill */
  .topbar form.logout{ display:inline; margin:0; }
  .topbar form.logout button{
    all:unset; cursor:pointer;
    display:inline-flex; align-items:center; gap:8px;
    padding:8px 12px; min-height:38px;
    border-radius:12px; border:1px solid var(--primary-200, #bfdbfe);
    background:var(--primary-50, #eff6ff);
    color:var(--primary-800, #1e40af); font-weight:800;
  }
  .topbar form.logout button:hover{ filter:brightness(1.04); border-color:var(--primary-300, #93c5fd); }
</style>

<nav class="topbar" role="navigation" aria-label="Main">
  <div class="inner">
    <a class="brand" href="{{ route('home') }}">Lost&Found</a>

    <div class="links">
      <a class="link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
      <a class="link {{ request()->routeIs('items.*') ? 'active' : '' }}" href="{{ route('items.index') }}">Items</a>

      @auth
        <a class="link {{ request()->routeIs('messages.*') ? 'active' : '' }}" href="{{ route('messages.index') }}">
          Messages
        </a>

        <a class="link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">
          Notifications <span class="badge">{{ $unreadCount }}</span>
        </a>

        <a class="link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>

        @if($isAdmin)
          <a class="link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">Admin Reports</a>
          <a class="link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}" href="{{ route('admin.announcements.create') }}">Announcement</a>
        @endif

        <form class="logout" action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit">Logout</button>
        </form>
      @else
        <a class="link {{ request()->routeIs('login.*') ? 'active' : '' }}" href="{{ route('login.form') }}">Login</a>
        <a class="link {{ request()->routeIs('register.*') ? 'active' : '' }}" href="{{ route('register.form') }}">Register</a>
      @endauth
    </div>
  </div>
</nav>
