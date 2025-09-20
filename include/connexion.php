<?php
function connexion() {  
    static $bdd = null;
    if ($bdd === null) {
        $bdd = mysqli_connect("localhost", "root", "", "tumblr");
        // $bdd = mysqli_connect("localhost", "ETU003918", "s7mSG5Zt", "db_s2_ETU003918");


        if (!$bdd) {
            die("Erreur de connexion à la base de données : " . mysqli_connect_error());
        }
        
    }
    return $bdd;
}