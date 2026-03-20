<?php
session_start();
require_once "dbconnect.php";

if(!isset($_SESSION['admin']))
{
    header("Location: login.php");
}

$conn = mysqli_connect($host, $user, $pass, $db);
$komunikat = "";

if(isset($_GET['logout']))
{
    session_destroy();
    header("Location: login.php");
}

if(isset($_POST['dodaj']))
{
    mysqli_query($conn, "INSERT INTO ksiazka VALUES(NULL,'".$_POST['t']."','".$_POST['a']."','".$_POST['r']."',1)");
}

if(isset($_POST['usun']))
{
    mysqli_query($conn, "DELETE FROM ksiazka WHERE id=".$_POST['id']);
}

if(isset($_POST['edytuj']))
{
    mysqli_query($conn, "UPDATE ksiazka SET 
    tytul='".$_POST['t']."',
    autor='".$_POST['a']."',
    rok='".$_POST['r']."'
    WHERE id=".$_POST['id']);
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Panel</title>
<link rel="stylesheet" href="main.css">
<script src="script.js"></script>
</head>

<body>

<div class="topbar">
<h2>Panel admina</h2>
<div class="nav">
<a href="index.php">Strona główna</a>
<a href="panel.php?logout=1">Wyloguj</a>
</div>
</div>

<div class="wrapper">

<div class="card">
<h2>Zarządzanie książkami</h2>

<table>
<tr><th>Tytuł</th><th>Autor</th><th>Rok</th><th>Akcje</th></tr>

<?php
$result = mysqli_query($conn, "SELECT * FROM ksiazka");

while($row = mysqli_fetch_assoc($result))
{
    echo "<tr>";
    echo "<form method='POST'>";
    echo "<td><input type='text' name='t' value='".$row['tytul']."'></td>";
    echo "<td><input type='text' name='a' value='".$row['autor']."'></td>";
    echo "<td><input type='number' name='r' value='".$row['rok']."'></td>";
    echo "<td>
    <input type='hidden' name='id' value='".$row['id']."'>
    <input type='submit' name='edytuj' value='Zapisz'>
    <input type='submit' name='usun' value='Usuń'>
    </td>";
    echo "</form>";
    echo "</tr>";
}
?>
</table>

</div>

<div class="card">
<h3>Dodaj książkę</h3>
<form method="POST">
<input type="text" name="t" placeholder="Tytuł"><br>
<input type="text" name="a" placeholder="Autor"><br>
<input type="number" name="r" placeholder="Rok"><br>
<input type="submit" name="dodaj" value="Dodaj">
</form>
</div>

</div>

<script>
<?php if($komunikat!="") echo "komunikat('$komunikat');"; ?>
</script>

</body>
</html>