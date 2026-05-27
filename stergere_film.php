<?php

session_start();

include "config/conectare.php";

if(!isset($_SESSION["id"])){

header("Location: autentificare.php");
exit();

}

$id_utilizator = $_SESSION["id"];
$id_film = $conectare->real_escape_string($_POST["id_film"]);
$lista = $conectare->real_escape_string($_POST["lista"]);

$sql = "DELETE FROM liste_filme
WHERE id_utilizator='$id_utilizator'
AND id_film='$id_film'
AND tip_lista='$lista'";

$conectare->query($sql);

if($lista == "FAVORITE"){

header("Location: favorite.php");
exit();

}
else{

header("Location: vreau_sa_vizionez.php");
exit();

}

?>