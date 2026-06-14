<?php
session_start();
$message = "";
try {
    require_once("controleur/controleur.class.php");
    $unControleur = new Controleur();

    if (isset($_POST['SeConnecter'])) {
        $unUser = $unControleur->verifConnexion($_POST['email'], $_POST['mdp']);
        if ($unUser != null) {
            $_SESSION['email']         = $unUser['email'];
            $_SESSION['nom']           = $unUser['nom'];
            $_SESSION['idutilisateur'] = $unUser['idutilisateur'];
            $_SESSION['role']          = $unUser['role'];
            header("Location: index.php");
            exit;
        } else {
            $message = "<div class='alert alert-danger'>Email ou mot de passe incorrect</div>";
        }
    }
} catch (Exception $e) {
    $message = "<div class='alert alert-danger'>Service indisponible : ".htmlspecialchars($e->getMessage())."</div>";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion - FC Gotham</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh; background:linear-gradient(135deg,#14213D,#1f2d52);">
<div class="card shadow-lg p-4" style="width:360px; border-radius:16px;">
  <h3 class="text-center mb-3" style="color:#14213D;">FC Gotham - Connexion</h3>
  <?php echo $message; ?>
  <form method="post">
    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
    <input type="password" name="mdp" class="form-control mb-3" placeholder="Mot de passe" required>
    <button type="submit" name="SeConnecter" class="btn w-100 text-white" style="background:#14213D;">Se connecter</button>
  </form>
  <a href="inscription.php" class="text-center d-block mt-2">Joueur ? Creer un compte</a>
</div>
</body>
</html>
