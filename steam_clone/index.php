<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

echo "Üdv, " . $_SESSION["username"];
?>
<br>
<a href="logout.php">Kijelentkezés</a>
