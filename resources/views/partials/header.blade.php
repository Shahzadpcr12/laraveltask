<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="{{ route('site.index') }}">RugCleanCo</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMain">
      <ul class="navbar-nav ms-auto align-items-lg-center">
        <li class="nav-item"><a class="nav-link" href="{{ route('site.index') }}">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('site.about') }}">About</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Services</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('site.service-a') }}">Service A</a></li>
            <li><a class="dropdown-item" href="{{ route('site.service-b') }}">Service B</a></li>
          </ul>
        </li>

        <li class="nav-item ms-3">
          <a class="btn btn-primary" href="#book" style="background:var(--button-fill); border:none;">Book A Cleaner</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
