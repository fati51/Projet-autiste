



<?php  require ('actions/detailActivitesAction.php');
 require ('includes/navbar.php')

?>;




<div class="container mt-5">

    <a href="allActivites.php" class="btn btn-secondary mb-3">← Retour aux activités</a>

    <div class="card shadow-sm rounded">
        
        <?php if(!empty($activity['image'])): ?>
            <img src="uploads/<?= htmlspecialchars($activity['image']); ?>" 
                 class="card-img-top" 
                 alt="<?= htmlspecialchars($activity['title']); ?>" 
                 style="height:300px; object-fit:cover;">
        <?php else: ?>
            <img src="uploads/default.png" 
                 class="card-img-top" 
                 alt="Image par défaut" 
                 style="height:100px; object-fit:cover;">
        <?php endif; ?>

        <div class="card-body">
            <h3 class="card-title"><?= htmlspecialchars($activity['title']); ?></h3>
            <p class="card-text"><strong>Catégorie :</strong> <?= htmlspecialchars($activity['categorie']); ?></p>
            <p class="card-text"><strong>Âge :</strong> <?= $activity['age_min']; ?> - <?= $activity['age_max']; ?> ans</p>
            <p class="card-text"><strong>Description :</strong><br> <?= nl2br(htmlspecialchars($activity['description'])); ?></p>
        </div>
    </div>

</div>