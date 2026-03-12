<?php
try {
    $bdd = new PDO(
        'mysql:host=localhost;dbname=autiste;charset=utf8',
        'root',
        '',
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch(Exception $e){
    die('Erreur : ' . $e->getMessage());
}

$getActivities = $bdd->prepare(
    "SELECT * FROM activites WHERE status = 'approved'"
);
$getActivities->execute();
?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Activités disponibles</h2>

    <div class="row g-4"> <!-- g-4 = gap entre cartes -->

    <?php while($activity = $getActivities->fetch()): ?>

        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card h-100 shadow-sm rounded">
                
                <?php if(!empty($activity['image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($activity['image']); ?>" 
                         class="card-img-top" 
                         alt="<?= htmlspecialchars($activity['title']); ?>" 
                         style="height:180px; object-fit:cover;">
                <?php else: ?>
                    <img src="uploads/default.png" 
                         class="card-img-top" 
                         alt="Image par défaut" 
                         style="height:180px; object-fit:cover;">
                <?php endif; ?>

                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= htmlspecialchars($activity['title']); ?></h5>
                    <p class="card-text"><?= htmlspecialchars($activity['categorie']); ?></p>
                    <p class="card-text">Âge : <?= $activity['age_min']; ?> - <?= $activity['age_max']; ?> ans</p>
                    <a href="detailActivites.php?id=<?= $activity['id']; ?>" class="btn btn-primary mt-auto">
                        Voir l'activité
                    </a>
                </div>

            </div>
        </div>

    <?php endwhile; ?>

    </div>
</div>