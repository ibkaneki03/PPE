<div class="container mt-3 p-4 bg-white rounded shadow">
  <h3>Liste des joueurs</h3>
  <table class="table table-hover table-bordered">
    <thead><tr class="text-center">
      <th>ID</th><th>Nom</th><th>Prenom</th><th>Poste</th><th>Numero</th><th>Equipe</th><th>Actions</th>
    </tr></thead>
    <tbody>
    <?php foreach ($lesJoueurs as $unJoueur): ?>
      <tr class="align-middle">
        <td><?= $unJoueur['idJoueur'] ?></td>
        <td><?= htmlspecialchars($unJoueur['nom']) ?></td>
        <td><?= htmlspecialchars($unJoueur['prenom']) ?></td>
        <td><?= htmlspecialchars($unJoueur['poste']) ?></td>
        <td><?= htmlspecialchars($unJoueur['numero']) ?></td>
        <td><?= htmlspecialchars($unJoueur['equipeNom'] ?? '-') ?></td>
        <td class="text-center">
          <a href="index.php?page=1&action=edit&idJoueur=<?= $unJoueur['idJoueur'] ?>" class="btn btn-sm btn-warning">Modifier</a>
          <a href="index.php?page=1&action=sup&idJoueur=<?= $unJoueur['idJoueur'] ?>" class="btn btn-sm btn-danger"
             onclick="return confirm('Supprimer ce joueur ?');">Supprimer</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
