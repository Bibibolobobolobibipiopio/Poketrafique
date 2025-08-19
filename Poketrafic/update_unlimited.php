<?php
// Connexion à la base de données

// Vérifier si les données POST ont été reçues
if(isset($_POST['id']) && isset($_POST['unlimited'])) {
    // Récupérer les données POST
    $productId = $_POST['id'];
    $isUnlimited = $_POST['unlimited'];

    // Effectuer la mise à jour dans la base de données
    try {
        // Connexion à la base de données
        $pdo = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Préparer et exécuter la requête de mise à jour
        $stmt = $pdo->prepare("UPDATE produit SET unlimited = :unlimited WHERE utilisateur_id = :utilisateur_id");
        $stmt->bindParam(':unlimited', $isUnlimited, PDO::PARAM_INT);
        $stmt->bindParam(':utilisateur_id', $productId, PDO::PARAM_INT);
        $stmt->execute();

        // Répondre avec un message de succès
        echo "Mise à jour réussie. {$_POST['unlimited']} {$_POST['id']}";

    } catch(PDOException $e) {
        // En cas d'erreur, répondre avec un message d'erreur
        echo "Erreur de mise à jour : " . $e->getMessage();
    }
} else {
    // Répondre avec un message d'erreur si les données POST sont manquantes
    echo "Erreur : Données POST manquantes.";
}
?>
