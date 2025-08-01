<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand mx-auto" href="/">
      <img src="{{ asset('images/cowork.logo.png') }}" class="img-fluid">
    </a>
    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
      <div class="navbar-nav ms-2">
        @if(Auth::check())
        
              @if(Auth::user()->isAdmin == 0)
                <a class="nav-link" href="/mybookings">My Bookings</a>
              @else 
              <a class="nav-link" href="/dashboard">Dashboard</a>
              @endif

          <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button class="btn">Logout</button>
          </form>
        
        @else
            <a class="nav-link" href="/login">Login</a>
            <a class="nav-link" href="/register">Register</a>
        @endif
      </div>
    </div>
  </div>
</nav>