<?php
require_once 'ActionSquadro.php';
require_once 'SquadroUIGenerator.php';
session_start();

if (!isset($_POST['action'])) {
    $_SESSION['etat'] = 'erreur';
} else {
    $action = $_POST['action'];

    switch ($action) {
        case 'ChoisirPiece':
            if ($_POST['etat'] != 'choixPiece') {
                $_SESSION['etat'] = 'erreur';
            } else {
                $_SESSION['etat'] = 'ConfirmationPiece';
                $_SESSION['x'] = $_POST['move'][0];
                $_SESSION['y'] = $_POST['move'][2];
            }
            break;
    }
}
header('Location: index.php');