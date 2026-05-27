<?php

session_start();

include "config/conectare.php";

if(!isset($_SESSION["admin"])){

header("Location: admin_autentificare.php");
exit();

}

$mesaj = "";

if(isset($_POST["sterge"])){

$id = $conectare->real_escape_string($_POST["id"]);

$sql_liste = "DELETE FROM liste_filme WHERE id_film='$id'";
$conectare->query($sql_liste);

$sql = "DELETE FROM filme WHERE id='$id'";

if($conectare->query($sql)){

$mesaj = "Film sters.";

}
else{

$mesaj = "Eroare la stergere.";

}

}

if(isset($_POST["modifica"])){

$id = $conectare->real_escape_string($_POST["id"]);

$titlu = $conectare->real_escape_string($_POST["titlu"]);
$gen = $conectare->real_escape_string($_POST["gen"]);
$an = $conectare->real_escape_string($_POST["an"]);
$rating = $conectare->real_escape_string($_POST["rating"]);
$descriere = $conectare->real_escape_string($_POST["descriere"]);
$poster = $conectare->real_escape_string($_POST["poster"]);

if($titlu == "" || $gen == "" || $an == "" || $rating == "" || $descriere == ""){

$mesaj = "Completeaza toate campurile.";

}
else if(!is_numeric($an)){

$mesaj = "Anul trebuie sa fie numar.";

}
else if(!is_numeric($rating) || $rating < 0 || $rating > 10){

$mesaj = "Ratingul trebuie sa fie intre 0 si 10.";

}
else{

$sql = "UPDATE filme SET
titlu='$titlu',
gen='$gen',
an_aparitie='$an',
rating='$rating',
descriere='$descriere',
poster='$poster'
WHERE id='$id'";

if($conectare->query($sql)){

$mesaj = "Film modificat.";

}
else{

$mesaj = "Eroare la modificare.";

}

}

}

$sql = "SELECT * FROM filme";
$rezultat = $conectare->query($sql);

?>

<html>

<head>
<title>Administrare filme</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">
<div class="container">

<h1>Administrare filme</h1>

<a href="admin.php"><button>Panou admin</button></a>

<?php

if($mesaj != ""){
echo "<p class='mesaj'>$mesaj</p>";
}

while($film = $rezultat->fetch_assoc()){

echo "<div class='card-film'>";

echo "<form method='POST'>";

echo "<input type='hidden' name='id' value='" . $film["id"] . "'>";

echo "<input type='text' name='titlu' value='" . htmlspecialchars($film["titlu"], ENT_QUOTES) . "'>";

echo "<br><br>";

echo "<input type='text' name='gen' value='" . htmlspecialchars($film["gen"], ENT_QUOTES) . "'>";

echo "<br><br>";

echo "<input type='text' name='an' value='" . htmlspecialchars($film["an_aparitie"], ENT_QUOTES) . "'>";

echo "<br><br>";

echo "<input type='text' name='rating' value='" . htmlspecialchars($film["rating"], ENT_QUOTES) . "'>";

echo "<br><br>";

echo "<input type='text' name='poster' value='" . htmlspecialchars($film["poster"], ENT_QUOTES) . "'>";

echo "<br><br>";

echo "<textarea name='descriere'>" . htmlspecialchars($film["descriere"]) . "</textarea>";

echo "<br><br>";

echo "<button type='submit' name='modifica'>Modifica</button>";
echo "<button type='submit' name='sterge'>Sterge</button>";

echo "</form>";

echo "</div>";

}

?>

</div>
</div>

</body>
</html>