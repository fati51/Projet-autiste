<?php require('actions/updateActivitesAction.php'); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Modifier une activité</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Modifier une activité</h2>

    <form method="POST" enctype="multipart/form-data">

        <div class="mb-3">
            <label>Titre</label>
            <input type="text" class="form-control" name="title" value="<?php echo $title; ?>" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea class="form-control" name="description" required><?php echo $description; ?></textarea>
        </div>

        <div class="mb-3">
            <label>Âge minimum</label>
            <input type="number" class="form-control" name="age_min" value="<?php echo $age_min; ?>">
        </div>

        <div class="mb-3">
            <label>Âge maximum</label>
            <input type="number" class="form-control" name="age_max" value="<?php echo $age_max; ?>">
        </div>

        <div class="mb-3">
            <label>Catégorie</label>
            <input type="text" class="form-control" name="categorie" value="<?php echo $categorie; ?>">
        </div>

        <div class="mb-3">
            <label>Image actuelle</label><br>
            <?php if($image != "") { echo "<img src='uploads/$image' width='150'>"; } ?>
        </div>

        <div class="mb-3">
            <label>Changer l'image</label>
            <input type="file" class="form-control" name="image">
        </div>

        <button type="submit" class="btn btn-primary" name="valider">Modifier</button>

    </form>
</div>

</body>
</html>
</html>