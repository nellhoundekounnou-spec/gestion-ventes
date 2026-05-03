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

$designation = $_POST['designation'];
$categorie = $_POST['categorie'];
$prix = $_POST['prix'];

$sql = "INSERT INTO article(designation, categorie, prix)
VALUES('$designation', '$categorie', '$prix')";

$conn->query($sql);

header("Location: liste_article.php");
?>
</body>
</html>