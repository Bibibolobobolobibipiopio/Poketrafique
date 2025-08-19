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
    <title>Produit</title>
    <?php
    if (isset($_SESSION['marche_noir']) && $_SESSION['marche_noir'] == true) {
        echo '<link rel="stylesheet" href="style_produit_marche_noir.css">';
    } else {
        echo '<link rel="stylesheet" href="style_produit.css">';
    }
    ?>
    
</head>
<body>
    <header>
        <!-- Logo et barre de recherche -->
        
        <a href="accueil.php">
    <img src="<?php echo $_SESSION['marche_noir'] ? 'image/menu/ro.png' : 'image/menu/logo.png'; ?>" alt="logo du site" width="150" height="50">
</a>

        
        <!-- Formulaire de recherche -->
        
        <form action="produit.php" method="GET" <?php if (isset($_SESSION['marche_noir']) && $_SESSION['marche_noir']) { echo 'style="background-color: black;"'; } ?>>
    <input type="text" name="nom" placeholder="Rechercher par nom" <?php if (isset($_SESSION['marche_noir']) && $_SESSION['marche_noir']) { echo 'style="background-color: black; color: white;"'; } ?>>
    <button type="submit" <?php if (isset($_SESSION['marche_noir']) && $_SESSION['marche_noir']) { echo 'style="background-color: black;"'; } ?>><img src="image/menu/loupe.png" alt="loupe" width="20" height="20"></button>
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

    <!-- Reste du contenu de la page -->
    
    <div class="categories">
        <div class="tout">
          <select>
                <option value="0">Produit</option>
                
            </select>
        </div>

        <nav class="produits_phares">
        </nav>
    </div>

   
    <?php
if ((isset($_GET['id']) || isset($_GET['nom']))) {
   
    
    try {
        $base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');
        if(isset($_GET['nom'])){
            $nom_produit = $_GET['nom'];

            if (ctype_lower($nom_produit[0])) {
                $nom_produit = ucfirst($nom_produit);
            }
    
            // Préparer la requête SQL pour récupérer l'ID du produit en fonction du nom
            $query = $base->prepare("SELECT id FROM produit WHERE nom = :nom AND (produit.unlimited = TRUE OR produit.date_limite >= NOW())");
        
            // Exécuter la requête en liant le paramètre nom_produit
            $query->execute(array(':nom' => $nom_produit));
        
            // Récupérer le résultat de la requête
            $result = $query->fetch();

            if ($result) {
                // Si un résultat est trouvé, récupérer l'ID du produit
                $id = $result['id'];
            } else {
                // Si aucun résultat n'est trouvé, afficher un message d'erreur ou rediriger vers une page d'erreur
                if(isset($_SESSION['marche_noir']) && $_SESSION['marche_noir'] === true) {
                    // Si oui, affichez le message en blanc
                    echo '<span style="color: white;">Aucun produit trouvé avec cet ID.</span>';
                } else {
                    // Sinon, affichez le message normalement
                    echo "Aucun produit trouvé avec cet ID.";
                }
                
                exit; // Arrêter le script
            }
        }else{
            $id = $_GET['id'];
        }
        
        $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $sql = "SELECT nom, id, prix, stockage, image, description,utilisateur_id,date_limite,pourcentage_promo,date_limite_promo FROM produit WHERE id = :id";
        $stmt = $base->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        if ($stmt->rowCount() > 0) {
            // Afficher les détails du produit
            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<h2><span>"  . $row["nom"] . "</span></h2>";

                if(isset($_SESSION['id'])){
                    $utilisateur_id = $_SESSION['id'];

                    //Requête pour vérifier si c'est un administrateur
                    $requete_admin = $base->prepare("SELECT administrateur FROM inscription WHERE id = :id");
                    $requete_admin->execute(array(":id"=> $utilisateur_id));
                    $resultat_admin = $requete_admin->fetch();

                    //Si c'est un administrateut, on lui laisse la possibilité de supprimer le produit du site
                    if($resultat_admin && $resultat_admin['administrateur'] == 1){
                        echo '<form method="post">';
                        echo '<input type="hidden" name="produit_id" value="' . $id . '">';
                        echo '<input type="submit" name="supprimer_produit" value="Supprimer le produit" onclick="return confirm(\'Voulez-vous vraiment supprimer ce produit ?\')">';
                        echo '</form>';
                    }

                    if (isset($_POST['supprimer_produit'])){
                        if ($resultat_admin && $resultat_admin['administrateur']==1){
                            $id_supprimer = $_POST['produit_id'];

                            $requete_supprimer = $base->prepare("DELETE FROM produit WHERE id = :produit_id");
                            $requete_supprimer->execute(array("produit_id"=> $id_supprimer));

                            echo "Le produit a été retiré du site";
                            exit;
                        }
                    }
                }
                echo '<div class="product-details">';
                echo '<div class="image-container">';
                
                // Commentaires
                echo '<div class="commentaires">';
                echo '<h3>Commentaires</h3>';

                // Requête  pour récupérer les commentaires du produit
                $sql_commentaires = "SELECT * FROM commentaire WHERE produit_id = :produit_id";
                $stmt_commentaires = $base->prepare($sql_commentaires);
                $stmt_commentaires->bindParam(':produit_id', $id, PDO::PARAM_INT);
                $stmt_commentaires->execute();

                // Vérifie s'il y a des commentaires
                if ($stmt_commentaires->rowCount() > 0) {
                    // Parcourir les résultats et afficher chaque commentaire
                    while ($commentaire = $stmt_commentaires->fetch(PDO::FETCH_ASSOC)) {
                        echo '<div class="publication">';
                        echo '<p><strong>Date de publication:</strong> ' . $commentaire['date_publication'] . '</p>';
                        echo '<p><strong>Avis:</strong> ';
                        // Afficher les étoiles en fonction de la valeur de l'avis
                        for ($i = 1; $i <= $commentaire['avis']; $i++) {
                            echo '★';
                        }
                        echo '</p>';
                        echo '<p><strong>Commentaire:</strong> ' . $commentaire['contenu'] . '</p>';
                        // Afficher le média s'il existe
                        if (!empty($commentaire['media'])) {
                            echo '<img src="image/avis/' . $commentaire['media'] . '" alt="Média du commentaire">';
                        }
                        echo '</div>';
                    }
                } else {
                    echo '<p>Aucun commentaire</p>';
                }

                if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                    // Vérifier si l'utilisateur a acheté le produit
                    if (isset($_SESSION['id'])) {
                        $utilisateur_id = $_SESSION['id'];
                        $sql_check_achat = "SELECT COUNT(*) AS quantite FROM historique WHERE utilisateur_id = :utilisateur_id AND produit_id = :produit_id";
                        $stmt_check_achat = $base->prepare($sql_check_achat);
                        $stmt_check_achat->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
                        $stmt_check_achat->bindParam(':produit_id', $id, PDO::PARAM_INT);
                        $stmt_check_achat->execute();
                        $result_check_achat = $stmt_check_achat->fetch(PDO::FETCH_ASSOC);
                        
                        if ($result_check_achat['quantite'] > 0) {
                            // Si l'utilsateur a acheté le produit on affiche le bouton
                            echo '<div class="evaluation">';
                            echo '<a href="commentaire.php?id=' . $id . '">Évaluer ce produit</a>';
                            echo '</div>';
                        }
                    }
                } else {
                    // Si l'utilisateur n'est pas connecté, afficher un message pour le connecter
                    echo '<p>Connectez-vous pour laisser un commentaire.</p>';
                }

                echo '</div>'; // Fermeture de la balise commentaires

                if (isset($row['image'])) {
                    echo '<div class="image">';
                    $imagePath = "image/produit_detail/" . $row['image'];
                    echo '<img src="' . $imagePath . '" alt="' . $row['id'] . '">';
                    echo '</div>';
                } else {
                    echo "Aucune image disponible";
                }
                if (isset($_SESSION['marche_noir']) && $_SESSION['marche_noir']) {
                    echo '<div class="image_Nan">';
                    echo '<img src="image/produit_detail/ténefix.png" style="width: 70%;">';
                    echo '</div>';
                }else{
                    echo '<div class="image_Nan">';
                    echo '<img src="image/produit_detail/nanméouïe.png" style="width: 70%;">';
                    echo '</div>';
                }   
                echo '</div>'; // Fermeture de la balise .image-container

                


                echo '<div class="details">';
                $current_date = date('Y-m-d H:i:s');

                // Vérifier si la date limite promo est supérieure à la date et à l'heure actuelles
                if ($row["date_limite_promo"] !== null && $row["date_limite_promo"] > $current_date ) {
                    // Calculer le prix après la réduction
                    $nouveau_prix = $row["prix"] * (1 - ($row["pourcentage_promo"] / 100));
                    
                    // Afficher le prix original barré et le prix après la réduction
                    echo "<p><br><del>Prix: " . $row["prix"] . "₽</del> - Prix promo: " . $nouveau_prix . "₽<br>" . $row["pourcentage_promo"] . "% de réduction!!!</p>";
                    echo "<p>Date limite promotion: " . ($row["date_limite_promo"] ? $row["date_limite_promo"] : "Aucune date limite spécifiée") . "</p><br>";

                    

                } else {
                    // Si la date limite promo n'est pas dépassée ou est NULL, afficher simplement le prix original
                    echo "<p><br>Prix: " . $row["prix"] . "₽</p><br>";
                }
                echo "<p>Reste: " . $row["stockage"] . "</p>"; // Added <br> at the end
                echo "<p>Date limite: " . ($row["date_limite"] ? $row["date_limite"] : "Aucune date limite spécifiée") . "</p><br>";
                echo "<p>Vendu par: ";
                $queryVendeur = $base->prepare("SELECT nom FROM inscription WHERE id = :id");
                $queryVendeur->bindParam(':id', $row["utilisateur_id"]);
                $queryVendeur->execute();
                $vendeur = $queryVendeur->fetch(PDO::FETCH_ASSOC);
                if ($vendeur) {
                    echo $vendeur['nom'];
                    echo "<form method='post'>";
                    echo "<input type='hidden' name='vendeur_id' value='" . $row["utilisateur_id"] . "'>";
                    echo "<input type='submit' name='suivre' value='Suivre'>";
                    echo "</form>";
                } else {
                    echo  "ID de l'utilisateur associé au produit : " . $row["utilisateur_id"];
                }


                if (isset($_POST['suivre'])){
                    $vendeur_id = $_POST['vendeur_id'];

                    if(isset($_SESSION['id'])){
                        $utilisateur_id = $_SESSION['id'];

                        // Vérifier si l'utilisateur est déjà abonné
                        $requete_check_abonnement = $base->prepare("SELECT COUNT(*) AS nb_abonnements FROM abonnement WHERE utilisateur_id = :utilisateur_id AND vendeur_id = :vendeur_id");
                        $requete_check_abonnement->execute(array(':utilisateur_id' => $utilisateur_id, ':vendeur_id' => $vendeur_id));
                        $resultat_check_abonnement = $requete_check_abonnement->fetch();

                        if ($resultat_check_abonnement['nb_abonnements'] == 0) {
                            // Ajouter l'abonnement
                            $requete_ajout_abonnement = $base->prepare('INSERT INTO abonnement (utilisateur_id, vendeur_id) VALUES (:utilisateur_id, :vendeur_id)');
                            $requete_ajout_abonnement->execute(array(':utilisateur_id'=>$utilisateur_id, ':vendeur_id'=> $vendeur_id));

                            echo 'Vous vous êtes abonné à ce vendeur.';
                        } else {
                            echo 'Vous êtes déjà abonné à ce vendeur.';
                        }
                    } else {
                        echo 'Connectez-vous pour vous abonner à ce vendeur.';
                    }
                }


                echo "</p>";
                // Affichage du formulaire ajouter au panier 
                echo '<form method="post" action="ajouter_panier.php">';
                echo '<input type="hidden" name="produit_id" value="' . $row["id"] . '">';
                echo '<label for="quantite">Quantité:</label>';
                echo '<input type="number" id="quantite" name="quantite" value="1" min="1" max="' . $row["stockage"] . '">';
                echo '<input type="submit" value="Ajouter au Panier">';
                echo '</form>';
                

                if(isset($_GET['success']) && $_GET['success'] == 1) {
                    echo '<p>L\'article a été ajouté au panier avec succès.</p>';
                }

                if(isset($_SESSION['error_message'])) {
                    $error_message = $_SESSION['error_message'];
                    echo "<p>" . $error_message . "</p>";
                    // Supprimer le message d'erreur de la session pour éviter de l'afficher à nouveau
                    unset($_SESSION['error_message']);
                }

                // Afficher le bouton wishlist
                echo '<form method="post">';
                echo '<input type="hidden" name="produit_id" value="' . $id . '">';
                echo '<input type="submit" name="ajouter_liste" value="Ajouter à votre liste de souhaits">';
                echo '</form>';

                if (isset($_POST['ajouter_liste'])){
                    $produit_id = $_POST['produit_id'];

                    if(isset($_SESSION['id'])){
                        $utilisateur_id = $_SESSION['id'];

                        //On vérifie si le produit est déjà dans la wishlist
                        $requete_check_liste = $base->prepare("SELECT COUNT(*) AS nb_produits FROM wishlist WHERE utilisateur_id = :utilisateur_id AND produit_id = :produit_id");
                        $requete_check_liste->execute(array(':utilisateur_id' => $utilisateur_id, ':produit_id' => $produit_id));
                        $resultat_check_liste = $requete_check_liste->fetch();

                        if ($resultat_check_liste['nb_produits'] == 0) {
                            $date_ajout = date('Y-m-d H:i:s');

                            $requete_ajout_liste = $base->prepare('INSERT INTO wishlist (utilisateur_id, produit_id, date_ajout) VALUES (:utilisateur_id, :produit_id, :date_ajout)');
                            $requete_ajout_liste->execute(array(':utilisateur_id'=>$utilisateur_id, ':produit_id'=> $produit_id, ':date_ajout'=>$date_ajout));

                            echo 'Le produit a été ajouté à votre liste de souhaits';
                        }
                        else{
                            echo 'Le produit est déjà dans votre liste de souhahits';
                        }
                    }         
                    else{
                            echo 'Connectez-vous pour ajouter le produit à votre liste de souhaits';
                        }
                }

                echo '</div>'; // Fermeture de la balise .details
                echo '<div class="description">';
                echo "<p>Description: " . $row["description"] . "</p>";
                if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                    echo '<a href="signalement.php?id=' . $id . '">Signaler ce produit</a>';
                }
                echo '</div>'; // Fermeture de la balise .description
                echo '</div>'; // Fermeture de la balise .product-details

                //Commentaires privés
                if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                echo '<div class="commentaires">';
                echo '<h3>Commentaires privés</h3>';

                // Requête  pour récupérer les commentaires du produit spécifique
                $sql_commentaires = "SELECT * FROM commentaire_pv WHERE produit_id = :produit_id";
                $stmt_commentaires = $base->prepare($sql_commentaires);
                $stmt_commentaires->bindParam(':produit_id', $id, PDO::PARAM_INT);
                $stmt_commentaires->execute();

                // Vérifie s'il y a des commentaires
                if ($stmt_commentaires->rowCount() > 0) {
                    // Parcourir les résultats et afficher chaque commentaire
                    while ($commentaire = $stmt_commentaires->fetch(PDO::FETCH_ASSOC)) {
                        echo '<div class="publication">';
                        echo '<p><strong>Date de publication:</strong> ' . $commentaire['date_publication'] . '</p>';
                        echo '<p><strong>Avis:</strong> ';
                        // Afficher les étoiles en fonction de la valeur de l'avis
                        for ($i = 1; $i <= $commentaire['avis']; $i++) {
                            echo '★';
                        }
                        echo '</p>';
                        echo '<p><strong>Commentaire:</strong> ' . $commentaire['contenu'] . '</p>';
                        // Afficher le média s'il existe
                        if (!empty($commentaire['media'])) {
                            echo '<img src="image/avis/' . $commentaire['media'] . '" alt="Média du commentaire">';
                        }
                        echo '</div>';
                    }
                } else {
                    echo '<p>Aucun commentaire</p>';
                }

                if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
                    // Vérifier si l'utilisateur a acheté le produit
                    if (isset($_SESSION['id'])) {
                        $utilisateur_id = $_SESSION['id'];
                        $sql_check_achat = "SELECT COUNT(*) AS quantite FROM historique WHERE utilisateur_id = :utilisateur_id AND produit_id = :produit_id";
                        $stmt_check_achat = $base->prepare($sql_check_achat);
                        $stmt_check_achat->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
                        $stmt_check_achat->bindParam(':produit_id', $id, PDO::PARAM_INT);
                        $stmt_check_achat->execute();
                        $result_check_achat = $stmt_check_achat->fetch(PDO::FETCH_ASSOC);
                        
                        if ($result_check_achat['quantite'] > 0) {
                            // L'utilisateur a acheté le produit, afficher le bouton pour évaluer le produit
                            echo '<div class="evaluation">';
                            echo '<a href="commentaire_pv.php?id=' . $id . '">Évaluer ce produit</a>';
                            echo '</div>';
                        }
                    }
                } else {
                    // Si l'utilisateur n'est pas connecté, afficher un message pour le connecter
                    echo '<p>Connectez-vous pour laisser un commentaire.</p>';
                }

                echo '</div>'; // Fermeture de la balise commentaires
            }
        }
        } else {
            echo "Aucun produit trouvé avec cet ID.";
        }
    } catch(PDOException $e) {
        echo "Erreur de connexion à la base de données: " . $e->getMessage();
    }
} else {
    echo "Le paramètre 'id' n'est pas défini dans l'URL.";
}
?>

</body>
</html>
