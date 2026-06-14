<?php
if (!isset($_GET['idEntrainement'])) {
    echo "<div class='alert alert-warning'>Aucun entrainement selectionne.</div>";
    return;
}
$idE = $_GET['idEntrainement'];

if (isset($_POST['AjouterPresence']) && $_POST['idJoueur'] !== '') {
    $unControleur->addPresence($_POST['idJoueur'], $idE);
}
if (isset($_GET['action']) && $_GET['action'] === 'retirer' && isset($_GET['idJoueur'])) {
    $unControleur->removePresence($_GET['idJoueur'], $idE);
}

$lEntrainement = $unControleur->selectWhere('entrainement', 'idEntrainement', $idE);
if (!$lEntrainement) {
    echo "<div class='alert alert-warning'>Entrainement introuvable.</div>";
    return;
}
$presents = $unControleur->selectJoueursPresents($idE);
$absents  = $unControleur->selectJoueursAbsents($idE);
require_once("vue/vue_presences.php");
?>
