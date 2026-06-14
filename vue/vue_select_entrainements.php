<div class="container mt-3 p-4 bg-white rounded shadow">
  <h3>Liste des entrainements</h3>
  <table class="table table-hover table-bordered">
    <thead><tr class="text-center">
      <th>ID</th><th>Date / heure</th><th>Duree</th><th>Lieu</th><th>Equipe</th><th>Encadrant</th><th>Actions</th>
    </tr></thead>
    <tbody>
    <?php foreach ($lesEntrainements as $unEntrainement): ?>
      <tr class="align-middle">
        <td><?= $unEntrainement['idEntrainement'] ?></td>
        <td><?= htmlspecialchars($unEntrainement['dateheure']) ?></td>
        <td><?= htmlspecialchars($unEntrainement['duree']) ?> min</td>
        <td><?= htmlspecialchars($unEntrainement['lieu']) ?></td>
        <td><?= htmlspecialchars($unEntrainement['equipe'] ?? '-') ?></td>
        <td><?= htmlspecialchars($unEntrainement['personnel'] ?? '-') ?></td>
        <td class="text-center">
          <a href="index.php?page=5&idEntrainement=<?= $unEntrainement['idEntrainement'] ?>" class="btn btn-sm btn-info">Presences</a>
          <a href="index.php?page=4&action=edit&idEntrainement=<?= $unEntrainement['idEntrainement'] ?>" class="btn btn-sm btn-warning">Modifier</a>
          <a href="index.php?page=4&action=sup&idEntrainement=<?= $unEntrainement['idEntrainement'] ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('Supprimer cet entrainement ?');">Supprimer</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
