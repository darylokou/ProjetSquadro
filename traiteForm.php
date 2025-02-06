<?php
require_once 'ActionSquadro.php';
require_once 'SquadroUIGenerator.php';
session_start();

switch ($_POST['action']){
    case 'ChoisirPiece':
        $_SESSION['joueur'] = $_POST['joueur'];
        $_SESSION['etat'] = 'choixPiece';
        header('HTTP/1.1 303 See Other');
        header('Location: index.php');
        break;
}