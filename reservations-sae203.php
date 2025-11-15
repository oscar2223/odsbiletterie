<?php
session_start();
require_once 'includes_sae203/connect_bdd.php';

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion-sae203.php');
    exit;
}

$success = '';
$errors = [];

// Si une réservation est demandée
if (isset($_GET['reserver'])) {
    $id_event = (int) $_GET['reserver'];

    // Vérifier l'existence et les places
    $stmt = $db->prepare("SELECT places_total, places_reservees, nom_evenement FROM sae_203_evenement WHERE id_evenement = ?");
    $stmt->execute([$id_event]);
    $event = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$event) {
        $errors[] = "Événement introuvable.";
    } elseif ($event['places_reservees'] >= $event['places_total']) {
        $errors[] = "Plus de places disponibles.";
    } else {
        // Insertion dans la table des billets
        $stmt = $db->prepare("INSERT INTO sae_203_billet (utilisateur_id, evenement_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $id_event]);
        // Incrémenter places_reservees
        $db->prepare("UPDATE sae_203_evenement SET places_reservees = places_reservees + 1 WHERE id_evenement = ?")
           ->execute([$id_event]);
       $success = "Réservation confirmée pour : {$event['nom_evenement']}";
    }
}

// Liste des événements pour proposer la réservation
$evenements = $db->query("SELECT id_evenement, nom_evenement, date, heure, lieu, places_total, places_reservees FROM sae_203_evenement ORDER BY date, heure")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Réserver un événement</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h1>Réserver un événement</h1>

  <?php foreach ($errors as $e): ?>
    <p class="error"><?= htmlspecialchars($e) ?></p>
  <?php endforeach; ?>
  <?php if ($success): ?>
  <p class="success"><?= htmlspecialchars($success) ?></p>
<?php endif; ?>

  <table border="1">
    <tr>
      <th>Nom</th><th>Date</th><th>Heure</th><th>Lieu</th><th>Places dispo.</th><th>Action</th>
    </tr>
    <?php foreach ($evenements as $e): ?>
      <tr>
        <td><?= htmlspecialchars($e['nom_evenement']) ?></td>
        <td><?= $e['date'] ?></td>
        <td><?= $e['heure'] ?></td>
        <td><?= htmlspecialchars($e['lieu']) ?></td>
        <td><?= $e['places_total'] - $e['places_reservees'] ?></td>
        <td>
          <?php if ($e['places_reservees'] < $e['places_total']): ?>
            <a href="?reserver=<?= $e['id_evenement'] ?>" onclick="return confirm('Confirmer la réservation ?')">Réserver</a>
          <?php else: ?>
            Complet
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>

  <p><a href="mes-reservations-sae203.php">Voir mes réservations</a></p>
</body>
</html>
