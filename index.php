<?php
    require_once 'PlateauSquadro.php';
    require_once 'SquadroUIGenerator.php';
    session_start();
    if(!isset($_SESSION['etat']))
        $_SESSION['etat'] = 'accueil';

    switch ($_SESSION['etat']){
        case 'accueil':
            $_SESSION['plateau'] = new PlateauSquadro();
            $_SESSION['actionSquadro'] = new ActionSquadro($_SESSION['plateau']);

            echo SquadroUIGenerator::pageAccueil();
            break;
        case 'choixPiece':
            SquadroUIGenerator::pageJouerPiece($_SESSION['plateau'], $_SESSION['joueur']);

    }
