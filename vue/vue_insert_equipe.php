<div class="container mt-3 p-4 bg-white rounded shadow">
  <h3><?= isset($lEquipe) ? "Modifier une equipe" : "Ajouter une equipe" ?></h3>
  <form method="post">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label>Nom :</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($lEquipe['nom'] ?? '') ?>" class="form-control" required>
      </div>
      <div class="col-md-6 mb-3">
        <label>Categorie :</label>
        <input type="text" name="categorie" value="<?= htmlspecialchars($lEquipe['categorie'] ?? '') ?>" class="form-control">
      </div>
    </div>
    <div class="text-end">
      <?php if (isset($lEquipe)): ?>
        <input type="hidden" name="idEquipe" value="<?= $lEquipe['idEquipe'] ?>">
        <button type="submit" name="Modifier" class="btn btn-warning">Modifier</button>
      <?php else: ?>
        <button type="submit" name="Valider" class="btn btn-primary">Ajouter</button>
      <?php endif; ?>
    </div>
  </form>
</div>
