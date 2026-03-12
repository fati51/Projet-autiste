<?php
session_start();

require('databaseAction.php');

if (!isset($_SESSION['auth'])) {
    header('Location: login.php');
    exit;
}

if (isset($_POST['validate'])) {

    if (
        !empty($_POST['title']) &&
        !empty($_POST['description']) &&
        !empty($_POST['categorie']) &&
        !empty($_POST['age_min']) &&
        !empty($_POST['age_max'])
    ) {

        $title = htmlspecialchars($_POST['title']);
        $description = htmlspecialchars($_POST['description']);
        $categorie = htmlspecialchars($_POST['categorie']);
        $age_min = (int) $_POST['age_min'];
        $age_max = (int) $_POST['age_max'];

        $status = ($_SESSION['role'] === 'admin') ? 'approved' : 'pending';

        /* ---------- GESTION IMAGE ---------- */

        $imageName = null;

        if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){

            $allowedTypes = ['image/jpeg','image/png','image/jpg'];

            if(in_array($_FILES['image']['type'], $allowedTypes)){

                $imageName = time() . "_" . basename($_FILES['image']['name']);

                move_uploaded_file(
                    $_FILES['image']['tmp_name'],
                    "uploads/" . $imageName
                );
            }
        }

        /* ---------- INSERTION ---------- */

        $insert = $bdd->prepare(
            "INSERT INTO activites
            (title, description, categorie, age_min, age_max, status, user_id, image)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $insert->execute([
            $title,
            $description,
            $categorie,
            $age_min,
            $age_max,
            $status,
            $_SESSION['id'],
            $imageName
        ]);

        echo "ACTIVITÉ AJOUTÉE";
        exit;

    } else {
        echo "CHAMPS MANQUANTS";
        exit;
    }
}

 