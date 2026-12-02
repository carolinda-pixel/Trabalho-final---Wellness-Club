<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header("Location: login.php?restrito=1");
    exit();
}
?>