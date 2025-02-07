<?php
if (isset($_POST['joueur'])){
    //joueur est une chaîne de caractères transmises par les boutons Blanc et Noir
    //elle vaut 'Blanc' pour le premier et 'Noir' pour le second
 echo "Origine : page d'Accueil. Vous avez choisi de jouer avec la couleur ". $_POST['joueur'];
}
elseif (isset($_POST['move'])){
    //move est une chaine de charactère "x,y" transmise par le bouton d'une pièce jouable
    echo "Origine : page JouerPiece. Vous avez joué la pièce ". $_POST['move'];
}
elseif (isset($_POST['action'])){
    $action = $_POST['action'];
    //action est une chaîne de carctères transmise par les boutons confirmer et annuler
    //elle vaut 'ConfirmerDeplacement' pour le premier bouton et 'AnnulerDeplacement' pour le second
    //x et y sont transmises en formulaire cachée, elles contiennent les coordonnées avec lesquelles la page de confirmation est appelée
    if($action=='ConfirmerDeplacement')
        echo "Origine : page ConfirmerMouvement. Vous avez confirmé le déplacement de la pièce (".$_POST['x'].','.$_POST['y'].')';
    elseif ($action=='AnnulerDeplacement')
        echo "Origine : page ConfirmerMouvement. Vous avez annulé le déplacement de la pièce (".$_POST['x'].','.$_POST['y'].')';
}
elseif (isset($_POST['retour'])){
    echo "Retour à la page d'accueil";
}