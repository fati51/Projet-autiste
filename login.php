<?php  require('actions/loginAction.php'); ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5 col-md-6">
    <h2 class="mb-4 text-center">Connexion</h2>

    <!-- Affichage des erreurs -->
    <?php if (!empty($errorMsg)): ?>
        <div class="alert alert-danger">
            <?= $errorMsg ?>
        </div>
    <?php endif; ?>

    <!-- FORMULAIRE -->
    <form method="POST">

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="password" class="form-control" required>
        </div>

        <!-- Le bouton doit s'appeler exactement "valider" -->
        <button type="submit" name="valider" class="btn btn-primary w-100">
            Se connecter
        </button>

    </form>

    <div class="text-center mt-3">
        <a href="signup.php">S'inscrire</a>
    </div>
</div>

</body>
</html>
