<?php
session_start();
session_unset();    
session_destroy();
include __DIR__ . '/includes/conexao.php';  
header("Location: login.php"); 
exit();
?>