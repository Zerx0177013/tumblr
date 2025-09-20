<?php 
include "../include/function.php";
$a = getAllUser();


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php while ($USER = mysqli_fetch_assoc($a)) { ?>
        pseudo: <a href="../pages/profil.php?id=<?php echo $USER['id_user'] ?>"><?php echo $USER['pseudo'] ?></a> <br>
        <?php }?>
</body>
</html>