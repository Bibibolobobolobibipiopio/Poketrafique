<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
// Vérifier si la session est démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    // Vérifier si les données du formulaire sont envoyées en méthode POST
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // Vérifier si les champs requis sont présents dans le formulaire
        if (isset($_POST['nom'], $_POST['prix'], $_POST['stockage'], $_POST['description'], $_POST['categorie']) && isset($_FILES['image_principal'], $_FILES['image_secondaire'])) {
            // Récupérer les données du formulaire
            $nom = $_POST['nom'];
            $prix = $_POST['prix'];
            $stockage = $_POST['stockage'];
            $description = $_POST['description'];
            $categorie = $_POST['categorie'];

            // Booléen pour le champ "régional"
            $regional = isset($_POST['regional']) ? 1 : 0;

            // Booléen pour le champ "contrebande"
            $contrebande = 1;

            // Chemins de téléchargement pour les images
            $upload_dir_principal = $_SERVER['DOCUMENT_ROOT'] . '/image/produit/';
            $upload_dir_secondaire = $_SERVER['DOCUMENT_ROOT'] . '/image/produit_detail/';

            $image_nom = $nom . ".png";

            // Générer un nom de fichier unique pour les images
            $image_principal_nom = $image_nom ;
            $image_secondaire_nom = $image_nom ;

            // Chemins complets des fichiers images téléchargés
            $chemin_image_principal = $upload_dir_principal . $image_principal_nom;
            $chemin_image_secondaire = $upload_dir_secondaire . $image_secondaire_nom;

            // Vérifier si les fichiers sont correctement téléchargés
            if (is_uploaded_file($_FILES['image_principal']['tmp_name']) && is_uploaded_file($_FILES['image_secondaire']['tmp_name'])) {
                echo "Les fichiers ont été correctement téléchargés.";
            } else {
                echo "Erreur lors du téléchargement des fichiers.";
            }
            if (file_exists($upload_dir_principal) && file_exists($upload_dir_secondaire)) {
                echo "Les répertoires de destination existent.";
            }

            // Télécharger les images
            if (move_uploaded_file($_FILES['image_principal']['tmp_name'], $chemin_image_principal) && move_uploaded_file($_FILES['image_secondaire']['tmp_name'], $chemin_image_secondaire)) {
                // Connexion à la base de données
                try {
                    $base = new PDO('mysql:host=localhost;dbname=Poketrafic', 'root', '');
                    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    // Requête pour insérer les données dans la table produit
                    $sql = "INSERT INTO produit (nom, prix, stockage, description, regional, contrebande, categorie,image,utilisateur_id) VALUES (:nom, :prix, :stockage, :description, :regional, :contrebande, :categorie,:image,:utilisateur_id)";
                    $stmt = $base->prepare($sql);

                    // Liaison des paramètres
                    $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
                    $stmt->bindParam(':prix', $prix, PDO::PARAM_INT);
                    $stmt->bindParam(':stockage', $stockage, PDO::PARAM_INT);
                    $stmt->bindParam(':description', $description, PDO::PARAM_STR);
                    $stmt->bindParam(':regional', $regional, PDO::PARAM_INT);
                    $stmt->bindParam(':contrebande', $contrebande, PDO::PARAM_INT);
                    $stmt->bindParam(':categorie', $categorie, PDO::PARAM_STR);
                    $stmt->bindParam(':image', $image_nom, PDO::PARAM_STR);
                    $stmt->bindParam(':utilisateur_id', $_SESSION['id'], PDO::PARAM_INT);

                    // Exécution de la requête
                    $stmt->execute();

                    // Redirection vers la page produit avec un message de succès
                    header("Location: accueil.php");
                    exit();
                } catch (PDOException $e) {
                    // En cas d'erreur, afficher un message d'erreur
                    echo "Erreur de connexion à la base de données: " . $e->getMessage();
                }
            } else {
                // En cas d'échec de téléchargement des images, afficher un message d'erreur
                echo "Erreur lors du téléchargement des images.";
            }
        } else {
            // Redirection vers la page précédente avec un message d'erreur si des champs sont manquants
            $_SESSION['error_message'] = "Certains champs sont manquants";
            header("Location: {$_SERVER['HTTP_REFERER']}");
            exit();
        }
    } else {
        // Redirection vers la page précédente avec un message d'erreur si la méthode de requête est incorrecte
        $_SESSION['error_message'] = "Méthode de requête invalide";
        header("Location: {$_SERVER['HTTP_REFERER']}");
        exit();
    }
} else {
    // Redirection vers la page de connexion si l'utilisateur n'est pas connecté
    header("Location: connexion.php");
    exit();
}
?>
