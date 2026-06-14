<div class="container mt-3 p-4 bg-white rounded shadow">
  <h3><?= isset($lEntrainement) ? "Modifier un entrainement" : "Planifier un entrainement" ?></h3>
  <form method="post">
    <div class="row">
      <div class="col-md-4 mb-3">
        <label>Date et heure :</label>
        <input type="datetime-local" name="dateheure"
               value="<?= isset($lEntrainement) ? str_replace(' ', 'T', htmlspecialchars($lEntrainement['dateheure'])) : '' ?>"
               class="form-control" required>
      </div>
      <div class="col-md-4 mb-3">
        <label>Duree (min) :</label>
        <input type="number" name="duree" value="<?= htmlspecialchars($lEntrainement['duree'] ?? '') ?>" class="form-control">
      </div>
      <div class="col-md-4 mb-3">
        <label>Lieu :</label>
        <input type="text" name="lieu" value="<?= htmlspecialchars($lEntrainement['lieu'] ?? '') ?>" class="form-control">
      </div>
      <div class="col-md-6 mb-3">
        <label>Equipe :</label>
        <select name="idEquipe" class="form-select">
          <option value="">-- Aucune --</option>
          <?php foreach ($lesEquipes as $uneEquipe): ?>
            <option value="<?= $uneEquipe['idEquipe'] ?>"
              <?= (isset($lEntrainement) && $lEntrainement['idEquipe'] == $uneEquipe['idEquipe']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($uneEquipe['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 mb-3">
        <label>Encadrant :</label>
        <select name="idPersonnel" class="form-select">
          <option value="">-- Aucun --</option>
          <?php foreach ($lePersonnel as $unMembre): ?>
            <option value="<?= $unMembre['idPersonnel'] ?>"
              <?= (isset($lEntrainement) && $lEntrainement['idPersonnel'] == $unMembre['idPersonnel']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($unMembre['nom'].' '.$unMembre['prenom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="text-end">
      <?php if (isset($lEntrainement)): ?>
        <input type="hidden" name="idEntrainement" value="<?= $lEntrainement['idEntrainement'] ?>">
        <button type="submit" name="Modifier" class="btn btn-warning">Modifier</button>
      <?php else: ?>
        <button type="submit" name="Valider" class="btn btn-primary">Ajouter</button>
      <?php endif; ?>
    </div>
  </form>
</div>
