<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Ajouter Article</h1>

<form action="insert_article.php" method="POST">
<form action="insert_article.php" method="POST">

<label>Désignation :</label>
<input type="text" name="designation" placeholder="Entrer article" required>

<br><br>

<label>Prix :</label>
<input type="number" name="prix" required>

<br><br>

<label>Catégorie :</label>
<input type="text" name="categorie" required>

<br><br>

<button type="submit">Ajouter</button>

</form>
</body>
</html>