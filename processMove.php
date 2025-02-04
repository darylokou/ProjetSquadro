<?php
require_once 'PlateauSquadro.php';
require_once 'PieceSquadro.php';
require_once 'SquadroUIGenerator.php';

session_start(); // Démarrage de la session pour gérer l'état du jeu

// Vérifier si les coordonnées ont été envoyées
if (!isset($_POST['x']) || !isset($_POST['y'])) {
    die("Erreur : coordonnées non définies.");
}

$x = intval($_POST['x']);
$y = intval($_POST['y']);

// Vérifier si le plateau existe dans la session
if (!isset($_SESSION['plateau'])) {
    die("Erreur : Plateau de jeu non trouvé en session.");
}

// Récupérer le plateau depuis la session
$plateau = $_SESSION['plateau'];

// Récupérer la pièce sélectionnée
$piece = $plateau->getPiece($x, $y);
if (!$piece || $piece->getCouleur() == PieceSquadro::VIDE) {
    die("Erreur : aucune pièce valide à cette position.");
}

// Déplacer la pièce selon les règles du jeu
$plateau->deplacerPiece($x, $y);

// Sauvegarder les modifications du plateau dans la session
$_SESSION['plateau'] = $plateau;

// Vérifier si la partie est terminée
if ($plateau->partieTerminee()) {
    // Rediriger vers la page de fin de jeu
    header("Location: finDeJeu.php");
    exit();
}

// Rediriger vers la page du jeu après le mouvement
header("Location: jeu.php");
exit();
