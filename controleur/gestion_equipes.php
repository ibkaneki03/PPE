<h3>Gestion des Equipes</h3>
<?php
$msg = "";
if (isset($_POST['Valider']) || isset($_POST['Modifier'])) {
    if (trim($_POST['nom']) === '') {
        $msg = "<div class='alert alert-danger'>Le nom de l'equipe est obligatoire.</div>";
    } else if (isset($_POST['Valider'])) {
        $unControleur->insertEquipe([':nom'=>$_POST['nom'], ':categorie'=>$_POST['categorie']]);
        $msg = "<div class='alert alert-success'>Equipe ajoutee.</div>";
    } else {
        $unControleur->updateEquipe([':idEquipe'=>$_POST['idEquipe'], ':nom'=>$_POST['nom'], ':categorie'=>$_POST['categorie']]);
        $msg = "<div class='alert alert-success'>Equipe modifiee.</div>";
    }
}
if (isset($_GET['action']) && isset($_GET['idEquipe'])) {
    switch ($_GET['action']) {
        case "sup":  $unControleur->deleteEquipe($_GET['idEquipe']);
                     $msg = "<div class='alert alert-success'>Equipe supprimee.</div>"; break;
        case "edit": $lEquipe = $unControleur->selectWhere("equipe", "idEquipe", $_GET['idEquipe']); break;
    }
}
if (isset($_GET['filtre']) && $_GET['filtre'] != "") {
    $lesEquipes = $unControleur->selectAllEquipesFiltre($_GET['filtre']);
} else {
    $lesEquipes = $unControleur->selectAllEquipes();
}
echo $msg;
require_once("vue/vue_insert_equipe.php");
?>
<form method="get" class="d-flex mb-3">
    <input type="hidden" name="page" value="2">
    <input type="text" name="filtre" placeholder="Rechercher une equipe..."
           class="form-control me-2" value="<?= htmlspecialchars($_GET['filtre'] ?? '') ?>">
    <button type="submit" class="btn btn-outline-primary">Rechercher</button>
</form>
<?php require_once("vue/vue_select_equipes.php"); ?>
