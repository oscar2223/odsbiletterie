<?php
require_once 'includes_sae203/connect_bdd.php';
require_once 'includes_sae203/functions-sae203.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion-sae203.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Annulation d'une réservation
if (isset($_POST['annuler_id'])) {
    $id_billet = (int) $_POST['annuler_id'];
    // Récupérer le billet pour obtenir l'événement
    $stmt = $db->prepare("SELECT evenement_id FROM sae_203_billet WHERE id_billet = ? AND utilisateur_id = ?");
    $stmt->execute([$id_billet, $user_id]);
    $billet = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($billet) {
        // Supprimer le billet
        $db->prepare("DELETE FROM sae_203_billet WHERE id_billet = ?")->execute([$id_billet]);
        // Décrémenter places_reservees
        $db->prepare("UPDATE sae_203_evenement SET places_reservees = places_reservees - 1 WHERE id_evenement = ?")
           ->execute([$billet['evenement_id']]);
    }
}

// Récupérer les réservations de l'utilisateur
$stmt = $db->prepare(
    "SELECT b.id_billet, e.nom_evenement, e.date, e.heure, e.lieu, e.type_event
     FROM sae_203_billet b
     JOIN sae_203_evenement e ON b.evenement_id = e.id_evenement
     WHERE b.utilisateur_id = ?
     ORDER BY e.date, e.heure"
);
$stmt->execute([$user_id]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Mes réservations</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h1>Mes réservations</h1>

  <?php if (empty($reservations)): ?>
    <p>Vous n'avez aucune réservation.</p>
  <?php else: ?>
    <table border="1">
      <tr>
        <th>Événement</th><th>Date</th><th>Heure</th><th>Lieu</th><th>Type</th><th>Action</th>
        </tr>
      <?php foreach ($reservations as $r): ?>
        <tr>
          <td><?= htmlspecialchars($r['nom_evenement']) ?></td>
          <td><?= $r['date'] ?></td>
          <td><?= $r['heure'] ?></td>
          <td><?= htmlspecialchars($r['lieu']) ?></td>
          <td><?= htmlspecialchars($r['type_event']) ?></td>
          <td>
            <form method="POST" onsubmit="return confirm('Annuler cette réservation ?');">
              <input type="hidden" name="annuler_id" value="<?= $r['id_billet'] ?>">
              <button type="submit">Annuler</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  <?php endif; ?>

  <p><a href="reservations-sae203.php">Faire une réservation</a></p>
  <a href="deconnexion-sae203.php">Déconnexion</a>

</body>
</html>

