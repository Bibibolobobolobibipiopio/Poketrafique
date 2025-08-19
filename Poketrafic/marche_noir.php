<?php

session_start();

if ($_SESSION['marche_noir']) {
    $_SESSION['marche_noir']=FALSE;

}else{
    $_SESSION['marche_noir']=TRUE;
}


header("Location: accueil.php");
exit();
?>