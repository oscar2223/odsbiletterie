<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once __DIR__ . '/../includes_sae203/connect_bdd.php';
require_once __DIR__ . '/../includes_sae203/functions-sae203.php';

// Supprimées une ou des evenements 
if(isset($_GET['id'])){
  $id=(int)$_GET['id'];
  $stmt=$db->prepare('DELETE FROM sae_203_evenement WHERE id_evenement=?');
  $stmt->execute([$id]);
}
header('Location: list-sae203.php'); exit;
?>