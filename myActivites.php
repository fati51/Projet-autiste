<?php
session_start();

try {
    $bdd = new PDO(
        'mysql:host=localhost;dbname=autiste;charset=utf8',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (Exception $e) {
    die('Erreur BDD : ' . $e->getMessage());
}

// Vérifier connexion
if (!isset($_SESSION['auth'])) {
    header('Location: login.php');
    exit;
}

// Récupérer les activités de l'utilisateur
$getActivities = $bdd->prepare("SELECT * FROM activites WHERE user_id = ?");
$getActivities->execute([$_SESSION['id']]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mes activités</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

    <h2 class="mb-4">Mes activités</h2>

    <table class="table table-bordered table-striped text-center">

        <thead class="table-dark">
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Âge</th>
                <th>Statut</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php while ($activity = $getActivities->fetch()): ?>
            <tr>

                <td><?= htmlspecialchars($activity['title']) ?></td>

                <td><?= htmlspecialchars($activity['categorie']) ?></td>

                <td>
                    <?= $activity['age_min'] ?> - <?= $activity['age_max'] ?> ans
                </td>

                <td>
                    <?php if ($activity['status'] === 'pending'): ?>
                        <span class="badge bg-warning">En attente</span>

                    <?php elseif ($activity['status'] === 'approved'): ?>
                        <span class="badge bg-success">Validée</span>

                    <?php else: ?>
                        <span class="badge bg-danger">Refusée</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if(!empty($activity['image'])): ?>
                        <img src="uploads/<?= htmlspecialchars($activity['image']) ?>" width="80">
                    <?php else: ?>
                        Pas d'image
                    <?php endif; ?>
                </td>

                <td>
                    <!-- Bouton Modifier -->
                    <a href="update.php?id=<?= $activity['id'] ?>" 
                       class="btn btn-primary btn-sm">
                        Modifier
                    </a>

                    <!-- Bouton Supprimer -->
                    <a href="actions/delectAction.php?id=<?= $activity['id'] ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Tu veux vraiment supprimer cette activité ?')">
                        Supprimer
                    </a>
                </td>

            </tr>
        <?php endwhile; ?>

        </tbody>

    </table>

</div>

</body>
</html>