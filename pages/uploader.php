<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="../assets/css/uploader.css">
    <title>Nouvelle publication | MiniTumblr</title>
</head>

<body>

    <div class="upload-container">
        <h2>Nouvelle publication</h2>
        <form action="../traitement/upload.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Titre</label>
                <input type="text" id="title" name="title" placeholder="Titre de votre post" required>
            </div>
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" placeholder="Décrivez votre image ou vidéo..."></textarea>
            </div>
            <div class="form-group">
                <label for="media">Fichier (image ou vidéo)</label>
                <input type="file" id="media" name="media" accept="image/*,video/*" required>
            </div>
            <button type="submit" class="btn-upload">Publier</button>
        </form>
        <div class="back-link">
            <a href="home.php">⬅ Retour </a>
        </div>
        <?php if (isset($_GET['error'])) {
            if ($_GET['error'] == 1) { ?>
            <p style="color: red;">Ajoutez une image</p>
        <?php } else if ($_GET['error'] == 2) { ?>
            <p style="color: red;">Type de fichier invalide</p>
        <?php } else { ?>
            <p style="color: red;">Erreur lors du déplacement du fichier</p>
        <?php }} ?>
    </div>

</body>

</html>