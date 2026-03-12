<?php require('actions/addActivitesAction.php'); ?>

<form method="POST" enctype="multipart/form-data">

<?php
if (isset($errorMsg)) {
    echo '<div class="alert alert-danger">'.$errorMsg.'</div>';
} elseif (isset($successMsg)) {
    echo '<div class="alert alert-success">'.$successMsg.'</div>';
}
?>

<div class="form-group">
    <label>Titre de l’activité</label>
    <input type="text" class="form-control" name="title" required>
</div>

<div class="form-group">
    <label>Description de l’activité</label>
    <textarea class="form-control" name="description" required></textarea>
</div>

<div class="mb-3">
    <label class="form-label">Catégorie</label>
    <select name="categorie" class="form-select" required>
        <option value="">-- Choisir --</option>
        <option value="Peinture">Peinture</option>
        <option value="Coloriage">Coloriage</option>
        <option value="Découvrir le monde">Découvrir le monde</option>
        <option value="Jardinage">Jardinage</option>
    </select>
</div>

<div class="form-group">
    <label>Âge minimum</label>
    <input type="number" class="form-control" name="age_min" required>
</div>

<div class="form-group">
    <label>Âge maximum</label>
    <input type="number" class="form-control" name="age_max" required>
</div>

<div class="form-group">
    <label>Image de l’activité</label>
    <input type="file" class="form-control" name="image">
</div>

<br>

<button type="submit" class="btn btn-primary" name="validate">
    Publier l’activité
</button>

</form>
