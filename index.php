<?php
session_start();
require_once("controleur/controleur.class.php");

if (!isset($_SESSION['email'])) {
    header("Location: connexion.php");
    exit;
}
$role = $_SESSION['role'] ?? 'joueur';
$peutModifier = in_array($role, ['admin', 'entraineur']); // joueur = lecture seule
?>
<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="UTF-8">
    <title>FC Gotham</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./css/style.css?v=<?php echo time(); ?>">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-dark shadow-sm" style="background:#14213D;">
      <div class="container-fluid">
        <a class="navbar-brand fw-bold" style="color:#E0A82E;" href="index.php">FC GOTHAM</a>
        <div class="navbar-nav me-auto">
          <a class="nav-link" href="index.php">Accueil</a>
          <?php if ($peutModifier): ?>
            <a class="nav-link" href="index.php?page=1">Joueurs</a>
            <a class="nav-link" href="index.php?page=2">Equipes</a>
            <?php if ($role === 'admin'): ?>
              <a class="nav-link" href="index.php?page=3">Personnel</a>
            <?php endif; ?>
            <a class="nav-link" href="index.php?page=4">Entrainements</a>
          <?php endif; ?>
        </div>
        <span class="navbar-text text-white me-3">
          <?= htmlspecialchars($_SESSION['nom']) ?> (<?= htmlspecialchars($role) ?>)
        </span>
        <a class="nav-link fw-semibold" style="color:#E0A82E;" href="deconnexion.php">Deconnexion</a>
      </div>
    </nav>
  <main class="container py-4">
    <?php
    try {
        $unControleur = new Controleur();
        if (isset($_GET['page'])) {
            // Les pages de gestion sont reservees a l'admin et a l'entraineur
            if (!$peutModifier) {
                echo "<div class='alert alert-danger'>Acces reserve a l'equipe encadrante.</div>";
            } else {
                switch ($_GET['page']) {
                    case 1: include("controleur/gestion_joueurs.php"); break;
                    case 2: include("controleur/gestion_equipes.php"); break;
                    case 3:
                        if ($role === 'admin') { include("controleur/gestion_personnel.php"); }
                        else { echo "<div class='alert alert-danger'>Acces reserve a l'administrateur.</div>"; }
                        break;
                    case 4: include("controleur/gestion_entrainements.php"); break;
                    case 5: include("controleur/gestion_presences.php"); break;
                    default: include("controleur/erreur.php");
                }
            }
        } else {
            include("controleur/home.php");
        }
    } catch (Exception $e) {
        echo "<div class='alert alert-danger'>Une erreur est survenue : ".htmlspecialchars($e->getMessage())."</div>";
    }
    ?>
  </main>
  <footer class="text-center text-muted py-3">
    &copy; <?php echo date("Y"); ?> - FC Gotham - Projet BTS SIO
  </footer>
  </body>
</html>
