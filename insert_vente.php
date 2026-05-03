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

$idclient = $_POST['idclient'];
$idarticle = $_POST['idarticle'];
$qte = $_POST['qtecom'];

// récupérer prix
$res = $conn->query("SELECT prix FROM article WHERE idarticle='$idarticle'");
$row = $res->fetch_assoc();
$prix = $row['prix'];

$montant = $prix * $qte;

// insertion commande
$conn->query("INSERT INTO commande(date, idclient, montant)
VALUES(NOW(), '$idclient', '$montant')");

// récupérer id commande
$idcom = $conn->insert_id;

// insertion contenir (TRÈS IMPORTANT)
$conn->query("INSERT INTO contenir(idcom, idarticle, qtecom)
VALUES('$idcom', '$idarticle', '$qte')");

header("Location: liste_ventes.php");
exit();
?>
</body>
</html>