<?php

session_start();

include "config/conectare.php";

if(!isset($_SESSION["id"])){

header("Location: autentificare.php");
exit();

}

$id_utilizator = $_SESSION["id"];

$sql = "SELECT filme.*
FROM filme, liste_filme
WHERE filme.id = liste_filme.id_film
AND liste_filme.id_utilizator = '$id_utilizator'
AND liste_filme.tip_lista = 'VREAU_SA_VIZIONEZ'";

$rezultat = $conectare->query($sql);

?>

<html>

<head>
<title>Vreau sa vizionez</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">
<div class="container">

<h1>Vreau sa vizionez</h1>

<?php include "meniu.php"; ?>

<?php

if($rezultat->num_rows == 0){

echo "<p>Nu ai filme salvate.</p>";

}

while($film = $rezultat->fetch_assoc()){

echo "<div class='card-film'>";

echo "<h2>" . $film["titlu"] . "</h2>";

if($film["poster"] != "N/A" && $film["poster"] != ""){
echo "<img src='" . $film["poster"] . "'>";
}

echo "<div class='detalii-film'>";

echo "<p><b>Gen:</b> " . $film["gen"] . "</p>";
echo "<p><b>An:</b> " . $film["an_aparitie"] . "</p>";
echo "<p><b>Rating:</b> " . $film["rating"] . "</p>";
echo "<p><b>Descriere:</b> " . $film["descriere"] . "</p>";

echo "</div>";

echo "<form method='POST' action='stergere_film.php'>";
echo "<input type='hidden' name='id_film' value='" . $film["id"] . "'>";
echo "<input type='hidden' name='lista' value='VREAU_SA_VIZIONEZ'>";
echo "<button type='submit'>Sterge</button>";
echo "</form>";

echo "</div>";

}

?>

</div>
</div>

</body>
</html>