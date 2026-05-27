<?php

session_start();

if(!isset($_SESSION["id"])){

header("Location: autentificare.php");
exit();

}

?>

<html>

<head>
<title>CineWise</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">
<div class="container">

<h1>CineWise</h1>

<h2>Bine ai venit, <?php echo $_SESSION["nume"]; ?></h2>

<?php include "meniu.php"; ?>

</div>
</div>

</body>
</html>