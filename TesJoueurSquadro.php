<?php

require_once 'JoueurSquadro.php';

/**
 * Classe de test pour JoueurSquadro.
 */
class TestJoueurSquadro
{
    /**
     * Teste la création d'un joueur.
     */
    public function testCreationJoueur()
    {
        $joueur = new JoueurSquadro("Alice", 1);
        echo "Test création joueur: ";
        echo "Nom: " . $joueur->getNomJoueur() . ", ID: " . $joueur->getId() . "\n\n";
    }

    /**
     * Teste les getters et setters de nomJoueur.
     */
    public function testGetSetNomJoueur()
    {
        $joueur = new JoueurSquadro("Bob");
        $joueur->setNomJoueur("Charlie");
        echo "Test get/set nom joueur: ";
        echo "Nom après modification: " . $joueur->getNomJoueur() . "\n\n";
    }

    /**
     * Teste les getters et setters de id.
     */
    public function testGetSetId()
    {
        $joueur = new JoueurSquadro("David", 2);
        $joueur->setId(5);
        echo "Test get/set ID: ";
        echo "ID après modification: " . $joueur->getId() . "\n\n";
    }

    /**
     * Teste la conversion en JSON.
     */
    public function testToJson()
    {
        $joueur = new JoueurSquadro("Eve", 3);
        $json = $joueur->toJson();
        echo "Test toJson: \n";
        echo "JSON généré: $json\n\n";
    }

    /**
     * Teste la création d'un joueur depuis un JSON.
     */
    public function testFromJson()
    {
        $json = '{"nomJoueur":"Frank","id":4}';
        $joueur = JoueurSquadro::fromJson($json);
        echo "Test fromJson: \n";
        echo "Nom: " . $joueur->getNomJoueur() . ", ID: " . $joueur->getId() . "\n\n";
    }
}

// Exécution des tests
$test = new TestJoueurSquadro();
$test->testCreationJoueur();
$test->testGetSetNomJoueur();
$test->testGetSetId();
$test->testToJson();
$test->testFromJson();

?>
