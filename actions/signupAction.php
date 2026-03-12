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
    die("Erreur BDD : " . $e->getMessage());
}

if (isset($_POST['valider'])) {

    if (
        !empty($_POST['name']) &&
        !empty($_POST['email']) &&
        !empty($_POST['password'])
        
    ) {

        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = "user"; // 👈 rôle par défaut

        // Vérifier si email existe
        $check = $bdd->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() === 0) {

            // Inscription
            $insert = $bdd->prepare(
                "INSERT INTO users (name, email, password, role)
                 VALUES (?, ?, ?, ?)"
            );
            $insert->execute([$name, $email, $password, $role]);

            // Connexion auto
            $user = $bdd->prepare("SELECT * FROM users WHERE email = ?");
            $user->execute([$email]);
            $userInfo = $user->fetch();

            $_SESSION['auth'] = true;
            $_SESSION['id'] = $userInfo['id'];
            $_SESSION['role'] = $userInfo['role'];

            header("Location: login.php");
            exit;

        } else {
            $errorMsg = "Email déjà utilisé";
        }

    } else {
        $errorMsg = "Veuillez remplir tous les champs";
    }
}
?>


