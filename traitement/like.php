<?php
include "../include/function.php";
addLikeOrRemove($_SESSION['user']['id_user'], $_GET['id']);
header('location: ../pages/home.php');  