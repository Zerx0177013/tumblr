<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href=" assets/css/index.css">
  <title>Connexion | MiniTumblr</title>
</head>
<body>
  <div class="login-container">
    <h2>Connexion à MiniTumblr</h2>
    <form action="traitement/checkLogin.php" method="post">
      <div class="form-group">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" placeholder="Veuillez entrer votre email" />
      </div>
      <button type="submit" class="btn-login">Se connecter</button>
    </form>
  </div>
  <?php 
    if (isset($_GET['error']) && $_GET['error'] == 1) {
        echo '<p class="error-message">Erreur : L\'utilisateur n\'existe pas ou une erreur est survenue.</p>';
    }
  ?>

</body>
</html>