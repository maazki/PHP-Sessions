<?php
session_start();
$_SESSION['panier'] = [];

$_SESSION['flash_message'] = "Votre panier a été vidé avec succès.";

header('Location: ../panier.php');
exit();
?>