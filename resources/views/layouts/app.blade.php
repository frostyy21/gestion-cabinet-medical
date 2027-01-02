<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cabinet Médical</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>

<body>
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ route('accueil') }}">Cabinet Médical</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          @auth
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Tableau de bord</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('rendez-vous.*') ? 'active' : '' }}" href="{{ route('rendez-vous.index') }}">Rendez-vous</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('patients.*') ? 'active' : '' }}" href="{{ route('patients.index') }}">Patients</a>
          </li>

          @if (auth()->user()->role !== 'medecin')
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('medecins.*') ? 'active' : '' }}" href="{{ route('medecins.index') }}">Médecins</a>
          </li>
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('disponibilites.*') ? 'active' : '' }}" href="{{ route('disponibilites.index') }}">Disponibilités</a>
          </li>
          @endif

          @if (auth()->user()->role !== 'secretaire')
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle {{ request()->routeIs('consultations.*', 'medicaments.*', 'ordonnances.*', 'details.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Dossier médical
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item {{ request()->routeIs('consultations.*') ? 'active' : '' }}" href="{{ route('consultations.index') }}">Consultations</a></li>
              <li><a class="dropdown-item {{ request()->routeIs('ordonnances.*') ? 'active' : '' }}" href="{{ route('ordonnances.index') }}">Ordonnances</a></li>
              <li><a class="dropdown-item {{ request()->routeIs('details.*') ? 'active' : '' }}" href="{{ route('details.index') }}">Lignes d'ordonnance</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item {{ request()->routeIs('medicaments.*') ? 'active' : '' }}" href="{{ route('medicaments.index') }}">Médicaments</a></li>
            </ul>
          </li>
          @endif
          @endauth
        </ul>
        <div class="d-flex">
          @auth
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-light btn-sm">Déconnexion</button>
          </form>
          @else
          <a class="btn btn-light btn-sm" href="{{ route('login') }}">Connexion</a>
          @endauth
        </div>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    @if(session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
    @endif
    @if($errors->any())
    <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    @yield('content')
  </main>

  <footer class="text-center pb-3">
    <a href="{{ route('mentions') }}" class="text-muted text-decoration-none">Mentions légales et confidentialité</a>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="{{ asset('js/app.js') }}"></script>
</body>

</html>