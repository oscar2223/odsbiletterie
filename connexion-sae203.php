<?php
require_once 'includes_sae203/connect_bdd.php';  
require_once 'includes_sae203/functions-sae203.php';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $db->prepare("SELECT id_utilisateur, password, role, email_token FROM sae_203_utilisateur WHERE mail_utilisateur = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $errors[] = "Utilisateur introuvable";
    } elseif (!$user['email_token']) {
        $errors[] = "Compte non activé. Veuillez confirmer votre email.";
    } elseif (!password_verify($password, $user['password'])) {
        $errors[] = "Mot de passe incorrect";
    } else {
        $_SESSION['user_id'] = $user['id_utilisateur'];
        $_SESSION['role'] = $user['role'];
        header("Location:reservations-sae203.php");
        exit;
    }
}
?>

<?php foreach ($errors as $e): ?>
  <p class='error'><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h1>Connexion</h1>

<form method="POST">
  <label>Email : <input type="email" name="email" required></label><br>
  <label>Mot de passe : <input type="password" name="password" required></label><br>
  <button type="submit">Se connecter</button>
  <p>Pas encore de compte ? <a href="inscription-sae203.php">Créer un compte</a></p>
</form>
</body>
</html>

