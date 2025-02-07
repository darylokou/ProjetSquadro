<?php

require_once 'PieceSquadro.php';
require_once 'PieceSquadroUI.php';
require_once 'PlateauSquadro.php';
require_once 'SquadroUIGenerator.php';

$plateau = new PlateauSquadro();
$html = SquadroUIGenerator::pageJouerPiece($plateau, "Blanc");
echo $html;
