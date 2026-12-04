<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact - Musée</title>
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
            <li><a class="nav" href="proposez.php">Proposez</a></li>
        </ul>
    </nav>

    <a class="btn_connexion" href="connexion.php">Se connecter</a>
</header>

<main class="form_page">
    <form class="form_box" action="contact.php" method="post">
        <h2>Contact</h2>

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>

        <label for="sujet">Sujet</label>
        <select id="sujet" name="sujet">
            <option value="question">Question</option>
            <option value="visite">Réserver une visite</option>
            <option value="autre">Autre</option>
        </select>

        <label for="message">Message</label>
        <textarea id="message" name="message" required></textarea>

        <button type="submit">Envoyer</button>
    </form>
</main>

<footer>
    <p>© 2026 Musée - Tous droits réservés</p>
</footer>
</body>
</html>