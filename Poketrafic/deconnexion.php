<?php
session_start();

// Détruisez la session pour déconnecter l'utilisateur
session_destroy();

// Redirigez l'utilisateur vers une page d'accueil ou une autre page après la déconnexion
header("Location: accueil.php");
exit();
?>
