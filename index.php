<?php
    require_once 'ActionSquadro.php';
    require_once 'SquadroUIGenerator.php';
    session_start();
    $plateau = new PlateauSquadro();
    $actionSquadro = new ActionSquadro($plateau);
    if(!isset($_SESSION['etat'])) {
        $_SESSION['etat'] = 'accueil';
        $plateau = new PlateauSquadro();
        $actionSquadro = new ActionSquadro($plateau);
        $_SESSION['plateau'] = $plateau;
        $_SESSION['actionSquadro'] = $actionSquadro;
    }

    switch ($_SESSION['etat']){
        case 'accueil':
            echo SquadroUIGenerator::pageAccueil();
            break;
        case 'choixPiece':
            echo SquadroUIGenerator::pageJouerPiece($_SESSION['plateau'], $_SESSION['joueur']);
            break;
        case 'ConfirmationPiece':
            echo SquadroUIGenerator::pageConfirmerMouvement($_SESSION['xPiece'], $_SESSION['yPiece']);
            break;
    }
