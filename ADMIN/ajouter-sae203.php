<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../includes_sae203/connect_bdd.php';
require_once __DIR__ . '/../includes_sae203/functions-sae203.php';


// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Récupération et assainissement des champs
    $nom_event    = htmlspecialchars(trim($_POST['nom_evenement']), ENT_QUOTES);
    $lieu         = htmlspecialchars(trim($_POST['lieu']), ENT_QUOTES);
    $date         = $_POST['date'];
    $heure        = $_POST['heure'];
    $places_total = (int) $_POST['places_total'];
    $type_event   = htmlspecialchars(trim($_POST['type_event']), ENT_QUOTES);

    // Validation du nombre de places
    if ($places_total < 1) {
        die("Le nombre de places doit être au moins égal à 1.");
    }
// Préparation de la requête d'insertion, en incluant places_reservees à 0
$sql = "
    INSERT INTO sae_203_evenement
      (nom_evenement, lieu, date, heure, nb_place, places_total, type_event, places_reservees)
    VALUES
      (:nom, :lieu, :date, :heure, :nb_place, :places_total, :type_event, :places_reservees)
";
$stmt = $db->prepare($sql);
$stmt->execute([
    'nom'             => $nom_event,
    'lieu'            => $lieu,
    'date'            => $date,
    'heure'           => $heure,
    'nb_place'        => 0,
    'places_total'    => $places_total,
    'type_event'      => $type_event,
    'places_reservees'=> 0,             // valeur par defaut en fct du nbr de place qui a été mis au debut
]);


  // Redirection
    header('Location: list-sae203.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Administration  Ajouter un événement</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
  <h1>Ajouter un événement</h1>
  <nav>
    <a href="list-sae203.php"> Retour à la liste</a>
  </nav>
  <form method="post">
    <label>
      Nom de l'événement :
      <input type="text" name="nom_evenement" required maxlength="255">
    </label><br>

    <label>
      Lieu :
      <input type="text" name="lieu" required maxlength="255">
    </label><br>

    <label>
      Date :
      <input type="date" name="date" required>
    </label><br>

    <label>
      Heure :
      <input type="time" name="heure" required>
    </label><br>

    <label>
      Nombre de places :
      <input type="number" name="places_total" min="1" required>
    </label><br>

    <label>
      Type d'événement :
      <input type="text" name="type_event" required maxlength="100">
    </label><br>

    <button type="submit">Créer</button>
  </form>
</body>
</html>
