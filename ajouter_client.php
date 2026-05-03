<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <h1>Ajouter Client</h1>

<form action="insert_client.php" method="POST">
<input name="nom" placeholder="Nom" required>
<input name="prenom" placeholder="Prénom" required>
<input name="contact" placeholder="Contact" required>

<button>Ajouter</button>
</form>

<br>
<center><a href="accueil.php"><button>Retour</button></a></center>
</body>
</html>