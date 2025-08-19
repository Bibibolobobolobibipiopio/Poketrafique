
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
    <title>Panier</title>
    <link rel="stylesheet" href="style_accueil.css">
  

</head>
<body>
    <header>
        <a href="accueil.php">
            <img src="<?php echo $_SESSION['marche_noir'] ? 'image/menu/ro.png' : 'image/menu/logo.png'; ?>" alt="logo du site" width="150" height="50">
        </a>
        <!-- Logo et barre de recherche -->
        
        <a href="accueil.php">
        <link rel="stylesheet" href="<?php echo  $_SESSION['marche_noir'] ? 'style_marche_noir.css' : 'style_accueil.css'; ?>">
        </a>
        
        <!-- Formulaire de recherche -->
        
        
        <form action="produit.php" method="GET" style="background-color: <?php echo $_SESSION['marche_noir'] ? 'black' : ''; ?>;">
            <input type="text" name="nom" placeholder="Rechercher par nom" style="background-color: <?php echo $_SESSION['marche_noir'] ? 'black; color: white;' : ''; ?>">
            <button type="submit" style="background-color: <?php echo $_SESSION['marche_noir'] ? 'black;' : ''; ?>"><img src="image/menu/loupe.png" alt="loupe" width="20" height="20"></button>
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
    <link rel="stylesheet" href="style_panier.css">
    <a href="panier.php">
        <link rel="stylesheet" href="<?php echo  $_SESSION['marche_noir'] ? 'style_panier_marche_noir.css' : 'style_panier.css'; ?>">
        </a>
</head>
<body>
<?php

try {
    $base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');
    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Rcupérer les données du panier de l'utilisateur connecté
    $sql = "SELECT panier.produit_id, panier.quantite, produit.nom,produit.date_limite_promo,produit.pourcentage_promo,produit.prix,produit.utilisateur_id FROM panier INNER JOIN produit ON panier.produit_id = produit.id WHERE panier.utilisateur_id = (SELECT id FROM inscription WHERE nom = :nom) AND (produit.unlimited = TRUE OR produit.date_limite >= NOW())";
    $stmt = $base->prepare($sql);
    $stmt->bindParam(':nom', $_SESSION['nom'], PDO::PARAM_STR);
    $stmt->execute();
    $panier = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $current_date = date('Y-m-d H:i:s');

    // Vérifier si le bouton "Commander" a été soumis
    if(isset($_POST['commander'])) {
        try {
            $base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');
            $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
            //On vérifie le stock disponible
            foreach($panier as $item){
                $sql_stock = "SELECT stockage FROM produit where id = :produit_id";
                $requete_stock = $base->prepare($sql_stock);
                $requete_stock->bindParam(':produit_id', $item['produit_id'], PDO::PARAM_INT);
                $requete_stock->execute();
                $stock_row = $requete_stock->fetch(PDO::FETCH_ASSOC);
                $stock_disponible =$stock_row['stockage'];

                if($item['quantite'] > $stock_disponible){
                    echo "Le stock est insuffisant pour le produit :" . $item['nom'] . ".";
                }
                else{
                    $sql_delete = "DELETE FROM panier WHERE utilisateur_id = (SELECT id FROM inscription WHERE nom = :nom) AND NOT (unlimited = TRUE OR date_limite >= NOW())";
                    $stmt_delete = $base->prepare($sql_delete);
                    $stmt_delete->bindParam(':nom', $_SESSION['nom'], PDO::PARAM_STR);
                    $stmt_delete->execute();
            
                    // Redirection page de confirmation
                    header("Location: confirmation_commande.php");
                    exit();
                }
            }
           
        } catch (PDOException $e) {
            // Afficher message d'erreur
            echo "Erreur de connexion à la base de données: " . $e->getMessage();
        }
        // Calculer le total du panier
        $total = 0;
        foreach ($panier as $item) {
            if ($item["date_limite_promo"] > $current_date && $item["date_limite_promo"] !== null) {
                $total += ($item['prix']* (1 - ($item["pourcentage_promo"] / 100))) * $item['quantite'];

            }else{
                $total += $item['prix'] * $item['quantite'];
            }
        
        }

        // Vérifier si l'utilisateur a assez de Poké Dollars
        $sql_pokedollars = "SELECT pokedollar FROM inscription WHERE nom = :nom";
        $stmt_pokedollars = $base->prepare($sql_pokedollars);
        $stmt_pokedollars->bindParam(':nom', $_SESSION['nom'], PDO::PARAM_STR);
        $stmt_pokedollars->execute();
        $row = $stmt_pokedollars->fetch(PDO::FETCH_ASSOC);
        $pokedollars_utilisateur = $row['pokedollar'];

        if($pokedollars_utilisateur >= $total) {
            foreach ($panier as $item) {
                // Calculer le montant total de la vente du produit

                if ($item["date_limite_promo"] > $current_date && $item["date_limite_promo"] !== null) {
                    $montant_vente_produit = ($item['prix']* (1 - ($item["pourcentage_promo"] / 100))) * $item['quantite'];

                }else{
                    $montant_vente_produit = $item['prix'] * $item['quantite'];
                }
                
                
                // Récupérer l'ID de l'utilisateur vendeur
                $utilisateur_id_vendeur = $item['utilisateur_id'];
                
                // Mettre à jour le solde des Poké Dollars de l'utilisateur vendeur
                $sql_update_pokedollars_vendeur = "UPDATE inscription SET pokedollar = pokedollar + :montant_vente_produit WHERE id = :id";
                $stmt_update_pokedollars_vendeur = $base->prepare($sql_update_pokedollars_vendeur);
                $stmt_update_pokedollars_vendeur->bindParam(':montant_vente_produit', $montant_vente_produit, PDO::PARAM_INT);
                $stmt_update_pokedollars_vendeur->bindParam(':id', $utilisateur_id_vendeur, PDO::PARAM_INT);
                $stmt_update_pokedollars_vendeur->execute();
            }
            // Mettre à jour les pokedollars de l'utilisateur
            $nouveaux_pokedollars = $pokedollars_utilisateur - $total;
            $sql_update_pokedollars = "UPDATE inscription SET pokedollar = :nouveau_pokedollar WHERE nom = :nom";
            $stmt_update_pokedollars = $base->prepare($sql_update_pokedollars);
            $stmt_update_pokedollars->bindParam(':nouveau_pokedollar', $nouveaux_pokedollars, PDO::PARAM_INT);
            $stmt_update_pokedollars->bindParam(':nom', $_SESSION['nom'], PDO::PARAM_STR);
            $stmt_update_pokedollars->execute();

            foreach ($panier as $item) {
                $sql_update_produit = "UPDATE produit SET nombre_achat = nombre_achat + :quantite, stockage = stockage - :quantite WHERE id = :produit_id";
                $stmt_update_produit = $base->prepare($sql_update_produit);
                $stmt_update_produit->bindParam(':quantite', $item['quantite'], PDO::PARAM_INT);
                $stmt_update_produit->bindParam(':produit_id', $item['produit_id'], PDO::PARAM_INT);
                $stmt_update_produit->execute();
            }

            // Insérer les détails de la commande dans l'historique
            $date_achat = date('Y-m-d H:i:s');
            foreach ($panier as $item) {
                // Calcul du montant de vente du produit
                if ($item["date_limite_promo"] > $current_date && $item["date_limite_promo"] !== null) {
                    $montant_vente_produit = ($item['prix'] * (1 - ($item["pourcentage_promo"] / 100))) * $item['quantite'];
                } else {
                    $montant_vente_produit = $item['prix'] * $item['quantite'];
                }
            
                // Requête d'insertion dans la table historique
                $sql_insert_historique = "INSERT INTO historique (date_achat, utilisateur_id, produit_id, quantite, prix) 
                                          VALUES (:date_achat, (SELECT id FROM inscription WHERE nom = :nom), :produit_id, :quantite, :prix)";
                $stmt_insert_historique = $base->prepare($sql_insert_historique);
                $stmt_insert_historique->bindParam(':date_achat', $date_achat, PDO::PARAM_STR);
                $stmt_insert_historique->bindParam(':nom', $_SESSION['nom'], PDO::PARAM_STR);
                $stmt_insert_historique->bindParam(':produit_id', $item['produit_id'], PDO::PARAM_INT);
                $stmt_insert_historique->bindParam(':quantite', $item['quantite'], PDO::PARAM_INT);
                $stmt_insert_historique->bindParam(':prix', $montant_vente_produit, PDO::PARAM_INT); // Utilisation du montant de vente calculé
                $stmt_insert_historique->execute();
            }
            

            // Vider le panier de l'utilisateur
            $sql_delete_panier = "DELETE FROM panier WHERE utilisateur_id = (SELECT id FROM inscription WHERE nom = :nom)";
            $stmt_delete_panier = $base->prepare($sql_delete_panier);
            $stmt_delete_panier->bindParam(':nom', $_SESSION['nom'], PDO::PARAM_STR);
            $stmt_delete_panier->execute();

            // Redirection vers une page de confirmation
            header("Location: commande.php");
            exit();
        } else {
            // Si l'utilisateur n'a pas assez de Poké Dollars, afficher un message d'erreur
            if(isset($_SESSION['marche_noir']) && $_SESSION['marche_noir'] === true) {
                // Si oui, affichez le message en blanc
                echo '<p style="color: white;">Vous n\'avez pas assez de Poké Dollars pour commander.</p>';
            } else {
                // Sinon, affichez le message normalement
                echo "<p>Vous n'avez pas assez de Poké Dollars pour commander.</p>";
            }
        }
    }

    // Affichage du panier
    echo '<h2 style="color: ' . ($_SESSION['marche_noir'] ? 'white;' : 'black;') . '">Votre panier</h2>';
    echo "<ul>";
    $total = 0;
    foreach ($panier as $item) {
        if ($item['quantite'] > 0) {
            if ($item["date_limite_promo"] > $current_date && $item["date_limite_promo"] !== null) {
                $sousTotal = $item['quantite'] * ($item['prix']* (1 - ($item["pourcentage_promo"] / 100))) ;

            }else{
                $sousTotal = $item['quantite'] * $item['prix'];
            }
            
            $total += $sousTotal;

            //Début de l'encadré
            echo '<div class="produit">';
            if ($item["date_limite_promo"] > $current_date && $item["date_limite_promo"] !== null) {
                echo "<ul>{$item['nom']} - Quantité: {$item['quantite']} - Prix unitaire: " . ($item['prix'] * (1 - ($item["pourcentage_promo"] / 100))) . " ₽ - Sous-total: {$sousTotal} ₽";


            }else{
                echo "<ul>{$item['nom']} - Quantité: {$item['quantite']} - Prix unitaire: {$item['prix']} ₽ - Sous-total: {$sousTotal} ₽";

            }
           

            //Formulaire pour retirer du panier
            echo '<form method="post" action="retirer_panier.php">';
            echo '<input type="hidden" name="produit_id" value="' . $item['produit_id'] . '">';
            echo '<label class="label-quantite" for="quantite_retiree">Quantité à retirer :</label>';
            echo '<input type="number" id="quantite_retiree" name="quantite_retiree" value="1" min="1" max="' . $item['quantite'] . '">';
            echo '<input type="submit" name="retirer" value="Retirer">';
            echo '</form>';

            echo "</ul>";
            echo '</div>'; // Fin de l'encadré
        }
    }
    echo "</ul>";

    // Affichage du total du panier
    echo '<p style="color: ' . ($_SESSION['marche_noir'] ? 'white;' : 'black;') . '">Total du panier: ' . $total . ' ₽</p>';

    // Bouton de commande
    echo '<form method="post" action="">'; // action vide pour soumettre le formulaire sur la même page
    echo '<input type="submit" name="commander" value="Commander" class="commander-bouton">';
    echo '</form>';
} catch (PDOException $e) {
    // En cas d'erreur, afficher un message d'erreur
    echo "Erreur de connexion à la base de données: " . $e->getMessage();
}
?>

</body>
</html>










