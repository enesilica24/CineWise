<?php

session_start();

include "config/conectare.php";

$mesaj = "";

if(isset($_POST["buton"])){

$email = $_POST["email"];
$parola = $_POST["parola"];

$email = $conectare->real_escape_string($email);

$sql = "SELECT * FROM utilizatori WHERE email='$email'";

$rezultat = $conectare->query($sql);

if($rezultat->num_rows > 0){

$utilizator = $rezultat->fetch_assoc();

if(password_verify($parola, $utilizator["parola"])){

$_SESSION["id"] = $utilizator["id"];
$_SESSION["nume"] = $utilizator["nume_utilizator"];

header("Location: pagina_principala.php");
exit();

}
else{

$mesaj = "Parola gresita!";

}

}
else{

$mesaj = "Email gresit!";

}

}

?>

<html>

<head>
<title>Autentificare</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">
<div class="container">

<h1>Autentificare</h1>

<?php

if($mesaj != ""){
echo "<p class='mesaj'>$mesaj</p>";
}

?>

<form method="POST">

<input type="email" name="email" placeholder="Email" required>

<br><br>

<input type="password" name="parola" placeholder="Parola" required>

<br><br>

<button type="submit" name="buton">Autentificare</button>

</form>

<p>Nu ai cont?</p>

<a href="inregistrare.php"><button>Inregistrare</button></a>

</div>
</div>

</body>
</html>