<?php
require('actions/security_admin.php');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration</title>
</head>
<body>

<h1>Espace Administrateur</h1>
<p>Bienvenue admin 👑</p>




<ul>
    <li><a href="addActivites.php">➕ Proposer une activité</a></li>
    <li><a href="myActivites.php">📋 Mes activités</a></li>
      <li><a href="validerActivite.php">🚪 Activites des parents</a></li>
      <li><a href="update.php">📋 modifee une activités</a></li>
      <a href="supprimer_activite.php?id=<?php echo $activite['id']; ?>" 
   class="btn btn-danger"
   onclick="return confirm('Voulez-vous supprimer cette activité ?')">
   Supprimer
</a>
    <li><a href="../logout.php">🚪 Déconnexion</a></li>
  
</ul>

</body>
</html>
