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
          @php
          $liens = ['rendez-vous' => 'Rendez-vous', 'patients' => 'Patients'];
          if (auth()->user()->role !== 'medecin') {
          $liens += ['medecins' => 'Médecins', 'disponibilites' => 'Disponibilités'];
          }
          if (auth()->user()->role !== 'secretaire') {
          $liens += ['consultations' => 'Consultations', 'medicaments' => 'Médicaments', 'ordonnances' => 'Ordonnances', 'details' => 'Lignes'];
          }
          @endphp
          @foreach($liens as $r => $nom)
          <li class="nav-item">
            <a class="nav-link {{ request()->routeIs($r.'.*') ? 'active' : '' }}" href="{{ route($r.'.index') }}">{{ $nom }}</a>
          </li>
          @endforeach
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