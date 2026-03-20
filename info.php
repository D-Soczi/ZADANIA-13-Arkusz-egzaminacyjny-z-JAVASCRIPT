<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Informacje o nas</title>
<link rel="stylesheet" href="main.css">
</head>

<body>

<div class="topbar">
<h2>Biblioteka</h2>
<div class="nav">
<a href="index.php">Strona główna</a>
<a href="info.php">Informacje o nas</a>

<?php
if(isset($_SESSION['admin']))
{
    echo '<a href="panel.php">Panel</a>';
    echo '<a href="panel.php?logout=1">Wyloguj</a>';
}
else
{
    echo '<a href="login.php">Logowanie</a>';
}
?>
</div>
</div>

<div class="wrapper">

<div class="hero">
<h1>O naszej bibliotece</h1>
<img src="images/logo.png">
</div>

<div class="card">
<p>Biblioteka działa od 2014 roku.</p>
<p>Adres: ul. Cisowa 6, Radom</p>
<p>Telefon: 111 222 067</p>
<img src="images/biblioteka.png" style="width:300px;">
</div>

</div>

</body>
</html>