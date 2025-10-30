<?php
require 'auth.php';
require 'config/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $conn->query("DELETE FROM inventaris WHERE id = $id");
}

header("Location: index.php");
exit;
