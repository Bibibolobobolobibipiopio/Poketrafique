<?php
// Vérifier si la session est démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    // Vérifier si les données du formulaire sont envoyées en méthode POST
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Vérifier si les champs requis sont présents dans le formulaire
        if (isset($_POST['produit_id']) && isset($_POST['quantite'])) {
            // Récupérer les données du formulaire
            $produit_id = $_POST['produit_id'];
            $quantite = $_POST['quantite'];

            // Connexion à la base de données
            try {
                $base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');
                $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                // Requête pour récupérer l'ID de l'utilisateur
                $sql2 = "SELECT id FROM inscription WHERE nom = :nom";
                $stmt2 = $base->prepare($sql2);
                $stmt2->bindParam(':nom', $_SESSION['nom'], PDO::PARAM_STR);
                $stmt2->execute();

                // Vérifier si la requête a renvoyé des résultats
                if ($stmt2->rowCount() > 0) {
                    // Récupération de l'ID de l'utilisateur
                    $row = $stmt2->fetch(PDO::FETCH_ASSOC);
                    $utilisateur_id = $row['id'];

                    // Vérifier si le produit est déjà dans le panier de l'utilisateur
                    $sql3 = "SELECT * FROM panier WHERE utilisateur_id = :utilisateur_id AND produit_id = :produit_id AND quantite > 0";
                    $stmt3 = $base->prepare($sql3);
                    $stmt3->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
                    $stmt3->bindParam(':produit_id', $produit_id, PDO::PARAM_INT);
                    $stmt3->execute();

                    if ($stmt3->rowCount() > 0) {
                        // Message d'erreur si le produit est déjà dans le panier
                        $_SESSION['error_message'] = "Le produit est déjà dans votre panier";
                        header("Location: {$_SERVER['HTTP_REFERER']}");
                        exit();
                    } else {
                        // Requête pour insérer les données dans la table panier
                        $sql = "INSERT INTO panier (utilisateur_id, produit_id, quantite) VALUES (:utilisateur_id, :produit_id, :quantite)";
                        $stmt = $base->prepare($sql);

                        $stmt->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
                        $stmt->bindParam(':produit_id', $produit_id, PDO::PARAM_INT);
                        $stmt->bindParam(':quantite', $quantite, PDO::PARAM_INT);
                        $stmt->execute();

                        // Requête pour supprimer l'article de la wishlist de l'utilisateur
                        $requete_suppression_wishlist = "DELETE FROM wishlist WHERE utilisateur_id = :utilisateur_id AND produit_id = :produit_id";
                        $stmt_suppression_wishlist = $base->prepare($requete_suppression_wishlist);
                        $stmt_suppression_wishlist->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
                        $stmt_suppression_wishlist->bindParam(':produit_id', $produit_id, PDO::PARAM_INT);
                        $stmt_suppression_wishlist->execute();

                        // Redirection vers la page produit avec un message de succès
                        header("Location: produit.php?id=" . $produit_id . "&success=1");
                        exit();
                    }
                } else {
                    // Redirection avec un message d'erreur si l'utilisateur n'est pas trouvé
                    $_SESSION['error_message'] = "Utilisateur introuvable";
                    header("Location: {$_SERVER['HTTP_REFERER']}");
                    exit();
                }
            } catch (PDOException $e) {
                // En cas d'erreur, afficher un message d'erreur
                echo "Erreur de connexion à la base de données: " . $e->getMessage();
            }
        } else {
            // Redirection vers la page précédente avec un message d'erreur si des champs sont manquants
            $_SESSION['error_message'] = "Certains champs sont manquants";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
    } else {
        // Redirection vers la page précédente avec un message d'erreur si la méthode de requête est incorrecte
        $_SESSION['error_message'] = "Méthode de requête invalide";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    }
} else {
    // Redirection vers la page de connexion si l'utilisateur n'est pas connecté
    header("Location: connexion.php");
    exit();
}
?>

