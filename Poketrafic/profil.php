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
    <title>Profil</title>
    <link rel="stylesheet" href="<?php echo $_SESSION['marche_noir'] ? 'style_profil_marche_noir.css'  : 'style_profil.css'; ?>">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <!-- JavaScript -->
    <script>
        $(document).ready(function() {
            // Surveiller les changements dans les cases à cocher "Illimité"
            $("input[type='checkbox'][name^='unlimited']").change(function() {
                var productId = $(this).attr('name').split('_')[1];
                var isUnlimited = $(this).is(':checked') ? 1 : 0; // Convertir en 1 si coché, 0 sinon

                // Envoyer une requête AJAX pour mettre à jour la base de données
                $.ajax({
                    type: "POST",
                    url: "update_unlimited.php", // Chemin vers votre script PHP de mise à jour
                    data: { id: productId, unlimited: isUnlimited },
                    success: function(response) {
                        // Gérer la réponse (optionnel)
                        console.log(response);
                    }
                });
            });

            // Cacher initialement le champ de saisie de la date limite si le produit est illimité
            $("input[type='date']").hide();

            // Surveiller les changements dans les cases à cocher "Illimité"
            $("input[type='checkbox'][name^='unlimited']").change(function() {
                var productId = $(this).attr('name').split('_')[1];
                var dateInput = $("input[name='date_limite_" + productId + "']");

                if ($(this).is(':checked')) {
                    dateInput.hide(); // Cacher le champ de saisie de la date limite si la case est cochée
                } else {
                    dateInput.show(); // Afficher le champ de saisie de la date limite si la case est décochée
                }
            });
        });
    </script>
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

    <h2>Profil</h2>
    <form action="traitement_profil.php" method="POST" onsubmit="return validerFormulaire()">
        <label for="nom">Nom :</label>
        <input type="nom" id="nom" name="nom" value="<?php echo $utilisateur['nom']; ?>" required><span class="erreur" id="erreur_nom"></span><br>
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" value="<?php echo $utilisateur['email']; ?>" required><span class="erreur" id="erreur_email"></span><br>
        <label for="date_de_naissance">Date de naissance :</label>
        <input type="date" id="date_de_naissance" name="date_de_naissance" value="<?php echo date('Y-m-d', strtotime($utilisateur['date_de_naissance'])); ?>" required><br>  

        <label for="mot_de_passe">Mot de passe :</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" value="<?php echo $utilisateur['mot_de_passe']; ?>" required><br>
        <input type="submit" value="Modifier">
        <a href="deconnexion.php">Déconnexion</a>

    </form>

    <?php
    // Vérifier si la session marche noir est true
    if ($_SESSION['marche_noir'] === true) {
        // Connexion à la base de données
        $base = new PDO("mysql:host=localhost;dbname=Poketrafic", 'root', '');

        // Récupérer les produits de l'utilisateur
        $utilisateur_id = $_SESSION['id']; // Supposons que vous avez une variable de session pour l'ID de l'utilisateur
        $requeteProduits = $base->prepare("SELECT * FROM produit WHERE utilisateur_id = :utilisateur_id");
        $requeteProduits->bindParam(':utilisateur_id', $utilisateur_id);
        $requeteProduits->execute();
        $produits = $requeteProduits->fetchAll(PDO::FETCH_ASSOC);

        echo '<h2 style="color: white;">Vos produits</h2>'; // Titre en blanc
        echo "<form action='modifier_prix.php' method='POST'>";
        echo "<ul>";
        foreach ($produits as $produit) {
            echo "<li style='color: white;'>"; 
            echo $produit['nom'] . " - Prix: ";
            echo "<input type='number' name='prix_" . $produit['id'] . "' value='" . $produit['prix'] . "'> ₽";
            
            // Affichage de la date limite
            echo "<br>Date limite : ";
            if (!$produit['unlimited']) {
                echo "<input type='datetime-local' name='date_limite_" . $produit['id'] . "' value='" . date('Y-m-d\TH:i', strtotime($produit['date_limite'])) . "' ";
            } else {
                echo "<input type='datetime-local' name='date_limite_" . $produit['id'] . "' value='" ."' ";
            }
            

            if ($produit['unlimited']) {
                echo "style='display: none;'"; // Masquer la date limite si le produit est illimité
            }
            echo ">";
        
            // Affichage de la case à cocher pour illimité
            echo "<input type='checkbox' name='unlimited_" . $produit['id'] . "' value='" . $produit['unlimited'] . "' id='unlimited_" . $produit['id'] . "' ";
            echo $produit['unlimited'] ? "checked" : ""; // Cocher la case si le produit est illimité
            echo "><label for='unlimited_" . $produit['id'] . "'></label>";
        
            echo "<input type='hidden' name='id_" . $produit['id'] . "' value='" . $produit['id'] . "'>";
        
            echo "Promotion";
            echo "<input type='number' step='0.01' name='pourcentage_promo_" . $produit['id'] . "' value='" . $produit['pourcentage_promo'] . "' id='pourcentage_promo_" . $produit['id'] . "' max='100' style='width: 60px;'>";


            echo "<br>Date limite Promo: ";
            if ($produit['date_limite_promo'] != null) {
                echo "<input type='datetime-local' name='date_limite_promo_" . $produit['id'] . "' value='" . date('Y-m-d\TH:i', strtotime($produit['date_limite_promo'])) . "' <br>";
            } else {
                echo "<input type='datetime-local' name='date_limite_promo_" . $produit['id'] . "' value=''><br>";
            }
            echo "<br>";
            echo "<a href='supprimer_produit.php?id=" . $produit['id'] . "'>Supprimer</a><br>";
            echo "<br>";
            echo "</li>";
        
        }
        echo "</ul>";
        echo "<button type='submit'>Valider les modifications</button>";

        echo "</form>";
    }
    ?>
     <?php
     if ($_SESSION['marche_noir'] == true) {
        echo '<h3 style="color: white;">Badges</h3>';
    } else {
        echo '<h3>Badges</h3>';
    }
    
    if ($_SESSION['marche_noir'] == true) {
        $couleur_texte = "white-text";
    } else {
        $couleur_texte = "";
    }
    //Super riche
    $utilisateur_id = $utilisateur['id'];
    $super_riche = false;

    // Somme totale des achats de l'utilisateur
    $requete_total = "SELECT SUM(prix * quantite) AS total_achats FROM historique WHERE utilisateur_id = :utilisateur_id";
    $stmt_total = $base->prepare($requete_total);
    $stmt_total->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
    $stmt_total->execute();
    $resultat_total = $stmt_total->fetch(PDO::FETCH_ASSOC);

    echo '<div class="badges-container">';

    // On vérifie si le total dépasse 1 000 000
    $somme = $resultat_total['total_achats'];
    if ($somme >= 1000000.00) {
        $super_riche = true;
        echo '<figure class="badge">';
        echo '<img src="image/badge/super_riche.png" alt="Badge Super Riche">';
        echo '<p class="survol ' . $couleur_texte . '">Félicitations ! Vous avez dépensé plus de 1 000 000 de Poké Dollars !</p>';
        echo '</figure>';
    }else {
        echo '<figure class="pas-badge">';
        echo '<img src="image/badge/super_riche.png" alt="Badge Super Riche">';
        echo '<p class="survol ' . $couleur_texte . '">Dépensez 1 000 000 de Poké Dollars pour débloquer ce badge</p>';
        echo '</figure>';
    }

        

    //Super bavard
    $super_bavard = false;

    // Nombre de commentaires non privés postés par l'utilisateur
    $requete_commentaires = $base->prepare("SELECT COUNT(*) AS nb_commentaires FROM commentaire WHERE utilisateur_id = :utilisateur_id");
    $requete_commentaires->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
    $requete_commentaires->execute();
    $resultat_commentaires = $requete_commentaires->fetch(PDO::FETCH_ASSOC);

    // On vérifie si l'utilisateur apparaît plus de 10 fois dans la table
    if ($resultat_commentaires['nb_commentaires'] >= 10) {
        $super_bavard = true;
        echo '<figure class="badge">';
        echo '<img src="image/badge/super_bavard.png" alt="Badge Super Bavard">';
        echo '<p class="survol ' . $couleur_texte . '">Félicitations ! Vous avez laissé plus de 10 commentaires !</p>';
        echo '</figure>';
    } else {
        echo '<figure class="pas-badge">';
        echo '<img src="image/badge/super_bavard.png" alt="Badge Super Bavard">';
        echo '<p class="survol ' . $couleur_texte . '">Commentez 10 fois pour débloquer ce badge</p>';
        echo '</figure>';
    }

    //Super casse-couilles
    $super_casse_couilles = false;

    //Nombre de signalements envoyé par l'utilisateur 
    $requete_casse = $base->prepare("SELECT COUNT(*) AS nb_signalements FROM signalement WHERE utilisateur_id = :utilisateur_id");
    $requete_casse->bindParam(":utilisateur_id", $utilisateur_id, PDO::PARAM_INT);
    $requete_casse->execute();
    $resultat_casse = $requete_casse->fetch(PDO::FETCH_ASSOC);

    // On vérifie si l'utilisateur apparaît plus de 5 fois dans la table
    if ($resultat_casse['nb_signalements'] >= 5) {
        $super_casse_couilles = true;
        echo '<figure class="badge">';
        echo '<img src="image/badge/super_casse_couilles.png" alt="Badge Super Casse-couilles">';
        echo '<p class="survol ' . $couleur_texte . '">Félicitations ! Vous avez signalé plus de 5 produits !</p>';
        echo '</figure>';
    } else {
        echo '<figure class="pas-badge">';
        echo '<img src="image/badge/super_casse_couilles.png" alt="Badge Super Casse-couilles">';
        echo '<p class="survol ' . $couleur_texte . '">Signalez 5 produits pour débloquer ce badge</p>';
        echo '</figure>';
    }

    //Super pauvre
    $super_pauvre = false;

    //Nombre d'articles dans sa liste de souhaits
    $requete_pauvre = $base->prepare("SELECT COUNT(*) AS nb_wishes FROM wishlist WHERE utilisateur_id = :utilisateur_id");
    $requete_pauvre->bindParam(":utilisateur_id", $utilisateur_id, PDO::PARAM_INT);
    $requete_pauvre->execute();
    $resultat_pauvre = $requete_pauvre->fetch(PDO::FETCH_ASSOC);

    // On vérifie si l'utilisateur apparaît plus de 10 fois dans la table
    if ($resultat_pauvre['nb_wishes'] >= 10) {
        $super_pauvre = true;
        echo '<figure class="badge">';
        echo '<img src="image/badge/super_pauvre.png" alt="Badge Super Pauvre">';
        echo '<p class="survol ' . $couleur_texte . '">Félicitations ! Vous avez plus de 10 produits dans votre liste de souhaits !</p>';
        echo '</figure>';
    } else {
        echo '<figure class="pas-badge">';
        echo '<img src="image/badge/super_pauvre.png" alt="Badge Super Pauvre">';
        echo '<p class="survol ' . $couleur_texte . '">Ajoutez 10 produits à votre liste de souhaits pour débloquer ce badge</p>';
        echo '</figure>';
    }

    //Super louche
    $super_louche = false;

    //Nombre d'articles du marché noir acheté
    $requete_louche = "SELECT SUM(historique.quantite) AS total_louche FROM historique
                                INNER JOIN produit ON historique.produit_id = produit.id
                                WHERE historique.utilisateur_id = :utilisateur_id
                                AND produit.contrebande = 1";

    $stmt_louche = $base->prepare($requete_louche);
    $stmt_louche->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
    $stmt_louche->execute();
    $resultat_louche = $stmt_louche->fetch(PDO::FETCH_ASSOC);

    $nb_louche = $resultat_louche['total_louche'];

    // On vérifie si l'utilisateur a acheté plus de 5 articles dans le marché noir
    if ($nb_louche >= 5) {
        $super_louche = true;
        echo '<figure class="badge">';
        echo '<img src="image/badge/super_louche.png" alt="Badge Super Louche">';
        echo '<p class="survol ' . $couleur_texte . '">Félicitations ! Vous avez acheté plus de 5 articles sur le marché noir !</p>';
        echo '</figure>';
    } else {
        echo '<figure class="pas-badge">';
        echo '<img src="image/badge/super_louche.png" alt="Badge Super Pauvre">';
        echo '<p class="survol ' . $couleur_texte . '">Achetez 5 produits sur le marché noir pour débloquer ce badge</p>';
        echo '</figure>';
    }

    //Super marchand
    $super_marchand = false;

    //Nombre de produits mis en vente par l'utilisateur
    $requete_marchand = $base->prepare("SELECT COUNT(*) AS nb_marchand FROM produit WHERE utilisateur_id = :utilisateur_id");
    $requete_marchand->bindParam(":utilisateur_id", $utilisateur_id, PDO::PARAM_INT);
    $requete_marchand->execute();
    $resultat_marchand = $requete_marchand->fetch(PDO::FETCH_ASSOC);

    // On vérifie si l'utilisateur apparaît plus de 10 fois dans la table
    if ($resultat_marchand['nb_marchand'] >= 10) {
        $super_marchand = true;
        echo '<figure class="badge">';
        echo '<img src="image/badge/super_marchand.png" alt="Badge Super Marchand">';
        echo '<p class="survol ' . $couleur_texte . '">Félicitations ! Vous avez mis en vente plus de 10 produits !</p>';
        echo '</figure>';
    } else {
        echo '<figure class="pas-badge">';
        echo '<img src="image/badge/super_marchand.png" alt="Badge Super Marchand">';
        echo '<p class="survol ' . $couleur_texte . '">Mettez en vente 10 produits pour débloquer ce badge</p>';
        echo '</figure>';
    }

    //Attrapez les tous
    $attrapez_les_tous= true; 

    //On vérifie si tous les badges sont débloqués
    if(!$super_riche || !$super_bavard || !$super_casse_couilles || !$super_casse_couilles || !$super_louche || !$super_marchand){
        $attrapez_les_tous = false;
    }

    if ($attrapez_les_tous) {
        echo '<figure class="badge">';
        echo '<img src="image/badge/attrapez_les_tous.png" alt="Attrapez les tous">';
        echo '<p class="survol ' . $couleur_texte . '">Félicitations ! Vous avez débloqué tous les badges !</p>';
        echo '</figure>';
    } else {
        echo '<figure class="pas-badge">';
        echo '<img src="image/badge/attrapez_les_tous.png" alt="Attrapez les tous">';
        echo '<p class="survol ' . $couleur_texte . '">Obtenez tous les badges pour débloquer celui-ci</p>';
        echo '</figure>';
    }

    echo '</div>'; //fermeture balise badges-container

    //Abonnements
    if ($_SESSION['marche_noir'] == true) {
        echo '<h3 style="color: white;">Abonnements</h3>';
    } else {
        echo '<h3>Abonnements</h3>';
    }

    
    $requete_abonnement = "SELECT inscription.id AS vendeur_id, inscription.nom AS nom_vendeur 
        FROM abonnement
        JOIN inscription ON abonnement.vendeur_id = inscription.id
        WHERE abonnement.utilisateur_id = $utilisateur_id";
    
    $resultat_abonnement = $base->query($requete_abonnement);
    
    if ($resultat_abonnement){
        // Afficher les noms des vendeurs
        while($row = $resultat_abonnement->fetch(PDO::FETCH_ASSOC)) {
            echo '<li class="abonnement">';
            echo $row["nom_vendeur"] . "<br>";
            echo "<form method='post'>";
            echo "<input type='hidden' name='vendeur_id' value='" . $row["vendeur_id"] . "'>";
            echo "<input type='submit' name='desabonner' value='Se désabonner'>";
            echo "</form>";
            echo '</li>';
        }
    } else {
        echo "Aucun abonnement trouvé pour cet utilisateur.";
    }
    
    if (isset($_POST['desabonner'])){
        // Récupération de l'ID du vendeur à désabonner
        $vendeur_id = $_POST['vendeur_id'];
    
        if(isset($_SESSION['id'])){
            $utilisateur_id = $_SESSION['id'];
    
            // Supprimer l'abonnement
            $requete_desabonnement = $base->prepare('DELETE FROM abonnement WHERE utilisateur_id = :utilisateur_id AND vendeur_id = :vendeur_id');
            $requete_desabonnement->execute(array(':utilisateur_id'=>$utilisateur_id, ':vendeur_id'=> $vendeur_id));
    
            echo 'Vous vous êtes désabonné de ce vendeur.';
        } 
    } ?>

    <?php  if ($_SESSION['marche_noir'] == true) {
        echo '<h3 style="color: white;">Historique d\'achats</h3>';
    } else {
        echo '<h3>Historique d\'achats</h3>';
    }

    // Récupérer l'historique d'achats de l'utilisateur
    $requeteAchats = $base->query("SELECT * FROM historique WHERE utilisateur_id = " . $utilisateur['id']);
    $achats = $requeteAchats->fetchAll(PDO::FETCH_ASSOC);

    // Afficher l'historique des achats avec les détails du produit
    foreach ($achats as $achat) {
        // Récupérer les détails du produit
        $requeteProduit = $base->query("SELECT * FROM produit WHERE id = " . $achat["produit_id"]);
        $produit = $requeteProduit->fetch(PDO::FETCH_ASSOC);

        // Vérifier la condition de marché noir
        if ($_SESSION['marche_noir'] == false && $produit['contrebande'] == 0) {
            // Afficher les détails du produit en police normale
            echo '<li>
                    <strong>Date:</strong> ' . $achat["date_achat"] . '<br>
                    <strong>Produit:</strong> <a href="produit.php?id=' . urlencode($produit['id']) . '">' . $produit["nom"] . '</a><br>
                    <strong>Prix:</strong> ' . $achat["prix"] . '
                  </li>';
        } elseif ($_SESSION['marche_noir'] == true) {
            // Afficher les détails du produit en police blanche
            echo '<li style="color: white;">
                    <strong>Date:</strong> ' . $achat["date_achat"] . '<br>
                    <strong>Produit:</strong> <a href="produit.php?id=' . urlencode($produit['id']) . '">' . $produit["nom"] . '</a><br>
                    <strong>Prix:</strong> ' . $achat["prix"] . '
                  </li>';
        }
    }
    echo '<h3>Liste de souhaits</h3>';
    $utilisateur_id = $utilisateur['id'];

    //Requête pour récupérer l'id, le nom, le prix, le stockage et l'image du produit présent dans la wishlist
    $requete_wishlist = $base->prepare("SELECT produit.id, produit.nom, produit.prix, produit.stockage, produit.image FROM produit INNER JOIN wishlist ON produit.id = wishlist.produit_id WHERE wishlist.utilisateur_id = :utilisateur_id");
    $requete_wishlist->execute(array(':utilisateur_id' => $utilisateur_id));

    //Affichage des produits de la wishlist
    echo '<div class="wishlist">';
    while ($row = $requete_wishlist->fetch(PDO::FETCH_ASSOC)) {
        echo '<div class="wishlist-item">';
        echo '<img src="image/produit/' . $row['image'] . '" alt="' . $row['nom'] . '">';
        echo '<p>Prix : ' . $row['prix'] . '</p>';
        echo '<p>Stockage : ' . $row['stockage'] . '</p>';
        echo '</div>';

        // Affichage du formulaire ajouter au panier 
        echo '<form method="post" action="ajouter_panier.php">';
        echo '<input type="hidden" name="produit_id" value="' . $row["id"] . '">';
        echo '<label for="quantite">Quantité:</label>';
        echo '<input type="number" id="quantite" name="quantite" value="1" min="1" max="' . $row["stockage"] . '">';
        echo '<input type="submit" value="Ajouter au Panier">';
        echo '</form>';
    }
    echo '</div>';

    // Vérification si c'est un compte administrateur
    if($utilisateur['administrateur'] == 1){

        //Récuperer les signalements
        $requete_signal = $base->prepare("SELECT id, date_signalement, utilisateur_id, produit_id, motif, description FROM signalement");
        $requete_signal->execute();
        $signalements = $requete_signal->fetchAll(PDO::FETCH_ASSOC);

        echo '<h3>Signalements</h3>';
        //Tableau pour afficher les signalements
        echo "<table border='1'>";
        echo "<tr><th>Date de signalement</th><th>ID de l'utilisateur</th><th>ID du produit</th><th>Motif</th><th>Description</th><th>Supprimer le signalement</th></tr>";
        foreach ($signalements as $signalement) {
            echo "<tr>";
            echo "<td>".$signalement['date_signalement']."</td>";
            echo "<td>".$signalement['utilisateur_id']."</td>";
            echo "<td><a href='produit.php?id=".$signalement['produit_id']."'>".$signalement['produit_id']."</a></td>";
            echo "<td>".$signalement['motif']."</td>";
            echo "<td>".$signalement['description']."</td>";
            echo "<td><form method='post' action='supprimer_signalement.php'>";
            echo "<input type='hidden' name='signalement_id' value='".$signalement['id']."'>";
            echo "<input type='submit' value='Supprimer'>"; //Bouton pour supprimer le signalement pas le produit
            echo "</form></td>";
            echo "</tr>";
        }
        echo "</table>";

        //Requête pour récuperer les utlisateurs non administrateurs du site
        $requete_utilisateur = $base->prepare("SELECT id, nom, email, date_de_naissance FROM inscription WHERE administrateur = 0");
        $requete_utilisateur->execute();
        $utilisateurs = $requete_utilisateur->fetchAll(PDO::FETCH_ASSOC);

        echo '<h3>Utilisateurs</h3>';
        //Table pour afficher les utilisateurs inscrits
        echo "<table border='1'>";
        echo "<tr><th>ID de l'utilisateur</th><th>Nom d'utilisateur</th><th>Email</th><th>Date de naissance</th><th>Supprimer le compte</th></tr>";
        foreach ($utilisateurs as $utilisateur) {
            echo "<tr>";
            echo "<td>".$utilisateur['id']."</td>";
            echo "<td>".$utilisateur['nom']."</td>";
            echo "<td>".$utilisateur['email']."</td>";
            echo "<td>".$utilisateur['date_de_naissance']."</td>";
            echo "<td><form method='post' action='supprimer_compte.php'>";
            echo "<input type='hidden' name='utilisateur_id' value='".$utilisateur['id']."'>";
            echo "<input type='submit' value='Supprimer le compte'>"; 
            echo "</form></td>";
            echo "</tr>";
        }
        echo "</table>";
    }
    ?>
</body>
</html>