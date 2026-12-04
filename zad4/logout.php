<?php
session_start();

// Usunięcie wszystkich danych sesji
$_SESSION = array();

// Zniszczenie sesji
session_destroy();

// Przekierowanie do strony logowania
header("Location: login.php");
exit();
?>