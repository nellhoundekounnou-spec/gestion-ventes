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

$conn->query("INSERT INTO client(nom, prenom, contact) VALUES(
    '".$_POST['nom']."',
    '".$_POST['prenom']."',
    '".$_POST['contact']."'
)");

header("Location: liste_clients.php");
exit();
?>
</body>
</html>