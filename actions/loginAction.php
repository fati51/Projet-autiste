<?php
session_start();

try {
    $bdd = new PDO(
        'mysql:host=localhost;dbname=autiste;charset=utf8',
        'root',
        '',

    );
} catch (Exception $e) {
    die('Erreur BDD : ' . $e->getMessage());
}

$errorMsg = "";

// ✅ IMPORTANT : le bouton s'appelle "valider"
if (isset($_POST['valider'])) {

    if (!empty($_POST['email']) && !empty($_POST['password'])) {

        $email = htmlspecialchars($_POST['email']);
        $password = $_POST['password'];

        // Vérifier si l'utilisateur existe
        $req = $bdd->prepare("SELECT * FROM users WHERE email = ?");
        $req->execute([$email]);

        if ($req->rowCount() === 1) {

            $user = $req->fetch(PDO::FETCH_ASSOC);

            // Vérifier le mot de passe
            if (password_verify($password, $user['password'])) {

                // Stocker les informations en session
                $_SESSION['auth'] = true;
                $_SESSION['id'] = $user['id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                // Redirection selon le rôle
                if ($user['role'] === 'admin') {
                    header('Location: admin.php');
                } else {
                    header('Location: espaceParents.php');
                }
                exit;

            } else {
                $errorMsg = "Mot de passe incorrect.";
            }

        } else {
            $errorMsg = "Email incorrect.";
        }

    } else {
        $errorMsg = "Veuillez remplir tous les champs.";
    }
}
?>
