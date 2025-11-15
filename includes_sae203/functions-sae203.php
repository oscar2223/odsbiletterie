<?php
session_start();
function exigerAdmin(){
  if(empty($_SESSION['user'])||$_SESSION['user']['role']!=='admin' ){
    header('Location: /connexion-sae203.php'); exit;
  }
}
?>