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
            echo '<a href="profil.php">';
            echo '<img src="image/menu/red.png" width="40" height="40" alt="S\'inscrire">';
            echo '</a>';
            echo '<h2 style="font-family: Liberation Serif, sans-serif; color: ' . ($_SESSION['marche_noir'] ? 'rgb(218, 65, 54);' : 'black') . '">' . $_SESSION['nom'] . '</h2>';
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
    <title>Évaluation du Produit</title>
    <link rel="stylesheet" href="style_commentaire.css">
</head>
<body>

<h2 class="titre">Évaluation du Produit</h2>
<form method="post" action="traitement_commentaire.php" enctype="multipart/form-data" class="formulaire">
    <input type="hidden" name="produit_id" value="<?php echo htmlspecialchars($_GET['id']); ?>">
    <input type="hidden" name="utilisateur_id" value="<?php echo $_SESSION['id']; ?>">

    <?php
    // Connexion à la base de données
    $base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');
    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Vérifier si l'utilisateur a acheté le produit
    if (isset($_GET['id']) && isset($_SESSION['id'])) {
        $produit_id = $_GET['id'];
        $utilisateur_id = $_SESSION['id'];

        // Requête pour vérifier si l'utilisateur a acheté le produit
        $sql = "SELECT COUNT(*) AS total FROM historique WHERE produit_id = :produit_id AND utilisateur_id = :utilisateur_id";
        $stmt = $base->prepare($sql);
        $stmt->bindParam(':produit_id', $produit_id, PDO::PARAM_INT);
        $stmt->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($result['total'] > 0) {
            // L'utilisateur a acheté le produit, afficher le formulaire de commentaire
            echo '<label for="commentaire">Commentaire:</label>';
            echo '<textarea id="commentaire" name="commentaire" required></textarea>';
            echo '<label for="avis">Avis (1-5):</label>';
            echo '<input type="number" id="avis" name="avis" min="1" max="5" required>';
            echo '<label for="media">Média (facultatif):</label>';
            echo '<input type="file" id="media" name="media">';
            echo '<input type="submit" value="Publier">';
        } else {
            // L'utilisateur n'a pas acheté le produit, afficher un message d'erreur
            echo "<p>Vous devez acheter le produit avant de pouvoir laisser un commentaire.</p>";
        }
    } else {
        echo "<p>Tous les champs requis n'ont pas été fournis.</p>";
    }
    ?>

</form>

</body>
</html>
