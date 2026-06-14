<?php
session_start();
$message = "";
try {
    require_once("controleur/controleur.class.php");
    $unControleur = new Controleur();

    if (isset($_POST['SInscrire'])) {
        $nom    = trim($_POST['nom']);
        $email  = trim($_POST['email']);
        $mdp    = $_POST['mdp'];
        $mdp2   = $_POST['mdp2'];

        if ($nom === '' || $email === '' || $mdp === '') {
            $message = "<div class='alert alert-danger'>Tous les champs sont obligatoires.</div>";
        } else if (strlen($mdp) < 6) {
            $message = "<div class='alert alert-danger'>Le mot de passe doit faire au moins 6 caracteres.</div>";
        } else if ($mdp !== $mdp2) {
            $message = "<div class='alert alert-danger'>Les deux mots de passe ne correspondent pas.</div>";
        } else if ($unControleur->emailExiste($email)) {
            $message = "<div class='alert alert-danger'>Cet email est deja utilise.</div>";
        } else {
            $unControleur->inscrire($nom, $email, $mdp);
            $message = "<div class='alert alert-success'>Compte cree ! Vous pouvez maintenant vous connecter.</div>";
        }
    }
} catch (Exception $e) {
    $message = "<div class='alert alert-danger'>Service indisponible.</div>";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription - FC Gotham</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height:100vh; background:linear-gradient(135deg,#14213D,#1f2d52);">
<div class="card shadow-lg p-4" style="width:380px; border-radius:16px;">
  <h3 class="text-center mb-3" style="color:#14213D;">FC Gotham - Inscription joueur</h3>
  <?php echo $message; ?>
  <form method="post">
    <input type="text" name="nom" class="form-control mb-3" placeholder="Nom complet" required>
    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
    <input type="password" name="mdp" class="form-control mb-3" placeholder="Mot de passe (6 caracteres min.)" required>
    <input type="password" name="mdp2" class="form-control mb-3" placeholder="Confirmer le mot de passe" required>
    <button type="submit" name="SInscrire" class="btn w-100 text-white mb-2" style="background:#14213D;">Creer mon compte</button>
  </form>
  <a href="connexion.php" class="text-center d-block">Deja un compte ? Se connecter</a>
</div>
</body>
</html>
