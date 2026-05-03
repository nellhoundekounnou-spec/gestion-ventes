<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php include("connexion.php"); ?>
<link rel="stylesheet" href="css/style.css">

<h1>Liste des clients</h1>

<table>
<tr>
<th>ID</th>
<th>Nom</th>
<th>Prénom</th>
<th>Contact</th>
</tr>

<?php
$res = $conn->query("SELECT * FROM client");

while($row = $res->fetch_assoc()){
echo "<tr>
<td>".$row['idclient']."</td>
<td>".$row['nom']."</td>
<td>".$row['prenom']."</td>
<td>".$row['contact']."</td>
</tr>";
}
?>

</table>

<br>
<center><a href="index.php"><button>Retour</button></a></center>
</body>
</html>