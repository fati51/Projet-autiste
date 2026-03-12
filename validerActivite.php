<?php
require('actions/validiteActiviteAction.php');
?>

<h2>Activités à valider</h2>

<table border="1">
    <thead>
        <tr>
            <th>Titre</th>
            <th>Description</th>
            <th>Catégorie</th>
            <th>Âge Min</th>
            <th>Âge Max</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach ($activities as $activity): ?>

        <tr>

            <td>
                <?= htmlspecialchars($activity['title']); ?>
            </td>

            <td>
                <?= htmlspecialchars($activity['description']); ?>
            </td>

            <td>
                <?= htmlspecialchars($activity['categorie']); ?>
            </td>

            <td>
                <?= $activity['age_min']; ?>
            </td>

            <td>
                <?= $activity['age_max']; ?>
            </td>

            <td>
                <?php if(!empty($activity['image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($activity['image']); ?>" width="80">
                <?php else: ?>
                    Pas d'image
                <?php endif; ?>
            </td>

            <td>

                <form method="POST">

                    <input type="hidden" name="id" value="<?= $activity['id']; ?>">

                    <button type="submit" name="approve">
                        Valider
                    </button>

                </form>

            </td>

        </tr>

    <?php endforeach; ?>

    </tbody>
</table>

