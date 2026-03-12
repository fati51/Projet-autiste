<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Page d’accueil - Autisme</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<header>
  <?php require "includes/navbar.php"; ?>
</header>

<main>

  <!-- Phrase d'accroche -->
  <section class="container mt-5 text-center">
    <h1 class="phrase">
      Chaque personne autiste est unique, comme chacun d’entre nous
    </h1>
  </section>

  <!-- Carousel -->
  <section class="container mt-4">
    <div class="row justify-content-center">
      <div class="col-md-6">

        <div id="carouselAutisme" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner">

            <div class="carousel-item active">
              <img src="./Images/23646123.webp" class="d-block w-100 rounded" alt="Personne autiste - illustration">
            </div>

            <div class="carousel-item">
              <img src="./Images/Credit_photo_Johanne_Tarrene_13_1024x1024.webp" class="d-block w-100 rounded" alt="Interaction sociale">
            </div>

            <div class="carousel-item">
              <img src="./Images/Jeu-pour-encourager-la-communication-non-verbale-FB.jpg" class="d-block w-100 rounded" alt="Jeu et communication">
            </div>

            <div class="carousel-item">
              <img src="./Images/therapie-par-le-jeu.jpg" class="d-block w-100 rounded" alt="Thérapie par le jeu">
            </div>

          </div>

          <button class="carousel-control-prev" type="button"
                  data-bs-target="#carouselAutisme" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
          </button>

          <button class="carousel-control-next" type="button"
                  data-bs-target="#carouselAutisme" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
          </button>

        </div>

      </div>
    </div>
  </section>

</main>

<!-- (Footer à ajouter plus tard si tu veux) -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
