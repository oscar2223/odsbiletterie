<?php
// ADMIN/modifier-sae203.php

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Chargement de la BDD et des fonctions
require_once __DIR__ . '/../includes_sae203/connect_bdd.php';
require_once __DIR__ . '/../includes_sae203/functions-sae203.php';

// 1. Récupération de l'ID
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// 2. Récupérer tel événement 
$stmt = $db->prepare("
    SELECT id_evenement, nom_evenement, lieu, date, heure, places_total, type_event
      FROM sae_203_evenement
     WHERE id_evenement = ?
");
$stmt->execute([$id]);
$e = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$e) {
    exit('Événement introuvable');
}

// 3. Si formulaire soumis, on met à jour
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom_event    = trim($_POST['nom_evenement']);
    $lieu         = trim($_POST['lieu']);
    $date         = $_POST['date'];
    $heure        = $_POST['heure'];
    $places_total = (int) $_POST['places_total'];
    $type_event   = trim($_POST['type_event']);

    // Requête pour mettre a jour tels evenement
    $sql = "
        UPDATE sae_203_evenement SET
          nom_evenement = :nom,
          lieu          = :lieu,
          date          = :date,
          heure         = :heure,
          nb_place      = :nb_place,
          places_total  = :places_total,
          type_event    = :type_event
        WHERE id_evenement = :id
    ";
    $update = $db->prepare($sql);
    $update->execute([
        'nom'          => $nom_event,
        'lieu'         => $lieu,
        'date'         => $date,
        'heure'        => $heure,
        'nb_place'     => $places_total,     // on fait nb_place = places_total
        'places_total' => $places_total,
        'type_event'   => $type_event,
        'id'           => $id,
    ]);

    // Redirection vers la liste dans le dossier ADMIN
    header('Location: list-sae203.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier un événement</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <h1>Modifier l'événement</h1>
  <form method="post">
    <label>Nom de l'événement :<br>
      <input type="text" name="nom_evenement" 
             value="<?= htmlspecialchars($e['nom_evenement']) ?>" required>
    </label><br><br>

    <label>Lieu :<br>
      <input type="text" name="lieu" 
             value="<?= htmlspecialchars($e['lieu']) ?>" required>
    </label><br><br>

    <label>Date :<br>
      <input type="date" name="date" 
             value="<?= htmlspecialchars($e['date']) ?>" required>
    </label><br><br>

    <label>Heure :<br>
      <input type="time" name="heure" 
             value="<?= htmlspecialchars($e['heure']) ?>" required>
    </label><br><br>

    <label>Places totales :<br>
      <input type="number" name="places_total" min="1" 
             value="<?= htmlspecialchars($e['places_total']) ?>" required>
    </label><br><br>

    <label>Type d'événement :<br>
      <input type="text" name="type_event" 
             value="<?= htmlspecialchars($e['type_event']) ?>" required>
    </label><br><br>

    <button type="submit">Enregistrer</button>
  </form>
</body>
</html>
