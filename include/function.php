<?php
include "connexion.php";
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

function getUser($mail)
{
    $bdd = connexion();
    $query = "SELECT * FROM tumblr_user WHERE mail = '$mail'";
    $q = mysqli_query($bdd, $query);
    return $q;
}

function insertOrLogin($mail)
{
    $bdd = connexion();
    $a = getUser($mail);
    
    if ($a && mysqli_num_rows($a) > 0) {
        return $a;
    }

    $query = "INSERT INTO tumblr_user (mail, pseudo) VALUES ('$mail', '$mail')";
    $q = mysqli_query($bdd, $query);
    
    if (!$q) {
        return false; 
    }

    return getUser($mail);
}

function getAllUser(){
    $bdd = connexion();
    $query = "SELECT * FROM tumblr_user";
    $q = mysqli_query($bdd, $query);
    return $q;
}

function getUserById($id)
{
    $bdd = connexion();
    $query = "SELECT * FROM tumblr_user WHERE id_user = $id";
    $q = mysqli_query($bdd, $query);
    return $q;
}

function addDescription($id, $description)
{
    $bdd = connexion();
    $query = "UPDATE tumblr_user SET description_profile = '$description' WHERE id_user = $id";
    $q = mysqli_query($bdd, $query);
    
    if (!$q) {
        return false; 
    }
    
    return true;
}

function modifyPseudo($id, $pseudo)
{
    $bdd = connexion();
    $query = "UPDATE tumblr_user SET pseudo = '$pseudo' WHERE id_user = $id";
    $q = mysqli_query($bdd, $query);
    
    if (!$q) {
        return false; 
    }
    
    return true;
}

function getAllPostById($id)
{
    $bdd = connexion();
    $query = "SELECT * FROM tumblr_post WHERE id_user = $id";
    $q = mysqli_query($bdd, $query);
    
    if (!$q) {
        return false; 
    }
    
    return $q;
}
function getPosts() {
    $bdd = connexion();
    $query = "SELECT * FROM tumblr_post AS p JOIN tumblr_user AS u ON p.id_user = u.id_user";
    $q = mysqli_query($bdd, $query);
    return $q;
}

function getCommentsOfPost($id) {
    $bdd = connexion();
    $query = "SELECT * FROM tumblr_comment AS c JOIN tumblr_user AS u ON c.id_user = u.id_user WHERE id_post = $id";
    $q = mysqli_query($bdd, $query);
    return $q;
}

function addComment($id_user, $id_post, $comment_content) {
    $bdd = connexion();
    $query = "INSERT INTO tumblr_comment (id_user, id_post, comment_content) VALUES ($id_user, $id_post, '$comment_content')";
    $q = mysqli_query($bdd, $query);
}

function getNumberOfLikesFromPost($id) {
    $bdd = connexion();
    $query = "SELECT * FROM tumblr_like WHERE id_post = $id";
    $q = mysqli_query($bdd, $query);
    $count = mysqli_num_rows($q);
    return $count;
}

function addLikeOrRemove($id_user, $id_post) {
    $bdd = connexion();
    $query1 = "SELECT * FROM tumblr_like WHERE id_user = $id_user AND id_post = $id_post";
    $q1 = mysqli_query($bdd, $query1);
    if (mysqli_num_rows($q1) === 0) {
        $query = "INSERT INTO tumblr_like (id_user, id_post) VALUES ($id_user, $id_post)";
        $q = mysqli_query($bdd, $query);
    } else {
        $query = "DELETE FROM tumblr_like WHERE id_user = $id_user AND id_post = $id_post";
        $q = mysqli_query($bdd, $query);
    }
}

function addMedia($id_user, $description, $content, $media) {
    $bdd = connexion();
    $date = date("Y-m-d H:i:s");
    $query = "INSERT INTO tumblr_post (id_user, date_post, description_post, content_post, media) VALUES ($id_user, '$date', '$description', '$content', '$media')";
    $q = mysqli_query($bdd, $query);
}


function changeUserProfile($id_user, $directory_photo) {
    $bdd = connexion();
    $query = "UPDATE tumblr_user SET directory_photo = '$directory_photo' WHERE id_user = $id_user";
    $q = mysqli_query($bdd, $query);
    
    if (!$q) {
        return false; 
    }
    
    return true;
}

?>