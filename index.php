<?php
session_start();
require_once "dbconnect.php";

$conn = mysqli_connect($host, $user, $pass, $db);
$komunikat = "";

if(isset($_POST['wypozycz']))
{
    mysqli_query($conn, "UPDATE ksiazka SET dostepnosc=0 WHERE id=".$_POST['id']);
    $komunikat = "Wypożyczono książkę!";
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Biblioteka</title>
<link rel="stylesheet" href="main.css">
<script src="script.js"></script>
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
<h1>Wypożyczalnia książek</h1>
<p>Przeglądaj i wypożyczaj książki</p>
<img src="images/logo.png" alt="Logo 1" class="logo">
<img src="images/logo2.png" alt="Logo 2" class="logo">
</div>

<div class="grid">
<div class="card">

<h2>Lista książek</h2>

<table>
<tr><th>Tytuł</th><th>Autor</th><th>Rok</th><th>Status</th><th></th></tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM ksiazka");

while($row = mysqli_fetch_assoc($result))
{
    echo "<tr>";
    echo "<td>".$row['tytul']."</td>";
    echo "<td>".$row['autor']."</td>";
    echo "<td>".$row['rok']."</td>";

    if($row['dostepnosc']==1)
    {
        echo "<td>Dostępna</td>";
        echo "<td>
        <form method='POST'>
        <input type='hidden' name='id' value='".$row['id']."'>
        <input type='submit' name='wypozycz' value='Wypożycz'>
        </form></td>";
    }
    else
    {
        echo "<td style='color:red;'>Wypożyczona</td><td>-</td>";
    }

    echo "</tr>";
}
?>

</table>

</div>
</div>
</div>

<script>
<?php if($komunikat!="") echo "komunikat('$komunikat');"; ?>
</script>

</body>
</html>