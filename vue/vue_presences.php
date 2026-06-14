<a href="index.php?page=4" class="btn btn-sm btn-secondary mb-3">&laquo; Retour aux entrainements</a>
<div class="container p-4 bg-white rounded shadow">
  <h3>Presences a l'entrainement</h3>
  <p class="text-muted">
    <?= htmlspecialchars($lEntrainement['dateheure']) ?> -
    <?= htmlspecialchars($lEntrainement['lieu']) ?>
  </p>

  <div class="row">
    <div class="col-md-7">
      <h5>Joueurs presents (<?= count($presents) ?>)</h5>
      <table class="table table-sm table-bordered">
        <thead><tr><th>Nom</th><th>Prenom</th><th>Poste</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($presents as $j): ?>
          <tr>
            <td><?= htmlspecialchars($j['nom']) ?></td>
            <td><?= htmlspecialchars($j['prenom']) ?></td>
            <td><?= htmlspecialchars($j['poste']) ?></td>
            <td><a class="btn btn-sm btn-danger"
                   href="index.php?page=5&idEntrainement=<?= $lEntrainement['idEntrainement'] ?>&action=retirer&idJoueur=<?= $j['idJoueur'] ?>">Retirer</a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (count($presents) === 0): ?>
          <tr><td colspan="4" class="text-muted">Aucun joueur present.</td></tr>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="col-md-5">
      <h5>Ajouter un joueur</h5>
      <form method="post" action="index.php?page=5&idEntrainement=<?= $lEntrainement['idEntrainement'] ?>">
        <select name="idJoueur" class="form-select mb-2">
          <?php foreach ($absents as $j): ?>
            <option value="<?= $j['idJoueur'] ?>"><?= htmlspecialchars($j['nom'].' '.$j['prenom']) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" name="AjouterPresence" class="btn btn-primary w-100"
          <?= count($absents) === 0 ? 'disabled' : '' ?>>Marquer present</button>
      </form>
    </div>
  </div>
</div>
