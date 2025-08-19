<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot_de_passe_oublié</title>
    <link rel="stylesheet" href="style_connexion.css">
</head>
<body>
    <h2>Réinitialisation du mot de passe</h2>
    <!-- Ajout d'un élément pour afficher le message d'erreur -->
    <div id="messageErreur" class="erreur"></div>
    <form action="traitement_Mot_de_passe_oublié.php" method="POST" onsubmit="return validerFormulaire()">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required><br>
        <label for="date_de_naissance">Date de naissance :</label>
        <input type="date" id="date_de_naissance" name="date_de_naissance" required><br>
        <label for="mot_de_passe">Nouveau Mot de passe :</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required><br>
        <img src="captcha_images.php" alt="Captcha"><br>
        <label for="captcha">Captcha :</label>
        <input type="text" id="captcha" name="captcha" required><br>
        <!-- Ajout de l'image captcha directement dans la balise img -->
        <input type="submit" value="Envoyer">
    </form>

    <script>
        // Récupération de la variable erreur si elle est définie dans l'URL
        const params = new URLSearchParams(window.location.search);
        const erreur = params.get('erreur');
        
        // Affichage du message d'erreur s'il est défini
        if (erreur) {
            document.getElementById('messageErreur').textContent = erreur;
        }
    </script>
</body>
</html>
