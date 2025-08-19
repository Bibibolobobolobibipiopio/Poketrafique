<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    // Connexion à la base de données
    $base = new PDO("mysql:host=localhost;dbname=Poketrafic", 'root', '');

    // Parcourir les données envoyées par le formulaire
    foreach ($_POST as $key => $value) {
        // Vérifier si la clé commence par "prix_"
        if (strpos($key, 'prix_') === 0) {
            // Extraire l'ID du produit
            $produit_id = substr($key, strlen('prix_'));
    
            // Récupérer le nouveau prix
            $nouveau_prix = $_POST['prix_' . $produit_id];
            $unlimited = isset($_POST['unlimited_' . $produit_id]) ? 1 : 0; // 1 pour vrai, 0 pour faux
            $date_limite = isset($_POST['date_limite_' . $produit_id]) ? $_POST['date_limite_' . $produit_id] : null;
            $date_limite_promo=isset($_POST['date_limite_promo_' . $produit_id]) ? $_POST['date_limite_promo_' . $produit_id] : null;
            $nouveau_promo=$_POST['pourcentage_promo_' . $produit_id];
    
            // Vérifier si la date limite est définie et non vide
            if (!$unlimited) {
                // Formater la date au format MySQL
                $date_limite_formatted = date('Y-m-d H:i:s', strtotime($date_limite));
            } else {
                $date_limite_formatted = null;
            }
            if (!empty($date_limite_promo)) {
                // Convertir la date en timestamp
                $timestamp = strtotime($date_limite_promo);
                
                // Formater la date au format MySQL avec l'heure
                $date_limite_promo_formatted = date('Y-m-d H:i:s', $timestamp);
            } else {
                $date_limite_promo_formatted = null;
            }
            if($nouveau_promo==0){
                $date_limite_promo_formatted = null;
            }
    
            // Mettre à jour le prix, unlimited et date_limite dans la base de données
            $requeteUpdate = $base->prepare("UPDATE produit SET prix = :prix, unlimited = :unlimited, date_limite = :date_limite, pourcentage_promo=:pourcentage_promo,date_limite_promo = :date_limite_promo WHERE id = :id");
            $requeteUpdate->bindParam(':prix', $nouveau_prix);
            $requeteUpdate->bindParam(':unlimited', $unlimited);
            $requeteUpdate->bindParam(':date_limite', $date_limite_formatted); // Utiliser la date formatée
            $requeteUpdate->bindParam(':id', $produit_id);
            $requeteUpdate->bindParam(':pourcentage_promo', $nouveau_promo);
            $requeteUpdate->bindParam(':date_limite_promo', $date_limite_promo_formatted);
            $requeteUpdate->execute();
        }
    }

    // Rediriger vers la page de profil après la mise à jour
    header("Location: profil.php");
    exit(); // Assurez-vous de quitter le script après la redirection
} else {
    // Redirection vers la page de connexion si l'utilisateur n'est pas connecté
    header("Location: connexion.html");
    exit(); // Assurez-vous de quitter le script après la redirection
}

