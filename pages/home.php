<?php
include "../include/function.php";
$posts = getPosts();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../assets/css/home.css">
    <title>Accueil | MiniTumblr</title>
</head>

<body>

    <div class="sidebar">
        <h2>tumblr</h2>
        <ul>
            <li><a href=""></a>🏠 Accueil</li>
            <li><a href="uploader.php">📝 Uploader</a></li>
            <li><a href="profil.php?id_user=<?php echo $_SESSION['user']['id_user'] ?>">📝 Mon Profil</a></li>
            <li><a href="../index.php">🚪 Déconnexion</a></li>
        </ul>
    </div>

    <div class="main">

        <?php if (mysqli_num_rows($posts) === 0) { ?>
            <div class="post empty">Il n'y a aucune publication</div>
        <?php } else { 
            while ($post = mysqli_fetch_assoc($posts)) { ?>
            <div class="post">
                <div class="post-header">
                    <div class="author"><a href="profil.php?id_user=<?php echo $post['id_user'] ?>"><?php echo $post['pseudo'] ?></a></div>
                    <div><?php echo $post['date_post'] ?></div>
                </div>
                <?php if ($post['media'] == "image") { ?>
                    <img src="<?php echo $post['content_post'] ?>">
                <?php } else { ?>
                    <video src="<?php echo $post['content_post'] ?>" controls></video>
                <?php } ?>
                <div class="description"><?php echo $post['description_post'] ?></div>
                <div class="actions">
                    <a href="../traitement/like.php?id=<?php echo $post['id_post'] ?>"><button class="like-btn">❤️ <?php echo getNumberOfLikesFromPost($post['id_post']) ?> likes</button></a>
                </div>
                <div class="comments">
                    <?php 
                        $comments = getCommentsOfPost($post['id_post']);
                        if (mysqli_num_rows($comments) === 0) {
                    ?>
                        <div class="empty">Il n'y a aucun commentaire</div>
                    <?php } else { 
                        while ($comment = mysqli_fetch_assoc($comments)) { ?>
                        <div class="comment"><strong><?php echo $comment['pseudo'] ?></strong> : <?php echo $comment['comment_content'] ?></div>
                    <?php }} ?>
                    <form class="comment-form" action="../traitement/comment.php" method="POST">
                        <input type="hidden" name="id" value="<?php echo $post['id_post'] ?>">
                        <input type="text" name="comment" placeholder="Ajouter un commentaire..." required>
                        <button type="submit">Envoyer</button>
                    </form>
                </div>
            </div>
        <?php }} ?>

    </div>

</body>

</html>