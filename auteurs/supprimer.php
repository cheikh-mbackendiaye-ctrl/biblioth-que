<?php

require_once "../config/Database.php";
require_once "../classes/Auteur.php";

$db = (new Database())->connect();

$auteur = new Auteur($db);

$auteur->supprimer($_GET['id']);

header("Location:index.php");

?>