<?php

session_start();

if(!isset($_SESSION["admin"])){

header("Location: admin_autentificare.php");
exit();

}

?>

<html>

<head>
<title>Admin</title>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="overlay">
<div class="container">

<h1>Panou administrator</h1>

<div class="butoane">

<a href="adauga_film.php"><button>Adauga film</button></a>
<a href="admin_filme.php"><button>Modifica sau sterge filme</button></a>
<a href="logout.php"><button>Logout</button></a>

</div>

</div>
</div>

</body>
</html>