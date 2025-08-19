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
    <title>Évaluation du Produit</title>
    <link rel="stylesheet" href="style_traitement_commentaire.css">
</head>
<body>
    <div class="message">
    <?php
    // Vérifier si le formulaire a été soumis
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Vérifier si les champs requis sont présents dans le formulaire
        if (isset($_POST['produit_id']) && isset($_POST['commentaire']) && isset($_POST['avis']) && isset($_POST['utilisateur_id'])) {
            // Récupérer les données du formulaire
            $produit_id = $_POST['produit_id'];
            $commentaire = $_POST['commentaire'];
            $avis = $_POST['avis'];
            $utilisateur_id = $_POST['utilisateur_id']; // Récupérer l'ID de l'utilisateur depuis la session
            $base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');
            // Traitement du média
            if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {

                $repertoire = 'image/avis/';
        
                // Créer le répertoire s'il n'existe pas
                if (!is_dir($repertoire)) {
                    mkdir($repertoire, 0777, true); // Crée le répertoire avec les permissions 0777
                }
                $requete_com = "SELECT MAX(id) AS 'id_max' FROM commentaire_pv"; // Récuperer l'id le plus élevé pour l'utiliser comme nom de fichier
                $stmt = $base->prepare($requete_com);
                $stmt->execute();
                $resultat = $stmt->fetch(PDO::FETCH_ASSOC);
                $media =  ($resultat["id_max"] + 1). '.png';
                $emplac = $repertoire  . $media;
                move_uploaded_file($_FILES["media"]["tmp_name"], $emplac);
            } else {
                $media = null; // Aucun média n'a été importé
            }

            // Connexion à la base de données
            
            $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            //Requête pour ajouter le commentaire à la table commentaire_pv
            $sql = "INSERT INTO commentaire_pv (produit_id, utilisateur_id, date_publication, contenu, avis, media) 
                    VALUES (:produit_id, :utilisateur_id, NOW(), :contenu, :avis, :media)";
            $stmt = $base->prepare($sql);
            
            // Liaison des valeurs aux paramètres de la requête
            $stmt->bindParam(':produit_id', $produit_id, PDO::PARAM_INT);
            $stmt->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
            $stmt->bindParam(':contenu', $commentaire, PDO::PARAM_STR);
            $stmt->bindParam(':avis', $avis, PDO::PARAM_INT);
            $stmt->bindParam(':media', $media, PDO::PARAM_STR);

            // Exécution de la requête
            if ($stmt->execute()) {
                echo "<div class='commentaire'>";
                echo "<img class='image' src='image/menu/crayon.png' alt='crayon' width='250' height='250'><br>";
                echo "Merci d'avoir évalué notre produit. Vous serez redirigé dans quelques instants...";
                echo "</div>";
            
                // Redirection vers l'accueil après 4 secondes
                echo "<script>";
                echo "setTimeout(function() { window.location.href = 'accueil.php'; }, 4000);";
                echo "</script>";
            } else {
                echo "Une erreur s'est produite lors de la publication du commentaire.";
            }
        } else {
            echo "Tous les champs requis n'ont pas été fournis.";
        }

    } else {
        echo "Le formulaire n'a pas été soumis.";
    }
    ?>
    </div>
</body>
</html>
