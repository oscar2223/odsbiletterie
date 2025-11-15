<?php

require_once __DIR__ . '/../includes_sae203/connect_bdd.php';
require_once __DIR__ . '/../includes_sae203/functions-sae203.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADMIN</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>ADMIN</h1>
    <nav>
        <a href="index.php">Accueil</a>
        <a href="../reservations-sae203.php">Réserver</a>
        <a href="../mes-reservations-sae203.php">Mes réservations</a>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="list-sae203.php">Espace Admin</a>
        <?php endif; ?>

        <?php if (empty($_SESSION['role'])): ?>
            <a href="../deconnexion-sae203.php">Déconnexion</a>
        <?php endif; ?>
         
    </nav>

    
    <div class="container">
  <h1>Tableau de Bord Admin</h1>
  <div class="dashboard">
<!-- Bloc 1: 5 événements à venir -->
<div class="card">
  <h2>5 événements à venir</h2>
  <ul>
    <?php
      $upcoming = $db->prepare(
        "SELECT nom_evenement, date, heure
           FROM sae_203_evenement
          WHERE date >= CURDATE()
          ORDER BY date ASC, heure ASC
          LIMIT 5"
      );
      $upcoming->execute();
      $events = $upcoming->fetchAll(PDO::FETCH_ASSOC);

      if ($events) {
        foreach ($events as $evt): ?>
          <li>
            <?= htmlspecialchars($evt['date'], ENT_QUOTES) ?>
            <?= htmlspecialchars($evt['heure'], ENT_QUOTES) ?>
            – <?= htmlspecialchars($evt['nom_evenement'], ENT_QUOTES) ?>
          </li>
        <?php endforeach;
      } else { ?>
        <li>Aucun événement à venir.</li>
      <?php } ?>
  </ul>
</div>

      <!-- Bloc 2 -->
      <div class="card">
        <h2>Gestion des comptes</h2>
        <ul>
          <?php
          // Récupération des utilisateurs et admin du site
          $users = $db->query("
            SELECT login_utilisateur, role 
              FROM sae_203_utilisateur 
             ORDER BY id_utilisateur
          ")->fetchAll(PDO::FETCH_ASSOC);
          foreach ($users as $u): ?>
            <li><?= htmlspecialchars($u['login_utilisateur']) ?> (<?= htmlspecialchars($u['role']) ?>)</li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Bloc 3 -->
      <div class="card">
        <h2>Réservations récentes</h2>
        <ul>
          <?php
          // 5 dernières réservations tous utilisateurs
          $reserv = $db->query("
            SELECT b.id_billet, u.login_utilisateur, e.nom_evenement 
              FROM sae_203_billet b
              JOIN sae_203_utilisateur u ON b.utilisateur_id = u.id_utilisateur
              JOIN sae_203_evenement e ON b.evenement_id   = e.id_evenement
             ORDER BY b.date_reservation DESC
             LIMIT 5
          ")->fetchAll(PDO::FETCH_ASSOC);
          foreach ($reserv as $r): ?>
            <li>#<?= $r['id_billet'] ?> – <?= htmlspecialchars($r['login_utilisateur']) ?> → <?= htmlspecialchars($r['nom_evenement']) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>

</body>
</html>
