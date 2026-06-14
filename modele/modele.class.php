<?php
class Modele {
    private $pdo;

    public function __construct() {
        $server = "localhost";
        $bdd    = "fc_gotham";
        $user   = "root";
        $mdp    = "";
        try {
            $this->pdo = new PDO("mysql:host=".$server.";dbname=".$bdd.";charset=utf8", $user, $mdp);
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exp) {
            // On ne montre pas le detail technique a l'utilisateur final
            throw new Exception("Connexion a la base de donnees impossible.");
        }
    }

    // === UTILISATEUR / AUTHENTIFICATION ===
    public function getUtilisateurParEmail($email) {
        $r = $this->pdo->prepare("SELECT * FROM utilisateur WHERE email = :email");
        $r->execute([':email' => $email]);
        return $r->fetch();
    }

    public function emailExiste($email) {
        $r = $this->pdo->prepare("SELECT idutilisateur FROM utilisateur WHERE email = :email");
        $r->execute([':email' => $email]);
        return $r->fetch() !== false;
    }

    public function insertUtilisateur($nom, $email, $mdpHache, $role = 'joueur') {
        $sql = "INSERT INTO utilisateur (nom, email, mdp, role) VALUES (:nom, :email, :mdp, :role)";
        $r = $this->pdo->prepare($sql);
        $r->execute([':nom'=>$nom, ':email'=>$email, ':mdp'=>$mdpHache, ':role'=>$role]);
    }

    // === JOUEURS ===
    public function selectAllJoueurs() {
        $sql = "SELECT j.*, e.nom AS equipeNom
                FROM joueur j
                LEFT JOIN equipe e ON j.idEquipe = e.idEquipe
                ORDER BY j.idJoueur;";
        $r = $this->pdo->prepare($sql); $r->execute(); return $r->fetchAll();
    }
    public function selectAllJoueursFiltre($mot) {
        $sql = "SELECT j.*, e.nom AS equipeNom
                FROM joueur j
                LEFT JOIN equipe e ON j.idEquipe = e.idEquipe
                WHERE j.nom LIKE :mot OR j.prenom LIKE :mot OR j.poste LIKE :mot OR e.nom LIKE :mot;";
        $r = $this->pdo->prepare($sql); $r->execute([":mot" => "%$mot%"]); return $r->fetchAll();
    }
    public function insertJoueur($t) {
        $r = $this->pdo->prepare("INSERT INTO joueur VALUES (NULL,:nom,:prenom,:poste,:numero,:idEquipe);");
        $r->execute($t);
    }
    public function updateJoueur($t) {
        $sql = "UPDATE joueur SET nom=:nom, prenom=:prenom, poste=:poste, numero=:numero, idEquipe=:idEquipe
                WHERE idJoueur=:idJoueur;";
        $r = $this->pdo->prepare($sql); $r->execute($t);
    }
    public function deleteJoueur($id) {
        $r = $this->pdo->prepare("DELETE FROM joueur WHERE idJoueur=:id;"); $r->execute([':id' => $id]);
    }

    // === EQUIPES ===
    public function selectAllEquipes() {
        $r = $this->pdo->prepare("SELECT * FROM equipe ORDER BY idEquipe;"); $r->execute(); return $r->fetchAll();
    }
    public function selectAllEquipesFiltre($mot) {
        $r = $this->pdo->prepare("SELECT * FROM equipe WHERE nom LIKE :mot OR categorie LIKE :mot;");
        $r->execute([":mot" => "%$mot%"]); return $r->fetchAll();
    }
    public function insertEquipe($t) {
        $r = $this->pdo->prepare("INSERT INTO equipe VALUES (NULL,:nom,:categorie);"); $r->execute($t);
    }
    public function updateEquipe($t) {
        $r = $this->pdo->prepare("UPDATE equipe SET nom=:nom, categorie=:categorie WHERE idEquipe=:idEquipe;");
        $r->execute($t);
    }
    public function deleteEquipe($id) {
        $r = $this->pdo->prepare("DELETE FROM equipe WHERE idEquipe=:id;"); $r->execute([':id' => $id]);
    }

    // === PERSONNEL ===
    public function selectAllPersonnel() {
        $r = $this->pdo->prepare("SELECT * FROM personnel ORDER BY idPersonnel;"); $r->execute(); return $r->fetchAll();
    }
    public function selectAllPersonnelFiltre($mot) {
        $r = $this->pdo->prepare("SELECT * FROM personnel WHERE nom LIKE :mot OR prenom LIKE :mot OR fonction LIKE :mot OR tel LIKE :mot;");
        $r->execute([":mot" => "%$mot%"]); return $r->fetchAll();
    }
    public function insertPersonnel($t) {
        $r = $this->pdo->prepare("INSERT INTO personnel VALUES (NULL,:nom,:prenom,:fonction,:tel);"); $r->execute($t);
    }
    public function updatePersonnel($t) {
        $r = $this->pdo->prepare("UPDATE personnel SET nom=:nom, prenom=:prenom, fonction=:fonction, tel=:tel WHERE idPersonnel=:idPersonnel;");
        $r->execute($t);
    }
    public function deletePersonnel($id) {
        $r = $this->pdo->prepare("DELETE FROM personnel WHERE idPersonnel=:id;"); $r->execute([':id' => $id]);
    }

    // === ENTRAINEMENTS ===
    public function selectAllEntrainements() {
        $sql = "SELECT en.idEntrainement, en.dateheure, en.duree, en.lieu,
                       eq.nom AS equipe, p.nom AS personnel
                FROM entrainement en
                LEFT JOIN equipe eq ON en.idEquipe = eq.idEquipe
                LEFT JOIN personnel p ON en.idPersonnel = p.idPersonnel
                ORDER BY en.dateheure;";
        $r = $this->pdo->prepare($sql); $r->execute(); return $r->fetchAll();
    }
    public function selectAllEntrainementsFiltre($mot) {
        $sql = "SELECT en.idEntrainement, en.dateheure, en.duree, en.lieu,
                       eq.nom AS equipe, p.nom AS personnel
                FROM entrainement en
                LEFT JOIN equipe eq ON en.idEquipe = eq.idEquipe
                LEFT JOIN personnel p ON en.idPersonnel = p.idPersonnel
                WHERE en.lieu LIKE :mot OR eq.nom LIKE :mot OR p.nom LIKE :mot;";
        $r = $this->pdo->prepare($sql); $r->execute([":mot" => "%$mot%"]); return $r->fetchAll();
    }
    public function insertEntrainement($t) {
        $r = $this->pdo->prepare("INSERT INTO entrainement VALUES (NULL,:dateheure,:duree,:lieu,:idEquipe,:idPersonnel);");
        $r->execute($t);
    }
    public function updateEntrainement($t) {
        $sql = "UPDATE entrainement SET dateheure=:dateheure, duree=:duree, lieu=:lieu,
                    idEquipe=:idEquipe, idPersonnel=:idPersonnel WHERE idEntrainement=:idEntrainement;";
        $r = $this->pdo->prepare($sql); $r->execute($t);
    }
    public function deleteEntrainement($id) {
        $r = $this->pdo->prepare("DELETE FROM entrainement WHERE idEntrainement=:id;"); $r->execute([':id' => $id]);
    }

    // === PRESENCES (table de liaison N-N participer) ===
    public function selectJoueursPresents($idEntrainement) {
        $sql = "SELECT j.* FROM joueur j
                JOIN participer pa ON j.idJoueur = pa.idJoueur
                WHERE pa.idEntrainement = :id ORDER BY j.nom;";
        $r = $this->pdo->prepare($sql); $r->execute([':id' => $idEntrainement]); return $r->fetchAll();
    }
    public function selectJoueursAbsents($idEntrainement) {
        $sql = "SELECT * FROM joueur
                WHERE idJoueur NOT IN (SELECT idJoueur FROM participer WHERE idEntrainement = :id)
                ORDER BY nom;";
        $r = $this->pdo->prepare($sql); $r->execute([':id' => $idEntrainement]); return $r->fetchAll();
    }
    public function addPresence($idJoueur, $idEntrainement) {
        $r = $this->pdo->prepare("INSERT IGNORE INTO participer (idJoueur, idEntrainement) VALUES (:j, :e);");
        $r->execute([':j' => $idJoueur, ':e' => $idEntrainement]);
    }
    public function removePresence($idJoueur, $idEntrainement) {
        $r = $this->pdo->prepare("DELETE FROM participer WHERE idJoueur = :j AND idEntrainement = :e;");
        $r->execute([':j' => $idJoueur, ':e' => $idEntrainement]);
    }

    // === STATISTIQUES (tableau de bord) ===
    public function compter($table) {
        $autorise = ["joueur","equipe","personnel","entrainement"];
        if (!in_array($table, $autorise)) return 0;
        $r = $this->pdo->query("SELECT COUNT(*) AS n FROM $table");
        return $r->fetch()['n'];
    }
    public function joueursParEquipe() {
        $sql = "SELECT e.nom AS equipe, COUNT(j.idJoueur) AS nb
                FROM equipe e LEFT JOIN joueur j ON j.idEquipe = e.idEquipe
                GROUP BY e.idEquipe ORDER BY nb DESC;";
        $r = $this->pdo->query($sql); return $r->fetchAll();
    }
    public function prochainsEntrainements() {
        $sql = "SELECT en.dateheure, en.lieu, eq.nom AS equipe
                FROM entrainement en LEFT JOIN equipe eq ON en.idEquipe = eq.idEquipe
                WHERE en.dateheure >= NOW() ORDER BY en.dateheure LIMIT 5;";
        $r = $this->pdo->query($sql); return $r->fetchAll();
    }

    // === SELECT WHERE (mode edition) ===
    public function selectWhere($table, $colonne, $valeur) {
        $autorise = [
            "joueur"=>"idJoueur","equipe"=>"idEquipe","personnel"=>"idPersonnel",
            "entrainement"=>"idEntrainement","utilisateur"=>"idutilisateur"
        ];
        if (!isset($autorise[$table]) || $autorise[$table] !== $colonne) {
            throw new Exception("Table/colonne non autorisee.");
        }
        $r = $this->pdo->prepare("SELECT * FROM $table WHERE $colonne = :val LIMIT 1;");
        $r->execute([":val" => $valeur]); return $r->fetch();
    }
}
?>
