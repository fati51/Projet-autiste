<?php
session_start();

try {
    $bdd = new PDO('mysql:host=localhost;dbname=autiste', 'root', '');
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

// Vérifier si ID existe
if (isset($_GET['id']) && !empty($_GET['id'])) {

    $id = $_GET['id'];

    // Vérifier activité
    $sql = $bdd->prepare('SELECT * FROM activites WHERE id = ?');
    $sql->execute([$id]);

    if ($sql->rowCount() > 0) {

        $activite = $sql->fetch();

        // Vérifier si c'est le bon utilisateur
        if ($activite['user_id'] == $_SESSION['id']) {

            // Suppression
            $delete = $bdd->prepare('DELETE FROM activites WHERE id = ?');
            $delete->execute([$id]);

            header('Location: myActivites.php');
            exit();

        } else {
            echo "Vous n'êtes pas autorisé à supprimer cette activité";
        }

    } else {
        echo "Activité introuvable";
    }

} else {
    echo "Aucun ID reçu";
}
?>