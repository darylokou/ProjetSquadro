<?php
require_once 'PlateauSquadro.php';
require_once 'SquadroUIGenerator.php';
session_start();
$plateau = null;
$joueur = '';
if(isset($_SESSION['joueur']) && isset($_SESSION['plateau'])){
    $plateau = $_SESSION['plateau'];
    $joueur = $_SESSION['joueur'];
}

switch ($_SESSION['etat']){
    case 'accueil':
        $_SESSION['etat'] = 'choixPiece';
        header('HTTP/1.1 303 See Other');
        header('Location: index.php');
        break;
}