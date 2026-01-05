<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top shadow">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
      <i class="bi bi-graph-up"></i> Dashboard
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('produits.*') ? 'active fw-bold' : '' }}"
             href="{{ route('produits.index') }}">
            <i class="bi bi-box-seam"></i> Produits
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('recoltes.*') ? 'active fw-bold' : '' }}"
             href="{{ route('recoltes.index') }}">
            <i class="bi bi-tree"></i> Recoltes
          </a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle {{ request()->routeIs('ventes.*','pertes.*','prix.*') ? 'active fw-bold' : '' }}"
             href="#" data-bs-toggle="dropdown">
            <i class="bi bi-arrow-left-right"></i> Mouvements
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{ route('ventes.index') }}"><i class="bi bi-cash-coin"></i> Ventes</a></li>
            <li><a class="dropdown-item" href="{{ route('pertes.index') }}"><i class="bi bi-exclamation-triangle"></i> Pertes</a></li>
            <li><a class="dropdown-item" href="{{ route('prix.index') }}"><i class="bi bi-tags"></i> Prix</a></li>
          </ul>
        </li>

      </ul>

      <form class="d-flex me-3" role="search" method="get" action="{{ route('recherche') }}">
        <input required class="form-control form-control-sm me-2" name="rech" value="{{ request('rech') }}" type="search" placeholder="Rechercher...">
        <button class="btn btn-outline-light btn-sm" type="submit">
          <i class="bi bi-search"></i>
        </button>
      </form>

      <ul class="navbar-nav ms-auto">
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle fs-5"></i>
          </a>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="#"><i class="bi bi-person"></i> Mon profil</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form action="{{ route('logout') }}" method="post">
                @csrf
                <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> Déconnexion</button>
              </form>
              </a>
            </li>
          </ul>
        </li>
      </ul>

    </div>
  </div>
</nav>
