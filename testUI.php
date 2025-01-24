<?php
require_once 'PieceSquadroUI.php';
require_once 'PieceSquadro.php'; // Si utilisé dans renderCase

// Test cases vides et neutres
echo PieceSquadroUI::renderCaseVide();
echo PieceSquadroUI::renderCaseNeutre();

// Test pièces blanches et noires
echo PieceSquadroUI::renderPieceBlanche(0, 1, true);  // Active
echo PieceSquadroUI::renderPieceBlanche(0, 1, false); // Désactivée
echo PieceSquadroUI::renderPieceNoire(2, 3, true);    // Active
echo PieceSquadroUI::renderPieceNoire(2, 3, false);   // Désactivée

// Test rendu général avec un objet PieceSquadro
$pieceBlanche = PieceSquadro::initBlancEst(); // Méthode statique pour créer une pièce blanche
$pieceNoire = PieceSquadro::initNoirNord();
$pieceVide = PieceSquadro::initVide();
$pieceNeutre = PieceSquadro::initNeutre();

echo PieceSquadroUI::renderCase($pieceBlanche, 0, 0, true);
echo PieceSquadroUI::renderCase($pieceNoire, 1, 1, false);
echo PieceSquadroUI::renderCase($pieceVide, 2, 2, false);
echo PieceSquadroUI::renderCase($pieceNeutre, 3, 3, false);