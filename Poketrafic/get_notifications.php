<?php
// Initialise la session si ce n'est pas déjà fait
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['nom'])) {
    // Utilisateur non connecté, retourne une réponse vide
    echo json_encode(['notifications' => []]);
    exit(); // Arrête l'exécution du script
}

// Connexion à la base de données
include_once 'config.php'; // Inclut le fichier de configuration de la base de données

// Récupère les notifications de l'utilisateur connecté
$query = "SELECT * FROM notifications WHERE nom = :nom ORDER BY date_envoi DESC";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':nom', $_SESSION['nom']);
$stmt->execute();
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Renvoie les notifications au format JSON
header('Content-Type: application/json');
echo json_encode(['notifications' => $notifications]);
?>
