<!-- filepath: c:\wamp64\www\gestion-de-banque\logout.php -->
<?php
session_start();
session_destroy();
header('Location: login.php');
exit;
?>