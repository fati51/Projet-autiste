<?php 

try{
    $bdd = new PDO('mysql:host=localhost;dbname=autiste','root','');
}catch(Exception $e){
    die ("Veuillez vérifée votre base de donnee: ".$e->getMessage());
}

?>