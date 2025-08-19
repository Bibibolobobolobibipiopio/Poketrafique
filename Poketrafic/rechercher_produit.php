<?php
// Requête pour rechercher les noms de produits correspondant à la saisie de l'utilisateur
if(isset($_POST["query"])){
    // Informations de connexion à la base de données
    $serveur = "localhost";
    $utilisateur = "root";
    $mot_de_passe = "";
    $base_de_donnees = "Poketrafic";

    try {
        // Connexion à la base de données
        $pdo = new PDO("mysql:host=$serveur;dbname=$base_de_donnees", $utilisateur, $mot_de_passe);
        // Configuration de PDO pour générer des exceptions en cas d'erreur
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        // En cas d'erreur de connexion, afficher le message d'erreur
        die("Échec de la connexion : " . $e->getMessage());
    }

    $output = '';
    $query = "%{$_POST['query']}%";
    $statement = $pdo->prepare("SELECT nom FROM produit WHERE nom LIKE ?");
    $statement->execute([$query]);
    $result = $statement->fetchAll(PDO::FETCH_COLUMN);
    if($result){
        foreach($result as $row){
            $output .= '<li>'.$row.'</li>';
        }
    }else{
        $output .= '<li>Aucun résultat trouvé</li>';
    }
    echo $output;
}
?>
