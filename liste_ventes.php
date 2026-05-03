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

$sql = "SELECT 
c.idcom,
c.date,
cl.nom,
cl.prenom,
a.designation,
ct.qtecom,
c.montant
FROM commande c
LEFT JOIN client cl ON c.idclient = cl.idclient
LEFT JOIN contenir ct ON c.idcom = ct.idcom
LEFT JOIN article a ON ct.idarticle = a.idarticle";

$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>Liste des ventes</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    text-align: center;
}

h2 {
    color: #333;
}

table {
    margin: auto;
    border-collapse: collapse;
    width: 85%;
    background: white;
}

th {
    background: #007bff;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background: #f1f1f1;
}
</style>
</head>

<body>

<h2>Liste des ventes</h2>

<table>
<tr>
    <th>ID</th>
    <th>Date</th>
    <th>Client</th>
    <th>Article</th>
    <th>Quantité</th>
    <th>Montant</th>
</tr>

<?php
if($res->num_rows > 0){
    while($row = $res->fetch_assoc()){
        echo "<tr>";
        echo "<td>".$row['idcom']."</td>";
        echo "<td>".$row['date']."</td>";
        echo "<td>".$row['nom']." ".$row['prenom']."</td>";
        echo "<td>".($row['designation'] ?? '---')."</td>";
        echo "<td>".($row['qtecom'] ?? '---')."</td>";
        echo "<td>".$row['montant']."</td>";
        echo "</tr>";
    }
}else{
    echo "<tr><td colspan='6'>Aucune donnée</td></tr>";
}
?>

</table>
<br><br>
<a href="index.php" class="btn-retour">Retour</a>
</body>
</html>