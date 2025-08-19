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
    <title>Accueil</title>
    <link rel="stylesheet" href="<?php echo $_SESSION['marche_noir'] ? 'style_profil_marche_noir.css'  : 'style_profil.css'; ?>">

    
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
            echo '<h2 style="color: ' . ($_SESSION['marche_noir'] ? 'rgb(218, 65, 54);' : '') . '">' . $_SESSION['nom'] . '</h2>';
        }
        ?>


        <!-- Panier -->
        
        <a href="panier.php">
            <img src="image/menu/panier.png" alt="panier" width="80" height="80">
        </a>
    </header>

    <!-- Reste du contenu de la page -->

    <?php
    if(isset($_POST['signalement_id'])) {
        $signalement_id = $_POST['signalement_id'];

        // Connexion à la base de données
        $base = new PDO("mysql:host=localhost;dbname=Poketrafic", 'root', '');

        //Requête pour supprimer le signalement de la table signalement
        $requete_suppression = $base->prepare("DELETE FROM signalement WHERE id = :id");
        $requete_suppression->bindParam(':id', $signalement_id);
        $requete_suppression->execute();

        // Rediriger vers la page précédente après la suppression
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    }
   
    ?>
