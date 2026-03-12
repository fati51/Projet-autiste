



<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <!-- Logo + texte -->
    <a class="navbar-brand d-flex align-items-center" href="index.html">
      <img src="Images/cropped-Logo.jpg" alt="Logo Autisme" width="50" class="me-2">
      <span>Autisme</span>
    </a>

    <!-- Hamburger -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Liens et recherche -->
    <div class="collapse navbar-collapse" id="navbarContent">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.html">Accueil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="definitionautisme.html">C’est quoi l’autisme</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="allActivites.php">Les activités</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Forum</a>
        </li>
      </ul>

      <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') { ?>
    <a href="admin.php">Admin</a>
<?php } ?>


      <form class="d-flex ms-lg-3 mt-2 mt-lg-0" role="search">
        <input class="form-control me-2" type="search" placeholder="Rechercher">
        <button class="btn btn-outline-light" type="submit">Recherche</button>
      </form>
    </div>
  </div>
</nav>
