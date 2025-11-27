<?php
session_start();

unset($_SESSION['candidato_email']); 
header("Location: index.php"); 
exit();
?>