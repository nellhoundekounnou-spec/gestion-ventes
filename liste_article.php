<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php
include("connexion.php");

$sql = "SELECT * FROM article";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des articles</title>
</head>
<body>

<h2>Liste des articles</h2>

<table class="table-pro">
<tr>
    <th>ID</th>
    <th>Désignation</th>
    <th>Prix</th>
    <th>Catégorie</th>
</tr>

<?php
while($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td>".$row['idarticle']."</td>";
    echo "<td>".$row['designation']."</td>";
    echo "<td>".$row['prix']."</td>";
    echo "<td>".$row['categorie']."</td>";
    echo "</tr>";
}
?>
</table>
</body>
<div style="text-align:left; padding:10px;">
    <a href="index.php">
        <button style="background-color:#007bff; color:white; padding:10px 20px; border:none; border-radius:6px; cursor:pointer;">
            ⬅ Retour
        </button>
    </a>
</div>
</html>