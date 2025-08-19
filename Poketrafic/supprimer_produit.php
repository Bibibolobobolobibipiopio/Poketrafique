<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


// Vérifier si un identifiant de produit a été fourni dans l'URL
if(isset($_GET['id']) && !empty($_GET['id'])) {
    // Récupérer l'identifiant du produit à supprimer depuis l'URL
    $produit_id = $_GET['id'];

    // Connexion à la base de données
    $pdo= new PDO("mysql:host=localhost;dbname=Poketrafic", 'root', '');
    // Configurer PDO pour lever des exceptions en cas d'erreur
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Préparer et exécuter la requête de suppression
    $stmt = $pdo->prepare("DELETE FROM produit WHERE id = :produit_id");
    $stmt->bindParam(':produit_id', $produit_id);
    $stmt->execute();

    // Redirection vers la page de profil avec un message de succès
    header("Location: profil.php");
    exit();
} else {
    // Redirection vers la page de profil avec un message d'erreur
    header("Location: profil.php");
    exit();
}
?>
