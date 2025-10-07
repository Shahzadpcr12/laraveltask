<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>@yield('title', 'Rug Cleaning')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

  <style>

    body{ font-family: 'Poppins', sans-serif; color:var(--text-muted); }
    h1,h2,h3 { font-family: 'Montserrat', sans-serif; color:#0b2b45; }
    .hero{
      background: url('https://images.pexels.com/photos/276583/pexels-photo-276583.jpeg') center/cover no-repeat;
      padding: 100px 0;
      color:#fff;
      position:relative;
    }
    .hero::after{
      content:""; position:absolute; inset:0; background: rgba(0,0,0,0.32);
    }
    .hero .container{ position:relative; z-index:2; }
    .promo-bar{ background:var(--primary-bg); color:#fff; padding:18px 0; text-align:center; font-weight:600; }
    .about-section{ background: #fff; padding:60px 0; }
    .about-card{ background:var(--secondary-bg); padding:30px; border-radius:6px; }
    .btn-outline-custom{ border-color:var(--button-fill); color:var(--button-fill); }
    footer{ background:#042033; color:#fff; padding:30px 0; }
    @media (max-width:768px){ .hero{ padding:60px 0 } }
  </style>

  @stack('head')
</head>
<body>

  @include('partials.header')

  <main>
    @yield('content')
  </main>

  @include('partials.footer')

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  @stack('scripts')
</body>
</html>
