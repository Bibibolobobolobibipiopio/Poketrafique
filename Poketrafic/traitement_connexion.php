<?php
session_start();

// Connexion à la base de données avec PDO
$base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');

// Récupération des données du formulaire
$nom = $_POST['nom'];
$mot_de_passe = $_POST['mot_de_passe']; // Ne pas hacher le mot de passe ici, car vous devez le comparer avec celui stocké dans la base de données

try {
    // Requête préparée pour vérifier les informations d'identification dans la base de données
    $requete = "SELECT * FROM inscription WHERE nom = :nom";
    $statement = $base->prepare($requete);
    $statement->bindParam(':nom', $nom);
    $statement->execute();
    
    // Récupération de la première ligne de résultat
    $resultat = $statement->fetch(PDO::FETCH_ASSOC);
    
    if ($resultat) {
        // Vérification du mot de passe haché
        if (password_verify($mot_de_passe, $resultat['mot_de_passe'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['nom'] = $nom;

            $_SESSION['id'] = $resultat['id'];

            

            header('Location: accueil.php');// redirige vers la page de confirmation
            exit();
        } else {
            header('Location: connexion.html?erreur=Mot de passe ou Nom d\'utilisateur incorrect');// redirige vers la page de confirmation
            exit();;
        }
    } else {
        header('Location: connexion.html?erreur=Mot de passe ou Nom d\'utilisateur incorrect');// redirige vers la page de confirmation
            exit();
    }
} catch(PDOException $e) {
    // Gestion des erreurs de connexion
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
}
?>

