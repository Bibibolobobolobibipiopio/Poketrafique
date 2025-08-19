<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['marche_noir']) || $_SESSION['marche_noir'] === null) {
    $_SESSION['marche_noir'] = false;
}
// Vérifiez si la variable de session 'logged_in' est définie et évaluée à true
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    // L'utilisateur est connecté on n'affiche pas les liens "Inscription" et "Connexion"
    $display = 'none';
} else {
    // L'utilisateur n'est pas connecté on affiche les liens "Inscription" et "Connexion"
    $display = 'block';
}

// On détermine le fichier CSS à utiliser en fonction de la valeur de $_SESSION['marche_noir']
$style_css = $_SESSION['marche_noir'] ? 'style_marche_noir.css' : 'style_accueil.css';

// Informations de connexion à la base de données
$serveur = "localhost"; // Adresse du serveur MySQL
$utilisateur = "root"; // Nom d'utilisateur MySQL
$mot_de_passe = ""; // Mot de passe MySQL
$base_de_donnees = "Poketrafic"; // Nom de la base de données MySQL

try {
    // Connexion à la base de données
    $pdo = new PDO("mysql:host=$serveur;dbname=$base_de_donnees", $utilisateur, $mot_de_passe);
    // Configuration de PDO pour générer des exceptions en cas d'erreur
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // En cas d'erreur de connexion, afficher le message d'erreur
    die("Échec de la connexion : " . $e->getMessage());
}

// Récupérer la catégorie sélectionnée depuis les données soumises par le formulaire
$categorie = isset($_GET['categorie']) ? $_GET['categorie'] : '0';

// Construire la requête SQL pour récupérer les produits en fonction de la catégorie sélectionnée
if ($_SESSION['marche_noir']) {
    $contrebande_condition = 'TRUE';
} else {
    $contrebande_condition = 'FALSE';
}

if ($categorie === '0') {
    // Si la catégorie sélectionnée est "Toutes les catégories", récupérer tous les produits
    $query = "SELECT * FROM produit WHERE contrebande = $contrebande_condition ORDER BY date_ajout DESC LIMIT 5";
} else {
    // Sinon, récupérer les produits de la catégorie sélectionnée
    $query = "SELECT * FROM produit WHERE categorie = :categorie AND contrebande = $contrebande_condition ORDER BY date_ajout DESC LIMIT 5";
}

// Préparer et exécuter la requête SQL
$stmt = $pdo->prepare($query);
if ($categorie !== '0') {
    $stmt->bindParam(':categorie', $categorie);
}
$stmt->execute();

// Récupérer les résultats de la requête
$resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accueil</title>
    
    <link rel="stylesheet" href="<?php echo $style_css; ?>">
</head>
<body>
    <header>
        <!-- Logo et barre de recherche -->
        <a href="accueil.php">
            <img src="<?php echo $_SESSION['marche_noir'] ? 'image/menu/ro.png' : 'image/menu/logo.png'; ?>" alt="logo du site" width="150" height="50">
        </a>
        
        
        <!-- Formulaire de recherche -->
        <form action="produit.php" method="GET" style="background-color: <?php echo $_SESSION['marche_noir'] ? 'black' : ''; ?>;">
            <input type="text" name="nom" placeholder="Rechercher par nom" style="background-color: <?php echo $_SESSION['marche_noir'] ? 'black; color: white;' : ''; ?>">
            <button type="submit" style="background-color: <?php echo $_SESSION['marche_noir'] ? 'black;' : ''; ?>"><img src="image/menu/loupe.png" alt="loupe" width="20" height="20"></button>
        </form>

        
        <!-- Liens "Inscription" et "Connexion" -->
        <a href="inscription.html" style="display: <?php echo $display; ?>">
            <img src="image/menu/red.png" alt="s'identifier" width="40" height="40">
            <p class="legende">S'inscrire</p>
        </a>

        <a href="connexion.html" style="position:relative; top:22px; left:-100px; display: <?php echo $display; ?>;">
            <p class="legende">/S'identifier</p>
        </a>

        <?php
        if (isset($_SESSION['nom'])) {
            echo '<a href="profil.php">';
            echo '<img src="image/menu/red.png" width="40" height="40" alt="S\'inscrire">';
            echo '</a>';
            echo '<h2 style="font-family: Liberation Serif, sans-serif; color: ' . ($_SESSION['marche_noir'] ? 'rgb(218, 65, 54);' : 'black') . '">' . $_SESSION['nom'] . '</h2>';
        }
        ?>

        <!-- Panier -->
        <a href="panier.php">
            <img src="image/menu/panier.png" alt="panier" width="80" height="80">
        </a>
    </header>
    <div id="notifications"></div>

    <div class="categories">
        <div class="tout">
            <form action="accueil.php">
                <select name="categorie">
                    <option value="0">Filtrer</option>
                    <option value="0">Tous</option>
                    <option value="Pierre">Pierre</option>
                    <option value="Utilitaire">Utilitaire</option>
                    <option value="Médicaments">Médicaments</option>
                    <option value="Objets de combat">Objets de combat</option>
                    <option value="Fossile">Fossile</option>
                    <option value="Balls">Balls</option>
                </select>
            </form>
        </div>

        <nav class="produits_phares">
            <ul>
                <li><a href="#meilleures_ventes">Meilleures ventes</a></li>
                <li><a href="#nouveautes">Nouveautés</a></li>
                <li><a href="#produits_regionaux">Produits régionaux</a></li>
                <li><a href="marche_noir.php"><?php echo $_SESSION['marche_noir'] ? 'Marché' : 'Marché noir'; ?></a></li>
                <?php if ($_SESSION['marche_noir']) { ?>
            <li><a href="vente.php">Vendre</a></li>
        <?php } ?>


            </ul>
        </nav>
    </div>
    <?php
    // Exécuter la requête SQL pour récupérer les meilleures ventes
    $query_meilleures_ventes = "SELECT * FROM produit WHERE contrebande = $contrebande_condition AND (unlimited = TRUE OR date_limite >= NOW())";

if ($categorie !== '0') {
    // Ajouter une clause AND pour filtrer par catégorie si une catégorie est sélectionnée
    $query_meilleures_ventes .= " AND categorie = :categorie";
}
$query_meilleures_ventes .= " ORDER BY nombre_achat DESC LIMIT 5";

// Préparer et exécuter la requête
$stmt_meilleures_ventes = $pdo->prepare($query_meilleures_ventes);
if ($categorie !== '0') {
    $stmt_meilleures_ventes->bindParam(':categorie', $categorie);
}
$stmt_meilleures_ventes->execute();
// Récupérer les résultats
$result_meilleures_ventes = $stmt_meilleures_ventes->fetchAll(PDO::FETCH_ASSOC);

?>
<!-- Afficher les meilleures ventes -->
<section id="meilleures_ventes">
    <h2>Meilleures ventes</h2>
    <div class="images_ventes">
    <?php foreach ($result_meilleures_ventes as $row) : ?>
        <a href="produit.php?id=<?php echo urlencode($row['id']); ?>">
                <img src="<?php echo "image/produit/" .$row['image']; ?>" alt="<?php echo $row['id']; ?>">
            </a>
<?php endforeach; ?>



    </div>
</section>

<?php
// Exécuter la requête SQL pour récupérer les nouveautés
$query_nouveautes = "SELECT * FROM produit WHERE contrebande = $contrebande_condition AND (unlimited = TRUE OR date_limite >= NOW())";
if ($categorie !== '0') {
    // Ajouter une clause AND pour filtrer par catégorie si une catégorie est sélectionnée
    $query_nouveautes .= " AND categorie = :categorie";
}
$query_nouveautes .= " ORDER BY date_ajout DESC LIMIT 5";

// Préparer et exécuter la requête
$stmt_nouveautes = $pdo->prepare($query_nouveautes);
if ($categorie !== '0') {
    $stmt_nouveautes->bindParam(':categorie', $categorie);
}
$stmt_nouveautes->execute();
// Récupérer les résultats
$result_nouveautes = $stmt_nouveautes->fetchAll(PDO::FETCH_ASSOC);

?>
<!-- Afficher les nouveautés -->
<section id="nouveautes">
    <h2>Nouveautés</h2>
    <div class="images_nouveautes">
        <?php foreach ($result_nouveautes as $row) : ?>
            <a href="produit.php?id=<?php echo urlencode($row['id']); ?>">
            <img src="<?php echo "image/produit/" . $row['image']; ?>" alt="<?php echo $row['id']; ?>">

            </a>
        <?php endforeach; ?>
    </div>
</section>


<?php
// Exécuter la requête SQL pour récupérer les produits régionaux
$query_produits_regionaux = "SELECT * FROM produit WHERE contrebande = $contrebande_condition AND (unlimited = TRUE OR date_limite >= NOW())";

// Si une catégorie est sélectionnée, ajouter une clause WHERE pour filtrer par catégorie
if ($categorie !== '0') {
    $query_produits_regionaux .= " AND categorie = :categorie";
}

// Ajouter la condition pour les produits régionaux et terminer la requête
$query_produits_regionaux .= " AND regional = 1 ORDER BY date_ajout DESC LIMIT 5";

// Préparer et exécuter la requête
$stmt_produits_regionaux = $pdo->prepare($query_produits_regionaux);
if ($categorie !== '0') {
    $stmt_produits_regionaux->bindParam(':categorie', $categorie);
}
$stmt_produits_regionaux->execute();

// Récupérer les résultats
$result_produits_regionaux = $stmt_produits_regionaux->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Afficher les produits régionaux -->
<section id="produits_regionaux">
    <h2>Produits régionaux</h2>
    <div class="images_region">
        <?php foreach ($result_produits_regionaux as $row) : ?>
            <a href="produit.php?id=<?php echo urlencode($row['id']); ?>">
                <img src="<?php echo "image/produit/" .$row['image']; ?>" alt="<?php echo $row['id']; ?>">
            </a>
        <?php endforeach; ?>
    </div>
</section>

<?php
// Exécuter la requête SQL pour récupérer les produits régionaux
$query_produits_disponibles = "SELECT * FROM produit WHERE contrebande = $contrebande_condition AND (unlimited = TRUE OR date_limite >= NOW())";

// Si une catégorie est sélectionnée, ajouter une clause AND pour filtrer par catégorie
if ($categorie !== '0') {
    $query_produits_disponibles .= " AND categorie = :categorie";
}


// Préparer et exécuter la requête
$stmt_produits_disponibles = $pdo->prepare($query_produits_disponibles);
if ($categorie !== '0') {
    $stmt_produits_disponibles->bindParam(':categorie', $categorie);
}
$stmt_produits_disponibles->execute();

// Récupérer les résultats
$result_produits_disponibles = $stmt_produits_disponibles->fetchAll(PDO::FETCH_ASSOC);
?>
<section id="produits_regionaux">
    <h2>Produits disponibles</h2>
    <div class="images_disponible">
        <?php foreach ($result_produits_disponibles as $row) : ?>
            <a href="produit.php?id=<?php echo urlencode($row['id']); ?>">
                <img src="<?php echo "image/produit/" .$row['image']; ?>" alt="<?php echo $row['id']; ?>">
            </a>
        <?php endforeach; ?>
    </div>
</section>




<script>
    document.addEventListener("DOMContentLoaded", function() {
        var selectElement = document.querySelector('select[name="categorie"]');

        selectElement.addEventListener('change', function() {
            this.form.submit(); // Soumettre automatiquement le formulaire
        });
    });
</script>


</body>
</html>