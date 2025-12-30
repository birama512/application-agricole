<nav class="navbar navbar-expand-lg bg-danger fixed-top" data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      Gestion de la comptabilité
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">

        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="{{ route('produits.index') }}">
            Produits
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link active" href="{{ route('recoltes.index') }}">
            Recolte
          </a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle active" href="#"  data-bs-toggle="dropdown">
            Mouvements
          </a>
          <ul class="dropdown-menu bg-primary">
            <li><a class="dropdown-item" href="{{ route('ventes.index') }}">Ventes</a></li>
            <li><a class="dropdown-item" href="{{ route('pertes.index') }}">Pertes</a></li>
            <li><a class="dropdown-item" href="{{ route('prix.index') }}">Prix</a></li>
          </ul>
        </li>
      </ul>

      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Rechercher..." aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Rechercher</button>
      </form>
      <ul class="navbar-nav ms-auto">
          <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle me-3" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-person-circle"></i>
              </a>
              <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#">Mon profil</a></li>
                <li><a class="dropdown-item" href="#">Déconnexion</a></li>
              </ul>
          </li>
      </ul>
    </div>
  </div>
</nav>