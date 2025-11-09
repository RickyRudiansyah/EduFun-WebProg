<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduFun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f4f4; }
        .navbar-brand { font-weight: bold; font-style: italic; }
        .footer { background: #1a202c; color: white; padding: 20px 0; text-align: center; margin-top: 50px;}
    </style>
  </head>
  <body>

    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm py-3">
      <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">EduFun</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav gap-4">
            <li class="nav-item"><a class="nav-link {{ Request::routeIs('home') ? 'active fw-bold' : '' }}" href="{{ route('home') }}">Home</a></li>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle {{ Request::routeIs('category') ? 'active fw-bold' : '' }}" href="#" role="button" data-bs-toggle="dropdown">Category</a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('category', 'interactive-multimedia') }}">Interactive Multimedia</a></li>
                <li><a class="dropdown-item" href="{{ route('category', 'software-engineering') }}">Software Engineering</a></li>
              </ul>
            </li>

            <li class="nav-item"><a class="nav-link {{ Request::routeIs('writers') ? 'active fw-bold' : '' }}" href="{{ route('writers') }}">Writers</a></li>
            <li class="nav-item"><a class="nav-link {{ Request::routeIs('about') ? 'active fw-bold' : '' }}" href="{{ route('about') }}">About Us</a></li>
            <li class="nav-item"><a class="nav-link {{ Request::routeIs('popular') ? 'active fw-bold' : '' }}" href="{{ route('popular') }}">Popular</a></li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container mt-5" style="min-height: 60vh;">
        @yield('content')
    </div>

    <div class="footer">
        &copy; EduFun 2024 | Web Programming | Ricky Rudiansyah | 2702243016
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
