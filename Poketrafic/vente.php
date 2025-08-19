<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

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
    <title>Vente de Produit</title>
    <link rel="stylesheet" href="style_vente.css">

    
</head>
<body>
    <header>
        <!-- Logo et barre de recherche -->
        
        <a href="accueil.php">
            <img src="<?php echo $_SESSION['marche_noir'] ? 'image/menu/ro.png' : 'image/menu/logo.png'; ?>" alt="logo du site" width="150" height="50">
        </a>
        
        <!-- Formulaire de recherche -->
        
  
        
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
            echo '<h2 style="font-family: Liberation Serif, sans-serif; color: ' . ($_SESSION['marche_noir'] ? 'rgb(218, 65, 54);' : 'black') . '">' . $_SESSION['nom'] . '</h2>';
        }
        ?>


        <!-- Panier -->
        
        <a href="panier.php">
            <img src="image/menu/panier.png" alt="panier" width="80" height="80">
        </a>
    </header>

    <!-- Reste du contenu de la page -->
    
   


    <?php
    // Connexion à la base de données
    if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
        // Connexion à la base de données
        $base = new PDO("mysql:host=localhost;dbname=Poketrafic", 'root', '');
    
        // Récupération des informations de l'utilisateur en fonction de $_SESSION['nom']
        $nom_utilisateur = $_SESSION['nom'];
        $requeteUser = $base->prepare("SELECT * FROM inscription WHERE nom = :nom");
        $requeteUser->bindParam(':nom', $nom_utilisateur);
        $requeteUser->execute();
        $utilisateur = $requeteUser->fetch(PDO::FETCH_ASSOC);
    } else {
        // Redirection vers la page de connexion si l'utilisateur n'est pas connecté
        header("Location: connexion.html");
        exit(); // Arrêter l'exécution du script après la redirection
    }
    ?>
  <form action="ajouter_produit.php" method="POST" enctype="multipart/form-data">
  <h2 style="color: rgb(202, 98, 98); font-family: 'Liberation Serif', Helvetica, sans-serif; font-weight: bold;">Vendez votre produit</h2>

    <label for="nom">Nom du produit :</label>
    <input type="text" id="nom" name="nom" required><br>

    <label for="prix">Prix :</label>
    <input type="number" id="prix" name="prix" min="0" required><br>

    <label for="stockage">Stockage :</label>
    <input type="number" id="stockage" name="stockage" min="0" required><br>

    <label for="description">Description :</label><br>
    <textarea id="description" name="description" rows="4" cols="50" required></textarea><br>

    <label for="image_principal">Image Page d'Acceuil :</label>
    <input type="file" id="image_principal" name="image_principal" accept="image/png, image/jpeg" required><br>

    <label for="image_secondaire">Image Page du Produit :</label>
    <input type="file" id="image_secondaire" name="image_secondaire" accept="image/png, image/jpeg" required><br>

    <input type="checkbox" id="regional" name="regional">
    <label for="regional">Produit régional</label><br>

    <label for="categorie">Catégorie :</label>
    <input type="text" id="categorie" name="categorie" required><br>

    <!-- La valeur de contrebande est fixée à true -->
    <input type="hidden" id="contrebande" name="contrebande" value="1">

    <input type="submit" value="Ajouter le produit">
</form>

