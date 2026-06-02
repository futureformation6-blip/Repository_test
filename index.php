<?php
$n = $_POST['nom'];
$p = $_POST['prix'];
$q = $_POST['quantité'];

    if (isset($n) && isset($p) && isset($q)) {
        echo "<p>Nom du produit:".$n."</p><br>";
        echo "<p>Prix unitaire:".$p."<p><br>";
        echo "<p>Quantité:".$q."</p><br>";
    }else {
    }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <!-- Background Elements pour mettre en valeur le Glassmorphism -->
    <div class="background-shapes">
        <div class="shape shape1"></div>
        <div class="shape shape2"></div>
        <div class="shape shape3"></div>
    </div>

    <div class="login-container">
        <h2>Bienvenue 👋</h2>
        <p class="subtitle">Veuillez entrer les informations du produit</p>
        
        <form action="index.php" method="POST">
            <div class="input-group">
                <input type="text" name="nom" id="id" placeholder="nom" required>
            </div>
            
            <div class="input-group">
                <input type="text" name="prix" id="email" placeholder="Prix unitaire" required>
            </div>
            
            <div class="input-group">
                <input type="number" name="quantité" id="password" placeholder="Quantité" required>
            </div>

            <button type="submit" class="login-btn" name="submit">Soumettre</button>
        </form>
    </div>
</body>
</html>