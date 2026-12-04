<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Musée</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/style2.css">
</head>

<body>
<header>
    <h1>Musée</h1>
    <p>Bienvenue au musée</p>

    <nav>
        <ul>
            <li><a class="nav" href="index.php">Accueil</a></li>
            <li><a class="nav" href="page1.php">Page 1</a></li>
            <li><a class="nav" href="page2.php">Page 2</a></li>
            <li><a class="nav" href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <a class="btn_connexion" href="connexion.php">Se connecter</a>
</header>

<main class="form_page">
    <form class="form_box" action="connexion.php" method="post">
        <h2>Connexion</h2>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="mdp">Mot de passe</label>
        <input type="password" id="mdp" name="mdp" required>

        <button type="submit">Se connecter</button>

        <p class="form_lien">Pas de compte ? <a href="inscription.php">Inscris-toi</a></p>
    </form>
</main>

<footer>
    <p>© 2026 Musée - Tous droits réservés</p>
</footer>
</body>
</html>