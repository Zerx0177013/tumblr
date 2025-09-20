<?php
include "../include/function.php";
addComment($_SESSION['user']['id_user'], $_POST['id'], $_POST['comment']);
header('location: ../pages/home.php');