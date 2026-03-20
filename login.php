<?php
session_start();
require_once "dbconnect.php";

$conn = mysqli_connect($host, $user, $pass, $db);
$komunikat = "";

if(isset($_POST['login']))
{
    if($_POST['user']=="" || $_POST['pass']=="")
    {
        $komunikat = "Wpisz dane!";
    }
    else
    {
        $res = mysqli_query($conn, "SELECT * FROM admin WHERE login='".$_POST['user']."' AND haslo='".$_POST['pass']."'");

        if(mysqli_num_rows($res)>0)
        {
            $_SESSION['admin']=1;
            header("Location: panel.php");
        }
        else
        {
            $komunikat = "Błąd logowania!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Logowanie</title>
<link rel="stylesheet" href="main.css">
<script src="script.js"></script>
</head>

<body>

<div class="topbar">
<h2>Biblioteka</h2>
<div class="nav">
<a href="index.php">Strona główna</a>
<a href="info.php">Informacje o nas</a>
<a href="login.php">Logowanie</a>
</div>
</div>

<div class="wrapper">

<div class="hero">
<h1>Logowanie</h1>
<img src="images/logo.png">
</div>

<div class="card">
<form method="POST">
<input type="text" name="user" placeholder="login"><br>
<input type="password" name="pass" placeholder="hasło"><br>
<input type="submit" name="login" value="Zaloguj">
</form>
</div>

</div>

<script>
<?php if($komunikat!="") echo "komunikat('$komunikat');"; ?>
</script>

</body>
</html>