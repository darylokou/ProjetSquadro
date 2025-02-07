<?php
if (isset($_POST['joueur'])){
 echo "Origine : page d'Accueil. Vous avez choisi de jouer avec la couleur ". $_POST['joueur'];
}
elseif (isset($_POST['move'])){
    echo "Origine : page JouerPiece. Vous avez joué la pièce ". $_POST['move'];
}
elseif (isset($_POST['action'])){
    $action = $_POST['action'];
    if($action=='ConfirmerDeplacement')
        echo "Origine : page ConfirmerMouvement. Vous avez confirmé le déplacement de la pièce (".$_POST['x'].','.$_POST['y'].')';
    elseif ($action=='AnnulerDeplacement')
        echo "Origine : page ConfirmerMouvement. Vous avez annulé le déplacement de la pièce (".$_POST['x'].','.$_POST['y'].')';
}