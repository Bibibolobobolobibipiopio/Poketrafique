<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

use Gregwar\Captcha\CaptchaBuilder;
require_once 'vendor/autoload.php';


// Créez une instance de SimpleCaptcha
$captcha = new Gregwar\Captcha\CaptchaBuilder;
$captcha->build();

// Stockez le texte CAPTCHA dans la session
$_SESSION['captcha'] = $captcha->getPhrase();

// Définir l'en-tête de contenu pour l'image générée
header('Content-type: image/jpeg');

// Générer et afficher l'image captcha
$captcha->output();
?>
