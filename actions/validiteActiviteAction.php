<?php
session_start();
require('databaseAction.php');

if (!isset($_SESSION['auth']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}
if (isset($_POST['approve'])) {

    $id = (int) $_POST['id'];

    $update = $bdd->prepare("UPDATE activites SET status = 'approved' WHERE id = ?");
    $update->execute([$id]);

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
$getActivities = $bdd->prepare("SELECT * FROM activites WHERE status = 'pending'");
$getActivities->execute();
$activities = $getActivities->fetchAll();
?>