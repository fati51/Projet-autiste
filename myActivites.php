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

// récupérer activités utilisateur connecté
$getActivities = $bdd->prepare(
    "SELECT * FROM activites WHERE user_id = ?"
);
$getActivities->execute([$_SESSION['id']]);
?>

<h2>Mes activités</h2>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Catégorie</th>
            <th>Âge</th>
            <th>Statut</th>
            <th>Image</th>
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

        </tr>
    <?php endwhile; ?>

    </tbody>
</table>