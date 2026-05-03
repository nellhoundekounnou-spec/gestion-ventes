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

$conn->query("INSERT INTO user(nom,prenom,contact,login,password)
VALUES(
'".$_POST['nom']."',
'".$_POST['prenom']."',
'".$_POST['contact']."',
'".$_POST['login']."',
'".$_POST['password']."'
)");

header("Location: login.php");
    ?>
</body>
</html>