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
    <link rel="stylesheet" href="style_traitement_signalement.css">
    <title>Triatement signalement</title>
</head>
<body>

<?php
//Vérifier si le formaulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $utilisateur_id = $_POST["utilisateur_id"];
        $produit_id = $_POST["produit_id"];
        $motif = $_POST["motif"];
        $description = $_POST["description"];
        $date_signalement = $_POST["date_signalement"];

        //Connexion à la base de données
        $base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');
        $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        //Ajouter le signalement à la table signalement
        $sql = "INSERT INTO signalement (utilisateur_id, produit_id, motif, description, date_signalement) VALUES (:utilisateur_id, :produit_id, :motif, :description, :date_signalement)";
        $stmt = $base->prepare($sql);
        //Lier les paramètres
        $stmt->bindParam(':utilisateur_id', $utilisateur_id);
        $stmt->bindParam(':produit_id', $produit_id);
        $stmt->bindParam(':motif', $motif);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':date_signalement', $date_signalement);
        $stmt->execute();

        echo "<div class='confirmation'>";
                echo "<img class='image' src='image/menu/signal.png' alt='signal' width='250' height='250'><br>";
                echo "Votre signalement a bien été pris en compte. Il sera traité dans les plus brefs délais";
                echo "</div>";
            
                // Redirection vers l'accueil apèrs 4 secondes
                echo "<script>";
                echo "setTimeout(function() { window.location.href = 'accueil.php'; }, 4000);";
                echo "</script>";
        
    } catch(PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
} else {
    header("Location: signalement.php");
    exit();
}
?>

</body>
</html>
