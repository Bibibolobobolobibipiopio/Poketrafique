<?php

function MailValide($email) {
    $x = '/^[\w\.-]+@[a-zA-Z\d\.-]+\.[a-zA-Z]{2,}$/';
    if (preg_match($x, $email)) {
        return true; 
    } else {
        return false; 
    }
}

$base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');// co  à la base de donné

// Récupération des données du formulaire
$nom = $_POST['nom'];
$email = $_POST['email'];
$date = $_POST['date_de_naissance'];
$mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT); //on masque le mot de passe



if (!preg_match('/^[a-z0-9-]+$/i', $nom)) {// vérifie si les caractére du nom son bon
    header('Location: inscription.html');
    exit();
}
if (!MailValide($email)) {
    header('Location: inscription.html');
    exit();
}



$in = $base->prepare('INSERT INTO inscription (nom, email, mot_de_passe,date_de_naissance) VALUES (?, ?, ?, ?)');// on inseret les données dans la base données
$in->execute(array($nom, $email, $mot_de_passe,$date));


header('Location: accueil.php');// redirige vers la page de confirmation
exit();
?>
