<h3>Gestion des Joueurs</h3>
<?php
$msg = "";
if (isset($_POST['Valider']) || isset($_POST['Modifier'])) {
    if (trim($_POST['nom']) === '' || trim($_POST['prenom']) === '') {
        $msg = "<div class='alert alert-danger'>Le nom et le prenom sont obligatoires.</div>";
    } else {
        $t = [
            ':nom'=>$_POST['nom'], ':prenom'=>$_POST['prenom'], ':poste'=>$_POST['poste'],
            ':numero'=>($_POST['numero'] !== '' ? $_POST['numero'] : null),
            ':idEquipe'=>($_POST['idEquipe'] !== '' ? $_POST['idEquipe'] : null)
        ];
        if (isset($_POST['Valider'])) {
            $unControleur->insertJoueur($t);
            $msg = "<div class='alert alert-success'>Joueur ajoute avec succes.</div>";
        } else {
            $t[':idJoueur'] = $_POST['idJoueur'];
            $unControleur->updateJoueur($t);
            $msg = "<div class='alert alert-success'>Joueur modifie avec succes.</div>";
        }
    }
}
if (isset($_GET['action']) && isset($_GET['idJoueur'])) {
    switch ($_GET['action']) {
        case "sup":  $unControleur->deleteJoueur($_GET['idJoueur']);
                     $msg = "<div class='alert alert-success'>Joueur supprime.</div>"; break;
        case "edit": $leJoueur = $unControleur->selectWhere("joueur", "idJoueur", $_GET['idJoueur']); break;
    }
}
$lesEquipes = $unControleur->selectAllEquipes();
if (isset($_GET['filtre']) && $_GET['filtre'] != "") {
    $lesJoueurs = $unControleur->selectAllJoueursFiltre($_GET['filtre']);
} else {
    $lesJoueurs = $unControleur->selectAllJoueurs();
}
echo $msg;
require_once("vue/vue_insert_joueur.php");
?>
<form method="get" class="d-flex mb-3">
    <input type="hidden" name="page" value="1">
    <input type="text" name="filtre" placeholder="Rechercher un joueur..."
           class="form-control me-2" value="<?= htmlspecialchars($_GET['filtre'] ?? '') ?>">
    <button type="submit" class="btn btn-outline-primary">Rechercher</button>
</form>
<?php require_once("vue/vue_select_joueurs.php"); ?>
