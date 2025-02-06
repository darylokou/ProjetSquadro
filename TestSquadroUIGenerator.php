<?php

require_once 'PieceSquadro.php';
require_once 'PieceSquadroUI.php';
require_once 'PlateauSquadro.php';
require_once 'SquadroUIGenerator.php'; // Inclusion de la classe d'en-tête et de pied de page

// Exemple d'utilisation de la classe SquadroUIGenerator
$plateau = new PlateauSquadro();
$html = ' ';
//$html = SquadroUIGenerator::pageJouerPiece($plateau, "Blanc");
//$html = SquadroUIGenerator::entete("Plateau de jeu");
//$html .= SquadroUIGenerator::plateauDeJeu($plateau);
//$html .= SquadroUIGenerator::pied();
//$html = SquadroUIGenerator::pageAccueil();
//$html = SquadroUIGenerator::pageFinDeJeu($plateau,"Les Blancs ont gagné");
$html .= SquadroUIGenerator::pageJouerPiece($plateau,'Blanc');
echo $html;


