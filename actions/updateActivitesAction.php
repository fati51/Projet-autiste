<?php
session_start();

try {
    $bdd = new PDO('mysql:host=localhost;dbname=autiste', 'root', '');
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

// Initialisation des variables
$title = "";
$description = "";
$age_min = "";
$age_max = "";
$categorie = "";
$image = "";

// Vérifier si l'ID est passé en GET
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = $_GET['id'];

    // Récupérer l'activité
    $sql = $bdd->prepare('SELECT * FROM activites WHERE id = ?');
    $sql->execute([$id]);

    if ($sql->rowCount() > 0) {
        $activite = $sql->fetch();

        $title = $activite['title'];
        $description = $activite['description'];
        $age_min = $activite['age_min'];
        $age_max = $activite['age_max'];
        $categorie = $activite['categorie'];
        $image = $activite['image'];
    } else {
        echo "Aucune activité trouvée";
        exit();
    }
}

// Si le formulaire est soumis
if (isset($_POST['valider'])) {
    if (!empty($_POST['title']) && !empty($_POST['description'])) {

        $title = htmlspecialchars($_POST['title']);
        $description = htmlspecialchars($_POST['description']);
        $age_min = htmlspecialchars($_POST['age_min']);
        $age_max = htmlspecialchars($_POST['age_max']);
        $categorie = htmlspecialchars($_POST['categorie']);

        // Gestion image
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $img_name = $_FILES['image']['name'];
            $img_tmp = $_FILES['image']['tmp_name'];
            $img_dest = 'uploads/' . $img_name;

            move_uploaded_file($img_tmp, $img_dest);
            $image = $img_name;
        }

        $update = $bdd->prepare('UPDATE activites 
            SET title = ?, description = ?, age_min = ?, age_max = ?, categorie = ?, image = ?
            WHERE id = ?');

        $update->execute([$title, $description, $age_min, $age_max, $categorie, $image, $id]);

        header("Location: myActivites.php");
        exit();
    } else {
        echo "<div class='alert alert-danger'>Veuillez remplir les champs obligatoires !</div>";
    }
}
?>