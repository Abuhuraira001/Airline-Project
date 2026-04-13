<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SkyWave Airlines — @yield('title', 'Home')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
  :root {
    --navy:   #0a1628;
    --mid:    #112240;
    --gold:   #c9a84c;
    --gold2:  #e8c878;
    --sky:    #4fa3e0;
    --light:  #f0f4f8;
    --white:  #ffffff;
    --muted:  #8a9bb0;
    --danger: #e05454;
    --success:#3dbf7a;
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--navy);
    color: var(--white);
    min-height: 100vh;
  }

  /* NAV */
  nav {
    background: rgba(10,22,40,0.95);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid rgba(201,168,76,0.2);
    padding: 0 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    height: 68px;
    position: sticky;
    top: 0;
    z-index: 100;
  }
  .logo {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    color: var(--gold);
    text-decoration: none;
    letter-spacing: 0.02em;
  }
  .logo span { color: var(--white); }
  nav ul { list-style: none; display: flex; gap: 2rem; }
  nav ul a {
    color: var(--muted);
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 500;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    transition: color .2s;
  }
  nav ul a:hover { color: var(--gold); }

  /* HERO */
  .hero {
    background: linear-gradient(135deg, #0a1628 0%, #112240 50%, #0d1f3c 100%);
    padding: 4rem 2rem 3rem;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .hero::before {
    content: '';
    position: absolute;
    top: -60px; left: 50%; transform: translateX(-50%);
    width: 600px; height: 600px;
    background: radial-gradient(ellipse, rgba(201,168,76,0.08) 0%, transparent 70%);
    pointer-events: none;
  }
  .hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 5vw, 3.5rem);
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold2) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.75rem;
  }
  .hero p { color: var(--muted); font-size: 1.05rem; }

  /* SEARCH CARD */
  .search-card {
    background: var(--mid);
    border: 1px solid rgba(201,168,76,0.15);
    border-radius: 16px;
    padding: 2rem;
    max-width: 900px;
    margin: 0 auto 3rem;
  }
  .search-grid {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr auto;
    gap: 1rem;
    align-items: end;
  }
  @media(max-width:700px){ .search-grid { grid-template-columns: 1fr 1fr; } }

  .field label {
    display: block;
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: var(--gold);
    margin-bottom: 0.45rem;
    font-weight: 600;
  }
  .field input, .field select {
    width: 100%;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 8px;
    padding: 0.75rem 1rem;
    color: var(--white);
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem;
    outline: none;
    transition: border-color .2s;
  }
  .field input:focus, .field select:focus {
    border-color: var(--gold);
  }
  .field select option { background: var(--navy); }

  /* BUTTONS */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.75rem 1.5rem;
    border-radius: 8px;
    font-family: 'DM Sans', sans-serif;
    font-weight: 600;
    font-size: 0.9rem;
    letter-spacing: 0.03em;
    cursor: pointer;
    border: none;
    text-decoration: none;
    transition: all .2s;
  }
  .btn-gold {
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold2) 100%);
    color: var(--navy);
  }
  .btn-gold:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(201,168,76,0.35); }
  .btn-outline {
    background: transparent;
    border: 1px solid var(--gold);
    color: var(--gold);
  }
  .btn-outline:hover { background: rgba(201,168,76,0.1); }
  .btn-danger { background: var(--danger); color: #fff; }

  /* SECTION */
  .section { max-width: 1000px; margin: 0 auto; padding: 0 1.5rem 4rem; }
  .section-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    color: var(--gold);
    margin-bottom: 1.5rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid rgba(201,168,76,0.2);
  }

  /* FLIGHT CARD */
  .flight-card {
    background: var(--mid);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 14px;
    padding: 1.5rem;
    margin-bottom: 1rem;
    display: grid;
    grid-template-columns: 1fr auto 1fr auto auto;
    align-items: center;
    gap: 1.5rem;
    transition: border-color .2s, transform .2s;
  }
  .flight-card:hover {
    border-color: rgba(201,168,76,0.35);
    transform: translateY(-2px);
  }
  @media(max-width:700px){ .flight-card { grid-template-columns: 1fr 1fr; } }

  .city-code { font-family: 'Playfair Display', serif; font-size: 2rem; color: var(--white); }
  .city-name { font-size: 0.78rem; color: var(--muted); margin-top: 0.15rem; }
  .flight-time { font-size: 0.85rem; color: var(--sky); }

  .flight-line {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.25rem;
    min-width: 120px;
  }
  .line-bar {
    width: 100%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    position: relative;
  }
  .line-bar::before, .line-bar::after {
    content: '✦';
    position: absolute;
    top: -7px;
    color: var(--gold);
    font-size: 0.55rem;
  }
  .line-bar::before { left: 0; }
  .line-bar::after { right: 0; }
  .duration { font-size: 0.75rem; color: var(--muted); }

  .airline-name { font-size: 0.82rem; color: var(--muted); }
  .flight-num { font-size: 1rem; font-weight: 600; color: var(--white); }

  .price-block { text-align: right; }
  .price-tag {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    color: var(--gold);
  }
  .price-label { font-size: 0.72rem; color: var(--muted); }
  .seats-left { font-size: 0.78rem; color: var(--success); margin-top: 0.2rem; }

  /* BADGE */
  .badge {
    display: inline-block;
    padding: 0.25rem 0.65rem;
    border-radius: 20px;
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.04em;
    text-transform: uppercase;
  }
  .badge-scheduled { background: rgba(79,163,224,0.15); color: var(--sky); }
  .badge-boarding   { background: rgba(201,168,76,0.15); color: var(--gold); }
  .badge-confirmed  { background: rgba(61,191,122,0.15); color: var(--success); }
  .badge-cancelled  { background: rgba(224,84,84,0.15);  color: var(--danger); }

  /* FORM CARD */
  .form-card {
    background: var(--mid);
    border: 1px solid rgba(201,168,76,0.15);
    border-radius: 16px;
    padding: 2rem;
    max-width: 620px;
    margin: 0 auto;
  }
  .form-row { margin-bottom: 1.25rem; }
  .form-row label {
    display: block;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.07em;
    color: var(--gold);
    font-weight: 600;
    margin-bottom: 0.4rem;
  }
  .form-row input, .form-row select {
    width: 100%;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 8px;
    padding: 0.8rem 1rem;
    color: var(--white);
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem;
    outline: none;
    transition: border-color .2s;
  }
  .form-row input:focus, .form-row select:focus { border-color: var(--gold); }
  .form-row select option { background: var(--navy); }
  .error { color: var(--danger); font-size: 0.8rem; margin-top: 0.3rem; }

  /* TICKET */
  .ticket {
    background: var(--mid);
    border: 1px solid rgba(201,168,76,0.25);
    border-radius: 16px;
    max-width: 580px;
    margin: 0 auto;
    overflow: hidden;
  }
  .ticket-header {
    background: linear-gradient(135deg, var(--gold) 0%, var(--gold2) 100%);
    padding: 1.5rem 2rem;
    color: var(--navy);
  }
  .ticket-header h2 { font-family: 'Playfair Display', serif; font-size: 1.5rem; }
  .ticket-ref { font-size: 2rem; font-weight: 700; letter-spacing: 0.1em; margin-top: 0.25rem; }
  .ticket-body { padding: 2rem; }
  .ticket-row {
    display: flex;
    justify-content: space-between;
    padding: 0.75rem 0;
    border-bottom: 1px solid rgba(255,255,255,0.07);
  }
  .ticket-row:last-child { border-bottom: none; }
  .ticket-key { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--muted); }
  .ticket-val { font-weight: 600; color: var(--white); }
  .ticket-divider {
    border: none;
    border-top: 2px dashed rgba(201,168,76,0.2);
    margin: 0.5rem 0;
  }

  /* ALERT */
  .alert {
    background: rgba(224,84,84,0.1);
    border: 1px solid rgba(224,84,84,0.3);
    border-radius: 8px;
    padding: 0.8rem 1rem;
    color: var(--danger);
    margin-bottom: 1rem;
    font-size: 0.88rem;
  }
  .empty-state {
    text-align: center;
    padding: 3rem;
    color: var(--muted);
  }
  .empty-state .icon { font-size: 3rem; margin-bottom: 1rem; }
</style>
@stack('styles')
</head>
<body>

<nav>
  <a href="/" class="logo">Sky<span>Wave</span></a>
  <ul>
    <li><a href="/">Search Flights</a></li>
    <li><a href="/my-bookings">My Bookings</a></li>
  </ul>
</nav>

@yield('content')

</body>
</html>
