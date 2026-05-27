<?php

session_start();

include "config/conectare.php";

if(!isset($_SESSION["id"])){

header("Location: autentificare.php");
exit();

}

$titlu = $conectare->real_escape_string($_POST["titlu"]);
$gen = $conectare->real_escape_string($_POST["gen"]);
$an = $conectare->real_escape_string($_POST["an"]);
$descriere = $conectare->real_escape_string($_POST["descriere"]);
$rating = $conectare->real_escape_string($_POST["rating"]);
$poster = $conectare->real_escape_string($_POST["poster"]);
$lista = $conectare->real_escape_string($_POST["lista"]);

$id_utilizator = $_SESSION["id"];

$sql_verificare = "SELECT * FROM filme WHERE titlu='$titlu'";
$rezultat = $conectare->query($sql_verificare);

if($rezultat->num_rows > 0){

$film = $rezultat->fetch_assoc();
$id_film = $film["id"];

}
else{

$sql_film = "INSERT INTO filme
(titlu, gen, an_aparitie, descriere, rating, poster)
VALUES
('$titlu', '$gen', '$an', '$descriere', '$rating', '$poster')";

$conectare->query($sql_film);

$id_film = $conectare->insert_id;

}

$sql_lista_verificare = "SELECT * FROM liste_filme
WHERE id_utilizator='$id_utilizator'
AND id_film='$id_film'
AND tip_lista='$lista'";

$rezultat_lista = $conectare->query($sql_lista_verificare);

if($rezultat_lista->num_rows == 0){

$sql_lista = "INSERT INTO liste_filme
(id_utilizator, id_film, tip_lista)
VALUES
('$id_utilizator', '$id_film', '$lista')";

$conectare->query($sql_lista);

$mesaj = "Film salvat!";

}
else{

$mesaj = "Filmul exista deja in lista!";

}

?>

<html>

<head>
<title>Salvare film</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">
<div class="container">

<h1><?php echo $mesaj; ?></h1>

<a href="cautare_filme.php"><button>Inapoi la cautare</button></a>

</div>
</div>

</body>
</html>