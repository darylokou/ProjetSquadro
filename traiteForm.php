<?php
require_once 'ActionSquadro.php';
require_once 'SquadroUIGenerator.php';
session_start();

switch ($_POST['action']){
    case 'ChoisirPiece':
        $_SESSION['joueur'] = $_POST['joueur'];
        $_SESSION['etat'] = 'choixPiece';
        break;
    case 'ConfirmerChoix':
        $_SESSION['etat'] = 'ConfirmationPiece';
        $_SESSION['xPiece'] = $_POST['x'];
        $_SESSION['yPiece'] = $_POST['y'];
        break;

}
header('HTTP/1.1 303 See Other');
header('Location: index.php');