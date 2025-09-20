<?php
include "../include/function.php";

$email = $_POST['email'];

$user = getUser($email);
if (!$user) {
    die("Database erreur: " . mysqli_error(connexion()));
}

$_SESSION['user'] = mysqli_fetch_assoc($user);

if ($_SESSION['user'] == null) {
    $newUser = insertOrLogin($email);
    if (!$newUser) {
        die("Erreur: " . mysqli_error(connexion()));
    }
    $_SESSION['user'] = mysqli_fetch_assoc($newUser);
}

header("Location: ../pages/home.php");
exit;