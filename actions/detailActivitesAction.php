
<?php

if(!isset($_GET['id'])){
    header("Location: allActivites.php");
    exit;
}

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

$id = (int) $_GET['id'];

$getActivity = $bdd->prepare("SELECT * FROM activites WHERE id = ? AND status = 'approved'");
$getActivity->execute([$id]);
$activity = $getActivity->fetch();

if(!$activity){
    echo "<div class='alert alert-danger'>Activité introuvable ou non validée.</div>";
    exit;
}
?>