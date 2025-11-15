<?php

require_once __DIR__ . '/../includes_sae203/connect_bdd.php';
require_once __DIR__ . '/../includes_sae203/functions-sae203.php';

// Récupération de tous les événements
$stmt = $db->prepare('
    SELECT *
      FROM sae_203_evenement
  ORDER BY id_evenement ASC
');
$stmt->execute();
$evenements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Administration – Liste des événements</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <h1>Administration – Liste des événements</h1>
  <nav>
    <a href="index.php">Retour à l’accueil admin</a>
    <a href="/SAE203_site/ADMIN/ajouter-sae203.php">+ Ajouter un événement</a>

  </nav>
  <table border="1" cellpadding="5" cellspacing="0">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Date</th>
        <th>Heure</th>
        <th>Lieu</th>
        <th>Type</th>
        <th>Places dispo.</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($evenements as $e): ?>
      <tr>
        <td><?= $e['id_evenement'] ?></td>
        <td><?= htmlspecialchars($e['nom_evenement'], ENT_QUOTES) ?></td>
        <td><?= $e['date'] ?></td>
        <td><?= $e['heure'] ?></td>
        <td><?= htmlspecialchars($e['lieu'], ENT_QUOTES) ?></td>
        <td><?= htmlspecialchars($e['type_event'], ENT_QUOTES) ?></td>
        <td><?= $e['places_total'] - $e['places_reservees'] ?></td>
        <td>
          <a href="modifier-sae203.php?id=<?= $e['id_evenement'] ?>">Modifier</a> |
          <a href="supprimer-sae203.php?id=<?= $e['id_evenement'] ?>"
             onclick="return confirm('Voulez-vous vraiment supprimer cet événement ?');">
            Supprimer
          </a>
        </td>
      </tr>
      <?php endforeach; ?>
      
    </tbody>
  </table>

<a href="../deconnexion-sae203.php">Déconnexion</a>
</body>
</html>
