<div class="container mt-3 p-4 bg-white rounded shadow">
  <h3><?= isset($leMembre) ? "Modifier un membre" : "Ajouter un membre du personnel" ?></h3>
  <form method="post">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($leMembre['nom'] ?? '') ?>" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label>Prenom :</label>
        <input type="text" name="prenom" value="<?= htmlspecialchars($leMembre['prenom'] ?? '') ?>" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label>Fonction :</label>
        <input type="text" name="fonction" value="<?= htmlspecialchars($leMembre['fonction'] ?? '') ?>" class="form-control">
      </div>
      <div class="col-md-6 mb-3">
        <label>Telephone :</label>
        <input type="text" name="tel" value="<?= htmlspecialchars($leMembre['tel'] ?? '') ?>" class="form-control">
      </div>
    </div>
    <div class="text-end">
      <?php if (isset($leMembre)): ?>
        <input type="hidden" name="idPersonnel" value="<?= $leMembre['idPersonnel'] ?>">
        <button type="submit" name="Modifier" class="btn btn-warning">Modifier</button>
      <?php else: ?>
        <button type="submit" name="Valider" class="btn btn-primary">Ajouter</button>
      <?php endif; ?>
    </div>
  </form>
</div>
