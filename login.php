<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Connexion</title>
</head>
<body>
    <div class="header">
    <img src="images/uac.png">
    <img src="images/eneam.png">
</div>

<h1>Connexion</h1>

<?php
if(isset($_GET['erreur'])){
    echo "<p style='color:red; text-align:center;'>Login ou mot de passe incorrect</p>";
}
?>

<form action="verif_login.php" method="POST">
    <input type="text" name="login" placeholder="Login" required>
    <input type="password" name="password" placeholder="Password" required>
    <button type="submit">Se connecter</button>
</form>

<div class="container">
    <a href="inscription.php">Créer un compte</a>
</div>


</body>
</html>