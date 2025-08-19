<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
function MailValide($email) {
    $x = '/^[\w\.-]+@[a-zA-Z\d\.-]+\.[a-zA-Z]{2,}$/';
    if (preg_match($x, $email)) {
        return true; 
    } else {
        return false; 
    }
}

$base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', ''); // connexion à la base de données

// Récupération des données du formulaire
$nom = $_POST['nom'];
$email = $_POST['email'];
$date = $_POST['date_de_naissance'];
$mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);

// Validation des données
if (!preg_match('/^[a-z0-9-]+$/i', $nom)) { // vérifie si les caractères du nom sont bons
    header('Location: profil.php');
    exit();
}
if (!MailValide($email)) {
    header('Location: profil.php');
    exit();
}

// Mise à jour des informations dans la base de données
$in = $base->prepare('UPDATE inscription SET email = :email, mot_de_passe = :mot_de_passe, date_de_naissance = :date_de_naissance, nom = :nouveau_nom WHERE nom = :ancien_nom');
$in->execute(array(
    ':email' => $email,
    ':mot_de_passe' => $mot_de_passe,
    ':date_de_naissance' => $date,
    ':nouveau_nom' => $nom,
    ':ancien_nom' => $_SESSION['nom']
));
$_SESSION['nom'] = $nom;

header('Location: accueil.php'); // redirige vers la page d'accueil
exit();


?>
