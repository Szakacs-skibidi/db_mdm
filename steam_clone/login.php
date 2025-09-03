<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "steam_clone";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kapcsolódási hiba: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $user = $_POST["username"];
    $pass = $_POST["password"];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hashed_pass);
    $stmt->fetch();

    if ($stmt->num_rows > 0 && password_verify($pass, $hashed_pass)) {
        $_SESSION["user_id"] = $id;
        $_SESSION["username"] = $user;
        echo "Sikeres bejelentkezés, üdv " . $user;
        // átirányítás pl. főoldalra:
        // header("Location: index.php");
    } else {
        echo "Hibás felhasználónév vagy jelszó!";
    }

    $stmt->close();
    $conn->close();
}
?>
