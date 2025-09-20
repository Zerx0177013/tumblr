<?php
include "../include/function.php";
// $uploadDir = __DIR__ . '/uploads/';
$uploadDir = '../uploads/';
$allowedMimeTypes = ['image/jpeg', 'image/png', 'image/jpg'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fichier'])) {
    $file = $_FILES['fichier'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        die('Erreur lors de l’upload : ' . $file['error']);
    }


    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowedMimeTypes)) {
        die('Type de fichier non autorisé : ' . $mime);
    }

    $originalName = pathinfo($file['name'], PATHINFO_FILENAME);
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = $originalName . '_' . uniqid() . '.' . $extension;

    // Déplace le fichier 
    if (move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
        $normalizedPath = str_replace('\\', '/', $uploadDir . $newName);
        echo "Fichier uploadé avec succès : " . $newName;
        changeUserProfile($_SESSION['user']['id_user'], $normalizedPath);
        header('location: ../pages/profil.php?id_user='. $_SESSION['user']['id_user']);
    } else {
        echo "Échec du déplacement du fichier.";
        header('location: ../pages/profil.php?error=1');
        exit();
    }
} else {
    echo "Aucun fichier reçu.";
}
?>