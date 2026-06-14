<div class="container mt-3 p-4 bg-white rounded shadow">
  <h3>Liste des equipes</h3>
  <table class="table table-hover table-bordered">
    <thead><tr class="text-center"><th>ID</th><th>Nom</th><th>Categorie</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($lesEquipes as $uneEquipe): ?>
      <tr class="align-middle">
        <td><?= $uneEquipe['idEquipe'] ?></td>
        <td><?= htmlspecialchars($uneEquipe['nom']) ?></td>
        <td><?= htmlspecialchars($uneEquipe['categorie']) ?></td>
        <td class="text-center">
          <a href="index.php?page=2&action=edit&idEquipe=<?= $uneEquipe['idEquipe'] ?>" class="btn btn-sm btn-warning">Modifier</a>
          <a href="index.php?page=2&action=sup&idEquipe=<?= $uneEquipe['idEquipe'] ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('Supprimer cette equipe ?');">Supprimer</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
