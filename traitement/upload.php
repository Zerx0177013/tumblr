<?php
include "../include/function.php";
$uploadDir = '../uploads/';
$allowedMimeTypesVideo = ['video/mp4'];
$allowedMimeTypesImage = ['image/jpeg', 'image/png', 'image/jpg'];
$isVideo = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['media'])) {
    $file = $_FILES['media'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        die('Erreur lors de l’upload : ' . $file['error']);
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (in_array($mime, $allowedMimeTypesVideo)) {
        $isVideo = true;
    } else if (in_array($mime, $allowedMimeTypesImage)) {
        $isVideo = false;
    } else {
        header('location: ../pages/uploader?error=2');
    }

    $originalName = pathinfo($file['name'], PATHINFO_FILENAME);
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $newName = null;
    $htmlForm = null;
    $media = null;
    if ($isVideo) {
        $newName = "video" . '_' . uniqid() . '.' . $extension;
        $media = "video";
    } else {
        $newName = "img" . '_' . uniqid() . '.' . $extension;
        $media = "image";
    }

    if (move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
        addMedia($_SESSION['user']['id_user'], $_POST['description'], $uploadDir . $newName, $media);
        header('location: ../pages/home.php');
    } else {
        header('location: ../pages/uploader.php?error=3');
        exit();
    }
} else {
    header('location: ../pages/uploader.php?error=1');
}
?>