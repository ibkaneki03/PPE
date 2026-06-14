<div class="container mt-3 p-4 bg-white rounded shadow">
  <h3><?= isset($leJoueur) ? "Modifier un joueur" : "Ajouter un joueur" ?></h3>
  <form method="post">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($leJoueur['nom'] ?? '') ?>" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label>Prenom :</label>
        <input type="text" name="prenom" value="<?= htmlspecialchars($leJoueur['prenom'] ?? '') ?>" class="form-control" required>
      </div>
      <div class="col-md-4 mb-3">
        <label>Poste :</label>
        <input type="text" name="poste" value="<?= htmlspecialchars($leJoueur['poste'] ?? '') ?>" class="form-control">
      </div>
      <div class="col-md-4 mb-3">
        <label>Numero :</label>
        <input type="number" name="numero" value="<?= htmlspecialchars($leJoueur['numero'] ?? '') ?>" class="form-control">
      </div>
      <div class="col-md-4 mb-3">
        <label>Equipe :</label>
        <select name="idEquipe" class="form-select">
          <option value="">-- Aucune --</option>
          <?php foreach ($lesEquipes as $uneEquipe): ?>
            <option value="<?= $uneEquipe['idEquipe'] ?>"
              <?= (isset($leJoueur) && $leJoueur['idEquipe'] == $uneEquipe['idEquipe']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($uneEquipe['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="text-end">
      <?php if (isset($leJoueur)): ?>
        <input type="hidden" name="idJoueur" value="<?= $leJoueur['idJoueur'] ?>">
        <button type="submit" name="Modifier" class="btn btn-warning">Modifier</button>
      <?php else: ?>
        <button type="submit" name="Valider" class="btn btn-primary">Ajouter</button>
      <?php endif; ?>
    </div>
  </form>
</div>
