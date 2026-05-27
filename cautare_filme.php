<?php

session_start();

if(!isset($_SESSION["id"])){
    header("Location: autentificare.php");
    exit();
}

$film = "";
$mesaj = "";

if(isset($_POST["buton"])){

    $titlu = $_POST["titlu"];
    $cheie = "a2f253d9";

    $link = "https://www.omdbapi.com/?t=" . urlencode($titlu) . "&apikey=" . $cheie;

    $raspuns = @file_get_contents($link);

    if($raspuns == false){
        $mesaj = "API-ul nu raspunde momentan.";
    }
    else{
        $date = json_decode($raspuns, true);

        if(isset($date["Response"]) && $date["Response"] == "True"){
            $film = $date;
        }
        else{
            $mesaj = "Filmul nu a fost gasit.";
        }
    }
}

?>

<html>

<head>
<title>Cautare filme</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">
<div class="container">

<?php include "meniu.php"; ?>

<div class="zona-titlu">
    <h1>Cautare filme</h1>
    <p>Cauta rapid un film dupa titlu folosind OMDb.</p>
</div>

<?php

if($film == ""){

?>

<form method="POST" class="formular-cautare">

    <input type="text" name="titlu" placeholder="Ex: Inception, Titanic, Avatar" required>

    <br><br>

    <button type="submit" name="buton">Cauta film</button>

</form>

<?php

}

if($mesaj != ""){
    echo "<p class='mesaj'>$mesaj</p>";
}

if($film != ""){

    echo "<div class='card-film'>";

    echo "<h2>" . htmlspecialchars($film["Title"]) . "</h2>";

    if($film["Poster"] != "N/A"){
        echo "<img src='" . htmlspecialchars($film["Poster"]) . "'>";
    }

    echo "<div class='detalii-film'>";

    if($film["Year"] != "N/A"){
        echo "<p><b>An:</b> " . htmlspecialchars($film["Year"]) . "</p>";
    }

    if($film["Genre"] != "N/A"){
        echo "<p><b>Gen:</b> " . htmlspecialchars($film["Genre"]) . "</p>";
    }

    if($film["imdbRating"] != "N/A"){
        echo "<p><b>Rating:</b> " . htmlspecialchars($film["imdbRating"]) . "</p>";
    }

    if($film["Plot"] != "N/A"){
        echo "<p><b>Descriere:</b> " . htmlspecialchars($film["Plot"]) . "</p>";
    }

    echo "</div>";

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

    echo "<a href='cautare_filme.php'><button>Cauta alt film</button></a>";

    echo "</div>";
}

?>

</div>
</div>

</body>
</html>