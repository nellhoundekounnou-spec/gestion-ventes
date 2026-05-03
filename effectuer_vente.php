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
?>

<h2>Faire une vente</h2>

<form action="insert_vente.php" method="POST">

<!-- CLIENT -->
<label>Client :</label>
<select name="idclient">
<?php
$res = $conn->query("SELECT * FROM client");
while($c = $res->fetch_assoc()){
    echo "<option value='".$c['idclient']."'>".$c['nom']." ".$c['prenom']."</option>";
}
?>
</select>

<br><br>

<!-- ARTICLE -->
<label>Article :</label>
<select name="idarticle">
<?php
$res2 = $conn->query("SELECT * FROM article");
while($a = $res2->fetch_assoc()){
    echo "<option value='".$a['idarticle']."'>".$a['designation']." - ".$a['prix']." FCFA</option>";
}
?>
</select>

<br><br>

<!-- QUANTITE -->
<label>Quantité :</label>
<input type="number" name="qtecom" required>

<br><br>

<button type="submit">Valider la vente</button>

</form>

<br>

<a href="index.php">⬅ Retour</a>
</body>
</html>