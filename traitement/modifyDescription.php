<?php
include "../include/function.php";

$id = $_POST['id_user'];
$description = $_POST['description_profile'];

if (empty($id) || empty($description)) {
    header("Location: ../pages/profil.php?id=$id&error=1");
    exit();
}   

addDescription($id, $description);
header("Location: ../pages/profil.php?id_user=$id&success=1");


?>