<?php
include "../include/function.php";

$id_user = $_GET['id_user'];
$userActuel = mysqli_fetch_assoc(getUserById($id_user));
$posts = getAllPostById($id_user);

?>




<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../assets/css/profil.css">
    <title>Profil | MiniTumblr</title>
    <style>

    </style>
</head>

<body>

    <header>
        <div class="user-header">
            <?php if ($userActuel['directory_photo'] == null || $userActuel['directory_photo'] == "") { ?>
                <img src="https://via.placeholder.com/80" alt="Avatar" class="avatar" />
                <form method="post">
                    <input type="submit" name="addImage" value="Modifier la photo de profil">
                </form>
                <?php if (isset($_POST['addImage']) || isset($_GET['jsp'])) { ?>
                    <form action="../traitement/uploadPdp.php" method="post" enctype="multipart/form-data">
                        <label for="fichier">Choisir un fichier :</label>
                        <input type="file" name="fichier" id="fichier" required>
                        <br><br>
                        <input type="submit" value="Uploader">
                    </form>
                <?php } ?>
            <?php } else { ?>
                <a href="profil.php?jsp=1&id_user=<?php echo $userActuel['id_user']?>"><img src="<?php echo $userActuel['directory_photo'] ?>" alt="Avatar" class="avatar"></a>
            <?php } ?>

            <div class="user-info">
                <h2><?php echo $userActuel['pseudo'] ?></h2>
                <?php if ($userActuel['description_profile'] == null) { ?>
                <?php } ?>
                <p>
                    <?php
                    if ($userActuel['description_profile'] == null || $userActuel['description_profile'] == "") {
                        echo "Aucune description";
                    } else {
                        echo $userActuel['description_profile'];
                    }
                    ?>
                </p>
                <?php if ($userActuel['id_user'] == $_SESSION['user']['id_user']) { ?>
                    <form method="post">
                        <input type="submit" name="showForm" value="Modifier la description">
                    </form>
                    <?php if (isset($_POST['showForm'])) { ?>
                        <form action="../traitement/modifyDescription.php" method="post">
                            <input type="text" name="description_profile"
                                value="<?php echo $userActuel['description_profile']; ?>"
                                placeholder="Modifier votre description" required>
                            <input type="hidden" name="id_user" value="<?php echo $userActuel['id_user']; ?>">
                            <input type="submit" value="Enregistrer">
                        </form>
                    <?php }
                } ?>
            </div>
        </div>
        <a href="home.php" class="back-btn">⬅ Accueil</a>
    </header>

    <div class="content">
        <h3>Mes publications</h3>
        <div class="gallery">

            <?php if (mysqli_num_rows($posts) === 0) { ?>
                <div class="post empty">Il n'y a aucune publication</div>
            <?php } else {
                while ($post = mysqli_fetch_assoc($posts)) { ?>
                    <div class="media-card">
                        <?php if ($post['media'] == "image") { ?>
                            <img src="<?php echo $post['content_post'] ?>" alt="$post['id_post']">
                        <?php } else { ?>
                            <video src="<?php echo $post['content_post'] ?>" controls></video>
                        <?php } ?>
                        <div class="media-description"><?php echo $post['description_post'] ?></div>
                        <div class="stats">
                            <span>❤️ <?php echo getNumberOfLikesFromPost($post['id_post']) ?> likes</span>
                            <span>💬 <?php echo mysqli_num_rows(getCommentsOfPost($post['id_post'])) ?> commentaires</span>
                        </div>
                    </div>
                <?php }
            } ?>

        </div>
    </div>

</body>

</html>