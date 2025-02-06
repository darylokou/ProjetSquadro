<?php
require_once 'PlateauSquadro.php';
require_once 'PieceSquadro.php';
require_once 'SquadroUIGenerator.php';
require_once 'ActionSquadro.php';

session_start(); // Démarrage de la session pour gérer l'état du jeu

/**
 * Vérifie et traite le déplacement d'une pièce sur le plateau de jeu Squadro.
 *
 * Ce script reçoit les coordonnées d'une pièce via une requête POST,
 * vérifie si le déplacement est possible, effectue le mouvement et met à jour la session.
 * Si un joueur gagne, il est redirigé vers la page de fin de jeu.
 *
 * @package Squadro
 */

// Vérification de la présence des coordonnées envoyées via POST
if (!isset($_POST['x']) || !isset($_POST['y'])) {
    die("Erreur : coordonnées non définies.");
}

$x = intval($_POST['x']);
$y = intval($_POST['y']);

// Vérification de l'existence du plateau en session
if (!isset($_SESSION['plateau'])) {
    die("Erreur : Plateau de jeu non trouvé en session.");
}

// Récupération du plateau depuis la session
$plateau = $_SESSION['plateau'];
$actionSquadro = new ActionSquadro($plateau); // Création d'une instance de gestion des actions

/**
 * Vérifie si la pièce sélectionnée peut être jouée.
 *
 * @param int $x Coordonnée X de la pièce.
 * @param int $y Coordonnée Y de la pièce.
 * @return bool Retourne true si la pièce peut être jouée, sinon false.
 */
if (!$actionSquadro->estJouablePiece($x, $y)) {
    die("Erreur : cette pièce ne peut pas être jouée.");
}

/**
 * Effectue le déplacement de la pièce sélectionnée.
 *
 * @param int $x Coordonnée X de la pièce.
 * @param int $y Coordonnée Y de la pièce.
 * @return bool Retourne true si le déplacement a été effectué, sinon false.
 */
//$actionReussie = $actionSquadro->jouePiece($x, $y);

if (!$actionReussie) {
    die("Erreur : Impossible de déplacer la pièce.");
}

// Sauvegarde du plateau mis à jour dans la session
$_SESSION['plateau'] = $plateau;

/**
 * Vérifie si un joueur a remporté la partie après le déplacement.
 *
 * @param int $couleur La couleur du joueur (BLANC ou NOIR).
 * @return bool Retourne true si le joueur a gagné, sinon false.
 */
if ($actionSquadro->remporteVictoire(PieceSquadro::BLANC)) {
    $_SESSION['gagnant'] = "Blanc";
    header("Location: finDeJeu.php");
    exit();
} elseif ($actionSquadro->remporteVictoire(PieceSquadro::NOIR)) {
    $_SESSION['gagnant'] = "Noir";
    header("Location: finDeJeu.php");
    exit();
}

// Redirection vers la page du jeu après le mouvement réussi
header("Location: index.php");
$_SESSION['etat'] = 'choixPiece';
exit();
