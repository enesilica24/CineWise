<?php

session_start();

if(!isset($_SESSION["id"])){
    header("Location: autentificare.php");
    exit();
}

$filme = [];
$mesaj = "";

if(isset($_POST["buton"])){

    $an     = $_POST["an"];
    $rating = $_POST["rating"];
    $gen    = $_POST["gen"];
    $cheie  = "a2f253d9";

    $link = "https://www.omdbapi.com/?s=" . urlencode($gen) . "&y=$an&type=movie&apikey=$cheie";

    $raspuns = @file_get_contents($link);

    if($raspuns == false){
        $mesaj = "API-ul nu raspunde momentan.";
    }
    else{
        $date = json_decode($raspuns, true);

        if(isset($date["Response"]) && $date["Response"] == "True"){

            foreach($date["Search"] as $film){

                $id = $film["imdbID"];
                $link2 = "https://www.omdbapi.com/?i=$id&apikey=$cheie";
                $raspuns2 = @file_get_contents($link2);
                $detalii = json_decode($raspuns2, true);

                if(isset($detalii["imdbRating"]) && $detalii["imdbRating"] != "N/A" && $detalii["imdbRating"] >= $rating){
                    $filme[] = $detalii;
                }
            }

            if(count($filme) == 0){
                $mesaj = "Nu exista filme care sa corespunda filtrelor.";
            }

        }
        else{
            $mesaj = "Nu exista filme pentru criteriile selectate.";
        }
    }
}

?>

<html>

<head>
<title>Filtrare filme</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">
<div class="container">

<?php include "meniu.php"; ?>

<h1>Filtrare filme</h1>

<form method="POST">

<input type="text" name="gen" placeholder="Gen (ex: Action, Drama)" required>

<br><br>

<input type="text" name="an" placeholder="An (ex: 2020)" required>

<br><br>

<input type="text" name="rating" placeholder="Rating minim (ex: 7)" required>

<br><br>

<button type="submit" name="buton">Filtreaza</button>

</form>

<?php

if($mesaj != ""){
    echo "<p class='mesaj'>$mesaj</p>";
}

foreach($filme as $film){

    echo "<div class='card-film'>";

    echo "<h2>" . htmlspecialchars($film["Title"]) . "</h2>";

    if($film["Poster"] != "N/A"){
        echo "<img src='" . htmlspecialchars($film["Poster"]) . "'>";
    }

    echo "<p><b>An:</b> " . htmlspecialchars($film["Year"]) . "</p>";
    echo "<p><b>Gen:</b> " . htmlspecialchars($film["Genre"]) . "</p>";
    echo "<p><b>Rating:</b> " . htmlspecialchars($film["imdbRating"]) . "</p>";
    echo "<p>" . htmlspecialchars($film["Plot"]) . "</p>";

    echo "<form method='POST' action='salvare_film.php'>";

    echo "<input type='hidden' name='titlu' value='" . htmlspecialchars($film["Title"], ENT_QUOTES) . "'>";
    echo "<input type='hidden' name='gen' value='" . htmlspecialchars($film["Genre"], ENT_QUOTES) . "'>";
    echo "<input type='hidden' name='an' value='" . htmlspecialchars($film["Year"], ENT_QUOTES) . "'>";
    echo "<input type='hidden' name='descriere' value='" . htmlspecialchars($film["Plot"], ENT_QUOTES) . "'>";
    echo "<input type='hidden' name='rating' value='" . htmlspecialchars($film["imdbRating"], ENT_QUOTES) . "'>";
    echo "<input type='hidden' name='poster' value='" . htmlspecialchars($film["Poster"], ENT_QUOTES) . "'>";

    echo "<select name='lista'>";
    echo "<option value='FAVORITE'>Favorite</option>";
    echo "<option value='VREAU_SA_VIZIONEZ'>Vreau sa vizionez</option>";
    echo "</select>";
    echo "<br><br>";
    echo "<button type='submit'>Adauga in lista</button>";

    echo "</form>";

    echo "</div>";
}

?>

</div>
</div>

</body>
</html>