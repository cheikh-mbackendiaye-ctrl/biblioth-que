<?php

require_once "../config/Database.php";
require_once "../classes/Livre.php";

$db = (new Database())->connect();

$livre = new Livre($db);

$livre->supprimer($_GET['id']);

header("Location:index.php");

?>
