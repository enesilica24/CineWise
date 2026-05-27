<?php

include "config/conectare.php";

$mesaj = "";

if(isset($_POST["buton"])){

$nume = $_POST["nume"];
$email = $_POST["email"];
$parola = $_POST["parola"];

$nume = $conectare->real_escape_string($nume);
$email = $conectare->real_escape_string($email);

$sql_verificare = "SELECT * FROM utilizatori WHERE email='$email'";
$rezultat = $conectare->query($sql_verificare);

if($rezultat->num_rows > 0){

$mesaj = "Email deja existent!";

}
else{

$parola = password_hash($parola, PASSWORD_DEFAULT);

$sql = "INSERT INTO utilizatori
(nume_utilizator, email, parola)
VALUES
('$nume', '$email', '$parola')";

if($conectare->query($sql)){

header("Location: autentificare.php");
exit();

}
else{

$mesaj = "Eroare la inregistrare.";

}

}

}

?>

<html>

<head>
<title>Inregistrare</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">
<div class="container">

<h1>Inregistrare</h1>

<?php

if($mesaj != ""){
echo "<p class='mesaj'>$mesaj</p>";
}

?>

<form method="POST">

<input type="text" name="nume" placeholder="Nume utilizator" required>

<br><br>

<input type="email" name="email" placeholder="Email" required>

<br><br>

<input type="password" name="parola" placeholder="Parola" required>

<br><br>

<button type="submit" name="buton">Inregistrare</button>

</form>

<p>Ai deja cont?</p>

<a href="autentificare.php"><button>Autentificare</button></a>

</div>
</div>

</body>
</html>