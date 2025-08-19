<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    // L'utilisateur est connecté, n'affichez pas les liens "Inscription" et "Connexion"
    $display = 'none';
} else {
    // L'utilisateur n'est pas connecté, affichez les liens "Inscription" et "Connexion"
    $display = 'block';
}

?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    <link rel="stylesheet" href="style_accueil.css">
  

</head>
<body>
    <header>
        <!-- Logo et barre de recherche -->
        
        <a href="accueil.php">
            <img src="image/menu/logo.png" alt="logo du site" width="150" height="50">
        </a>
        
        <!-- Formulaire de recherche -->
        
        
        <form action="produit.php" method="GET">
    <input type="text" name="id" placeholder="Rechercher">
    <button type="submit"><img src="image/menu/loupe.png" alt="loupe" width="20" height="20"></button>
</form>



        
        <!-- Liens "Inscription" et "Connexion" -->
        
        <a href="inscription.html" style="display: <?php echo $display; ?>">
            <img src="image/menu/red.png" alt="s'identifier" width="40" height="40">
            <p class="legende">S'inscrire</p>
        </a>
        
        <a href="connexion.html" style="position:relative; top:22px; left:-100px; display: <?php echo $display; ?>;">
    <p class="legende">/S'identifier</p>
</a>
        <?php
        if (isset($_SESSION['nom'])) {
            echo '<h2>' . $_SESSION['nom'] . '</h2>';
        }
        ?>


        <!-- Panier -->
        
        <a href="panier.php">
            <img src="image/menu/panier.png" alt="panier" width="80" height="80">
        </a>
    </header>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_signalement.css">
    <title>Signalement</title>
</head>
<body>

    <!-- Formulaire pour signaler un produit -->
    <form class="signalement" method="post" action="traitement_signalement.php">
        <input type="hidden" name="produit_id" value="<?php echo isset($_GET['id']) ? htmlspecialchars($_GET['id']) : ''; ?>">
        <input type="hidden" name="utilisateur_id" value="<?php echo isset($_SESSION['id']) ? $_SESSION['id'] : ''; ?>">
        <label for="motif">Veuillez sélectionner le motif du signalement</label>
        <select name="motif" id="motif">
            <option value="illegal">Le produit ou le contenu est illégal</option>
            <option value="prix">Il y a un problème avec le prix du produit</option>
            <option value="erronees">Les informations de la page sont erronées</option>
            <option value="inapproprie">Le contenu de la page est inapproprié</option>
            <option value="autre">Autre</option>
        </select>
        <br><br>
        <label for="description">Description du problème :</label><br>
        <textarea name="description" id="description" rows="4" cols="50"></textarea>
        <input type="hidden" id="date_signalement" name="date_signalement" value="<?php echo date('Y-m-d'); ?>"> <!-- Attribut date masqué pour l'ajouter à la table signalement -->
        <br><br>
        <input type="submit" value="Signaler">
    </form>

</body>
</html>