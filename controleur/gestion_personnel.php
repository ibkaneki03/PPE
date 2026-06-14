<h3>Gestion du Personnel</h3>
<?php
$msg = "";
if (isset($_POST['Valider']) || isset($_POST['Modifier'])) {
    if (trim($_POST['nom']) === '' || trim($_POST['prenom']) === '') {
        $msg = "<div class='alert alert-danger'>Le nom et le prenom sont obligatoires.</div>";
    } else if (isset($_POST['Valider'])) {
        $unControleur->insertPersonnel([':nom'=>$_POST['nom'], ':prenom'=>$_POST['prenom'], ':fonction'=>$_POST['fonction'], ':tel'=>$_POST['tel']]);
        $msg = "<div class='alert alert-success'>Membre ajoute.</div>";
    } else {
        $unControleur->updatePersonnel([':idPersonnel'=>$_POST['idPersonnel'], ':nom'=>$_POST['nom'], ':prenom'=>$_POST['prenom'], ':fonction'=>$_POST['fonction'], ':tel'=>$_POST['tel']]);
        $msg = "<div class='alert alert-success'>Membre modifie.</div>";
    }
}
if (isset($_GET['action']) && isset($_GET['idPersonnel'])) {
    switch ($_GET['action']) {
        case "sup":  $unControleur->deletePersonnel($_GET['idPersonnel']);
                     $msg = "<div class='alert alert-success'>Membre supprime.</div>"; break;
        case "edit": $leMembre = $unControleur->selectWhere("personnel", "idPersonnel", $_GET['idPersonnel']); break;
    }
}
if (isset($_GET['filtre']) && $_GET['filtre'] != "") {
    $lePersonnel = $unControleur->selectAllPersonnelFiltre($_GET['filtre']);
} else {
    $lePersonnel = $unControleur->selectAllPersonnel();
}
echo $msg;
require_once("vue/vue_insert_personnel.php");
?>
<form method="get" class="d-flex mb-3">
    <input type="hidden" name="page" value="3">
    <input type="text" name="filtre" placeholder="Rechercher un membre..."
           class="form-control me-2" value="<?= htmlspecialchars($_GET['filtre'] ?? '') ?>">
    <button type="submit" class="btn btn-outline-primary">Rechercher</button>
</form>
<?php require_once("vue/vue_select_personnel.php"); ?>
