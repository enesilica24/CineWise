<?php

session_start();

include "config/conectare.php";

if(!isset($_SESSION["admin"])){

header("Location: admin_autentificare.php");
exit();

}

$mesaj = "";

if(isset($_POST["buton"])){

$titlu = $conectare->real_escape_string($_POST["titlu"]);
$gen = $conectare->real_escape_string($_POST["gen"]);
$an = $conectare->real_escape_string($_POST["an"]);
$descriere = $conectare->real_escape_string($_POST["descriere"]);
$rating = $conectare->real_escape_string($_POST["rating"]);
$poster = $conectare->real_escape_string($_POST["poster"]);

if($titlu == "" || $gen == "" || $an == "" || $descriere == "" || $rating == ""){

$mesaj = "Completeaza toate campurile obligatorii.";

}
else if(!is_numeric($an)){

$mesaj = "Anul trebuie sa fie numar.";

}
else if(!is_numeric($rating) || $rating < 0 || $rating > 10){

$mesaj = "Ratingul trebuie sa fie intre 0 si 10.";

}
else{

$sql = "INSERT INTO filme
(titlu, gen, an_aparitie, descriere, rating, poster)
VALUES
('$titlu', '$gen', '$an', '$descriere', '$rating', '$poster')";

if($conectare->query($sql)){

$mesaj = "Film adaugat cu succes.";

}
else{

$mesaj = "Eroare la adaugare.";

}

}

}

?>

<html>

<head>
<title>Adauga film</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">
<div class="container">

<h1>Adauga film</h1>

<?php

if($mesaj != ""){
echo "<p class='mesaj'>$mesaj</p>";
}

?>

<form method="POST">

<input type="text" name="titlu" placeholder="Titlu" required>

<br><br>

<input type="text" name="gen" placeholder="Gen" required>

<br><br>

<input type="text" name="an" placeholder="An aparitie" required>

<br><br>

<input type="text" name="rating" placeholder="Rating" required>

<br><br>

<input type="text" name="poster" placeholder="Link poster">

<br><br>

<textarea name="descriere" placeholder="Descriere" required></textarea>

<br><br>

<button type="submit" name="buton">Adauga</button>

</form>

<a href="admin.php"><button>Panou admin</button></a>

</div>
</div>

</body>
</html>