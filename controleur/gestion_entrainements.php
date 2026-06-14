<h3>Gestion des Entrainements</h3>
<?php
$msg = "";
if (isset($_POST['Valider']) || isset($_POST['Modifier'])) {
    if (trim($_POST['dateheure']) === '') {
        $msg = "<div class='alert alert-danger'>La date et l'heure sont obligatoires.</div>";
    } else {
        $t = [
            ':dateheure'=>$_POST['dateheure'], ':duree'=>($_POST['duree'] !== '' ? $_POST['duree'] : null),
            ':lieu'=>$_POST['lieu'],
            ':idEquipe'=>($_POST['idEquipe'] !== '' ? $_POST['idEquipe'] : null),
            ':idPersonnel'=>($_POST['idPersonnel'] !== '' ? $_POST['idPersonnel'] : null)
        ];
        if (isset($_POST['Valider'])) {
            $unControleur->insertEntrainement($t);
            $msg = "<div class='alert alert-success'>Entrainement planifie.</div>";
        } else {
            $t[':idEntrainement'] = $_POST['idEntrainement'];
            $unControleur->updateEntrainement($t);
            $msg = "<div class='alert alert-success'>Entrainement modifie.</div>";
        }
    }
}
if (isset($_GET['action']) && isset($_GET['idEntrainement'])) {
    switch ($_GET['action']) {
        case "sup":  $unControleur->deleteEntrainement($_GET['idEntrainement']);
                     $msg = "<div class='alert alert-success'>Entrainement supprime.</div>"; break;
        case "edit": $lEntrainement = $unControleur->selectWhere("entrainement", "idEntrainement", $_GET['idEntrainement']); break;
    }
}
$lesEquipes  = $unControleur->selectAllEquipes();
$lePersonnel = $unControleur->selectAllPersonnel();
if (isset($_GET['filtre']) && $_GET['filtre'] != "") {
    $lesEntrainements = $unControleur->selectAllEntrainementsFiltre($_GET['filtre']);
} else {
    $lesEntrainements = $unControleur->selectAllEntrainements();
}
echo $msg;
require_once("vue/vue_insert_entrainement.php");
?>
<form method="get" class="d-flex mb-3">
    <input type="hidden" name="page" value="4">
    <input type="text" name="filtre" placeholder="Rechercher un entrainement..."
           class="form-control me-2" value="<?= htmlspecialchars($_GET['filtre'] ?? '') ?>">
    <button type="submit" class="btn btn-outline-primary">Rechercher</button>
</form>
<?php require_once("vue/vue_select_entrainements.php"); ?>
