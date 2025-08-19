<?php
// Vérifier si la session est démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['retirer'])) {
        // Récupérer l'identifiant du produit et la quantité à retirer
        $produit_id = $_POST['produit_id'];
        $quantite_retiree = $_POST['quantite_retiree'];

        // Connexion à la base de données
        try {
            $base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');
            $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);            

            //Mettre à jour la quantité de l'article dans le panier
            $sql = "UPDATE panier SET quantite = CASE WHEN quantite - :quantite_retiree > 0 THEN quantite - :quantite_retiree ELSE 0 END WHERE produit_id = :produit_id";
            $stmt = $base->prepare($sql);
            $stmt->bindParam(':quantite_retiree', $quantite_retiree, PDO::PARAM_INT);
            $stmt->bindParam(':produit_id', $produit_id, PDO::PARAM_INT);
            $stmt->execute();

            //Verifier si la quantité est inférieure ou égale à 0
            $requete_check_quantite = "SELECT quantite FROM panier WHERE produit_id = :produit_id";
            $requete_check_quantite = $base->prepare($requete_check_quantite);
            $requete_check_quantite->bindParam(':produit_id', $produit_id, PDO::PARAM_INT);
            $requete_check_quantite->execute();
            $row = $requete_check_quantite->fetch(PDO::FETCH_ASSOC);
            $quantite = $row['quantite'];
            
            if ($quantite <= 0) {
                // Si la quantité est inférieure ou égale à zéro, supprimer de la table panier
                $requete_supression_panier = "DELETE FROM panier WHERE produit_id = :produit_id";
                $stmt_suppression_row = $base->prepare($requete_supression_panier);
                $stmt_suppression_row->bindParam(':produit_id', $produit_id, PDO::PARAM_INT);
                $stmt_suppression_row->execute();
            }

            // Redirection vers la page panier pour afficher le panier mis à jour
            header("Location: panier.php");
            exit();
        } catch (PDOException $e) {
            // En cas d'erreur, afficher un message d'erreur
            echo "Erreur de connexion à la base de données: " . $e->getMessage();
        }
    } else {
        // Redirection vers la page précédente avec un message d'erreur si la méthode de requête est incorrecte
        header("Location: {$_SERVER['HTTP_REFERER']}?error=invalid_request_method");
        exit();
    }
} else {
    // Redirection vers la page de connexion si l'utilisateur n'est pas connecté
    header("Location: connexion.php");
    exit();
}
?>

