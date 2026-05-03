<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

    include("connexion.php");

$login = $_POST['login'];
$password = $_POST['password'];

$res = $conn->query("SELECT * FROM user WHERE login='$login' AND password='$password'");

if($res->num_rows > 0){
    header("Location: accueil.php");
} else {
    header("Location: login.php?erreur=1");
}
?>
</body>
</html>