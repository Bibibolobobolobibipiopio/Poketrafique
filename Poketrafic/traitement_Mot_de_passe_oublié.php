<?php
// Connexion à la base de données avec PDO
session_start();

$base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');

// Récupération des données du formulaire
$nom = $_POST['nom'];
$date_de_naissance = $_POST['date_de_naissance']; // Récupérer la date de naissance du formulaire
$nouveau_mot_de_passe = $_POST['mot_de_passe']; // Récupérer le nouveau mot de passe du formulaire
try {
    // Requête préparée pour vérifier les informations d'identification dans la base de données
    $requete = "SELECT * FROM inscription WHERE nom = :nom AND date_de_naissance = :date_de_naissance";
    $statement = $base->prepare($requete);
    $statement->bindParam(':nom', $nom);
    $statement->bindParam(':date_de_naissance', $date_de_naissance);
    $statement->execute();
     
    // Récupération de la première ligne de résultat
    $resultat = $statement->fetch(PDO::FETCH_ASSOC);
    if ($_POST['captcha'] !== $_SESSION['captcha']) {
        // Texte CAPTCHA incorrect, renvoyer l'utilisateur vers le formulaire avec un message d'erreur
        header('Location: Mot_de_passe_oublié.php?erreur=Captcha incorrect');
        exit();
    }
    
    if ($resultat) {
        // Mettre à jour le mot de passe dans la base de données
        $requete_update = "UPDATE inscription SET mot_de_passe = :nouveau_mot_de_passe WHERE nom = :nom AND date_de_naissance = :date_de_naissance";
        $statement_update = $base->prepare($requete_update);
        $statement_update->bindParam(':nouveau_mot_de_passe', password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT));
        $statement_update->bindParam(':nom', $nom);
        $statement_update->bindParam(':date_de_naissance', $date_de_naissance);
        $statement_update->execute();

        echo "Mot de passe modifié avec succès"; // Afficher un message de succès
    } else {
        // Rediriger vers la page de connexion avec un message d'erreur
        header('Location: Mot_de_passe_oublié.php?erreur=Incorrect');
        exit();
    }
} catch(PDOException $e) {
    // Gestion des erreurs de connexion
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
}
?>
