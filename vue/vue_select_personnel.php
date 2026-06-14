<div class="container mt-3 p-4 bg-white rounded shadow">
  <h3>Liste du personnel</h3>
  <table class="table table-hover table-bordered">
    <thead><tr class="text-center"><th>ID</th><th>Nom</th><th>Prenom</th><th>Fonction</th><th>Telephone</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($lePersonnel as $unMembre): ?>
      <tr class="align-middle">
        <td><?= $unMembre['idPersonnel'] ?></td>
        <td><?= htmlspecialchars($unMembre['nom']) ?></td>
        <td><?= htmlspecialchars($unMembre['prenom']) ?></td>
        <td><?= htmlspecialchars($unMembre['fonction']) ?></td>
        <td><?= htmlspecialchars($unMembre['tel']) ?></td>
        <td class="text-center">
          <a href="index.php?page=3&action=edit&idPersonnel=<?= $unMembre['idPersonnel'] ?>" class="btn btn-sm btn-warning">Modifier</a>
          <a href="index.php?page=3&action=sup&idPersonnel=<?= $unMembre['idPersonnel'] ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('Supprimer ce membre ?');">Supprimer</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
