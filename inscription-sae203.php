<?php
// inscription-sae203.php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include ('includes_sae203/connect_bdd.php');  
include ('includes_sae203/functions-sae203.php');     

$errors  = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Récupération et validation des champs
    $nom      = trim($_POST['nom']     ?? '');
    $prenom   = trim($_POST['prenom']  ?? '');
    $login    = trim($_POST['login']   ?? '');
    $email    = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password']     ?? '';
    $confirm  = $_POST['confirm']      ?? '';

    if ($nom === '')      $errors[] = "Le nom est requis.";
    if ($prenom === '')   $errors[] = "Le prénom est requis.";
    if ($login === '')    $errors[] = "Le login est requis.";
    if (!$email)          $errors[] = "Adresse email invalide.";
    if (strlen($password) < 8)            $errors[] = "Mot de passe trop court (>= 8 caractères).";
    if (!preg_match('/[A-Z]/', $password))$errors[] = "Le mot de passe doit contenir au moins une majuscule.";
    if ($password !== $confirm)           $errors[] = "Les mots de passe ne correspondent pas.";

    // 2. Si pas d’erreurs, on vérifie 
    if (empty($errors)) {
        $stmt = $db->prepare("
            SELECT id_utilisateur
              FROM sae_203_utilisateur
             WHERE mail_utilisateur = :email
                OR login_utilisateur = :login
            LIMIT 1
        ");
        $stmt->execute(['email' => $email, 'login' => $login]);

        if ($stmt->fetch()) {
            $errors[] = "Email ou login déjà utilisé.";
        } else {
            // 3. Insertion
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("
                INSERT INTO sae_203_utilisateur
                  (nom_utilisateur, prenom_utilisateur, login_utilisateur,
                   mail_utilisateur, password, email_token,
                   permissionadmin, role)
                VALUES
                  (:nom, :prenom, :login, :email, :pwd, 0, 'non', 'utilisateur')
            ");
            $stmt->execute([
                'nom'     => $nom,
                'prenom'  => $prenom,
                'login'   => $login,
                'email'   => $email,
                'pwd'     => $hash,
            ]);
            $userId = $db->lastInsertId();

            // 4. Envoi du mail d’activation
            $to      = $email;
            $subject = "Confirmation d'inscription";
            $link    = "https://dasilosc.tpweb.univ-rouen.fr/SAE203_site/confirmation-sae203.php?id=$userId";
            $message = "Bienvenue ! Cliquez pour activer votre compte : $link";
            $headers = "From: noreply@tpweb.univ-rouen.fr\r\n";

            if (mail($to, $subject, $message, $headers)) {
                $success = "Inscription réussie ! Vérifie ton mail pour activer ton compte.";
            } else {
                $errors[] = "Échec de l’envoi du mail d’activation.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Inscription – SAE203</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h1>Inscription</h1>

  <!-- Affichage des messages -->
  <?php foreach ($errors as $err): ?>
    <p class="error"><?= htmlspecialchars($err) ?></p>
  <?php endforeach; ?>
  <?php if ($success): ?>
    <p class="success"><?= htmlspecialchars($success) ?></p>
  <?php endif; ?>

  <!-- Formulaire -->
  <form method="POST">
    <label>Nom : 
      <input type="text" name="nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>" required>   <!-- permet de convertir des caractères spéciaux en entités HTML -->

    </label><br>

    <label>Prénom : 
      <input type="text" name="prenom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>" required>
    </label><br>

    <label>Login : 
      <input type="text" name="login" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>" required>
    </label><br>

    <label>Email : 
      <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
    </label><br>

    <label>Mot de passe : 
      <input type="password" name="password" required>
    </label><br>

    <label>Confirmation : 
      <input type="password" name="confirm" required>
    </label><br>

    <button type="submit">S'inscrire</button>
  </form>

  <p>Déjà inscrit ? <a href="connexion-sae203.php">Connexion</a></p>
</body>
</html>
