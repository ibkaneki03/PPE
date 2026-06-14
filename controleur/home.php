<?php
if (!$peutModifier) {
    // ===== ESPACE JOUEUR (lecture seule) =====
    $lesJoueurs = $unControleur->selectAllJoueurs();
    $prochains  = $unControleur->prochainsEntrainements();
    ?>
    <h3 class="mb-3">Bienvenue, <?= htmlspecialchars($_SESSION['nom']) ?></h3>
    <p class="text-muted">Voici l'effectif du club et les prochains entrainements.</p>
    <div class="row g-3">
      <div class="col-md-7"><div class="card shadow"><div class="card-body">
        <h5>Effectif</h5>
        <table class="table table-sm table-hover">
          <thead><tr><th>Nom</th><th>Prenom</th><th>Poste</th><th>Numero</th><th>Equipe</th></tr></thead>
          <tbody>
          <?php foreach ($lesJoueurs as $j): ?>
            <tr>
              <td><?= htmlspecialchars($j['nom']) ?></td>
              <td><?= htmlspecialchars($j['prenom']) ?></td>
              <td><?= htmlspecialchars($j['poste']) ?></td>
              <td><?= htmlspecialchars($j['numero']) ?></td>
              <td><?= htmlspecialchars($j['equipeNom'] ?? '-') ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div></div></div>
      <div class="col-md-5"><div class="card shadow"><div class="card-body">
        <h5>Prochains entrainements</h5>
        <?php if (count($prochains) === 0): ?>
          <p class="text-muted">Aucun entrainement a venir.</p>
        <?php else: ?>
          <ul class="list-group">
          <?php foreach ($prochains as $p): ?>
            <li class="list-group-item d-flex justify-content-between">
              <span><?= htmlspecialchars($p['dateheure']) ?> - <?= htmlspecialchars($p['lieu']) ?></span>
              <span class="badge bg-secondary"><?= htmlspecialchars($p['equipe'] ?? '-') ?></span>
            </li>
          <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div></div></div>
    </div>
    <?php
    return;
}
// ===== TABLEAU DE BORD ENCADRANT =====
$nbJoueurs       = $unControleur->compter('joueur');
$nbEquipes       = $unControleur->compter('equipe');
$nbPersonnel     = $unControleur->compter('personnel');
$nbEntrainements = $unControleur->compter('entrainement');
$parEquipe       = $unControleur->joueursParEquipe();
$prochains       = $unControleur->prochainsEntrainements();
?>
<h3 class="mb-4">Tableau de bord</h3>
<div class="row g-3 mb-4">
  <div class="col-md-3"><div class="card text-white shadow" style="background:#14213D;"><div class="card-body text-center">
    <div class="display-6"><?= $nbJoueurs ?></div><div>Joueurs</div></div></div></div>
  <div class="col-md-3"><div class="card text-white shadow" style="background:#1f2d52;"><div class="card-body text-center">
    <div class="display-6"><?= $nbEquipes ?></div><div>Equipes</div></div></div></div>
  <div class="col-md-3"><div class="card text-white shadow" style="background:#2a3a66;"><div class="card-body text-center">
    <div class="display-6"><?= $nbPersonnel ?></div><div>Personnel</div></div></div></div>
  <div class="col-md-3"><div class="card text-dark shadow" style="background:#E0A82E;"><div class="card-body text-center">
    <div class="display-6"><?= $nbEntrainements ?></div><div>Entrainements</div></div></div></div>
</div>
<div class="row g-3">
  <div class="col-md-6"><div class="card shadow"><div class="card-body">
    <h5>Joueurs par equipe</h5>
    <table class="table table-sm">
      <thead><tr><th>Equipe</th><th>Nb joueurs</th></tr></thead>
      <tbody>
      <?php foreach ($parEquipe as $ligne): ?>
        <tr><td><?= htmlspecialchars($ligne['equipe']) ?></td><td><?= $ligne['nb'] ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div></div></div>
  <div class="col-md-6"><div class="card shadow"><div class="card-body">
    <h5>Prochains entrainements</h5>
    <?php if (count($prochains) === 0): ?>
      <p class="text-muted">Aucun entrainement a venir.</p>
    <?php else: ?>
      <ul class="list-group">
      <?php foreach ($prochains as $p): ?>
        <li class="list-group-item d-flex justify-content-between">
          <span><?= htmlspecialchars($p['dateheure']) ?> - <?= htmlspecialchars($p['lieu']) ?></span>
          <span class="badge bg-secondary"><?= htmlspecialchars($p['equipe'] ?? '-') ?></span>
        </li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div></div></div>
</div>
