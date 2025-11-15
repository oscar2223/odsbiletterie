<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
include('includes_sae203/connect_bdd.php');

$evenements = $db->query(
    "SELECT * FROM sae_203_evenement ORDER BY date, heure"
)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Liste des événements</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <h1>Événements disponibles</h1>

  <?php if (empty($evenements)): ?>
    <p>Aucun événement disponible pour le moment.</p>
  <?php else: ?>
    <table border="1">
      <thead>
        <tr>
          <th>Nom</th>
          <th>Date</th>
          <th>Heure</th>
          <th>Lieu</th>
          <th>Places disponibles</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($evenements as $e): ?>
        <tr>
          <td><?= htmlspecialchars($e['nom_evenement']) ?></td>
          <td><?= $e['date'] ?></td>
          <td><?= $e['heure'] ?></td>
          <td><?= htmlspecialchars($e['lieu']) ?></td>
          <td><?= $e['places_total'] - $e['places_reservees'] ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php endif; ?>

  <p><a href="index.php">Retour à l'accueil</a></p>
</body>
</html>
