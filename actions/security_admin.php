<?php
session_start();

if (!isset($_SESSION['auth']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../index.php');
    exit;
}
