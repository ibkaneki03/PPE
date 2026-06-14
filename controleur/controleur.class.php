<?php
require_once("modele/modele.class.php");

class Controleur {
    private $unModele;

    public function __construct() {
        $this->unModele = new Modele();
    }

    // --- Authentification (verification du mot de passe hache avec password_verify) ---
    public function verifConnexion($email, $mdp) {
        $user = $this->unModele->getUtilisateurParEmail($email);
        if ($user && password_verify($mdp, $user['mdp'])) {
            return $user;
        }
        return null;
    }

    // --- Inscription d'un joueur (mot de passe hache avec password_hash) ---
    public function emailExiste($email) {
        return $this->unModele->emailExiste($email);
    }
    public function inscrire($nom, $email, $mdp) {
        $hache = password_hash($mdp, PASSWORD_DEFAULT);
        $this->unModele->insertUtilisateur($nom, $email, $hache, 'joueur');
    }

    // --- Joueurs ---
    public function selectAllJoueurs()            { return $this->unModele->selectAllJoueurs(); }
    public function selectAllJoueursFiltre($mot)  { return $this->unModele->selectAllJoueursFiltre($mot); }
    public function insertJoueur($tab)            { $this->unModele->insertJoueur($tab); }
    public function updateJoueur($tab)            { $this->unModele->updateJoueur($tab); }
    public function deleteJoueur($id)             { $this->unModele->deleteJoueur($id); }

    // --- Equipes ---
    public function selectAllEquipes()            { return $this->unModele->selectAllEquipes(); }
    public function selectAllEquipesFiltre($mot)  { return $this->unModele->selectAllEquipesFiltre($mot); }
    public function insertEquipe($tab)            { $this->unModele->insertEquipe($tab); }
    public function updateEquipe($tab)            { $this->unModele->updateEquipe($tab); }
    public function deleteEquipe($id)             { $this->unModele->deleteEquipe($id); }

    // --- Personnel ---
    public function selectAllPersonnel()          { return $this->unModele->selectAllPersonnel(); }
    public function selectAllPersonnelFiltre($m)  { return $this->unModele->selectAllPersonnelFiltre($m); }
    public function insertPersonnel($tab)         { $this->unModele->insertPersonnel($tab); }
    public function updatePersonnel($tab)         { $this->unModele->updatePersonnel($tab); }
    public function deletePersonnel($id)          { $this->unModele->deletePersonnel($id); }

    // --- Entrainements ---
    public function selectAllEntrainements()          { return $this->unModele->selectAllEntrainements(); }
    public function selectAllEntrainementsFiltre($m)  { return $this->unModele->selectAllEntrainementsFiltre($m); }
    public function insertEntrainement($tab)          { $this->unModele->insertEntrainement($tab); }
    public function updateEntrainement($tab)          { $this->unModele->updateEntrainement($tab); }
    public function deleteEntrainement($id)           { $this->unModele->deleteEntrainement($id); }

    // --- Presences (N-N) ---
    public function selectJoueursPresents($id)        { return $this->unModele->selectJoueursPresents($id); }
    public function selectJoueursAbsents($id)         { return $this->unModele->selectJoueursAbsents($id); }
    public function addPresence($idJ, $idE)           { $this->unModele->addPresence($idJ, $idE); }
    public function removePresence($idJ, $idE)        { $this->unModele->removePresence($idJ, $idE); }

    // --- Statistiques ---
    public function compter($table)             { return $this->unModele->compter($table); }
    public function joueursParEquipe()          { return $this->unModele->joueursParEquipe(); }
    public function prochainsEntrainements()    { return $this->unModele->prochainsEntrainements(); }

    // --- Edition ---
    public function selectWhere($table, $colonne, $valeur) {
        return $this->unModele->selectWhere($table, $colonne, $valeur);
    }
}
?>
