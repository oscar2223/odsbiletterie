<?php
require_once 'inscription-sae203.php';  
require_once 'includes_sae203/connect_bdd.php';  
require_once 'includes_sae203/functions-sae203.php';


$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id > 0) {
    $stmt = $db->prepare("UPDATE sae_203_utilisateur SET email_token = 1 OR 0 WHERE id_utilisateur = ?");
    $stmt->execute([$id]);

    echo "Ton compte a été activé avec succès. Vous pouvez vous connecter.";
} else {
    echo "Lien incorrect.";
}
?>
