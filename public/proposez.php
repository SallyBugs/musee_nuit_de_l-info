<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Proposer une invention - Musée</title>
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
            <li><a class="nav" href="contact.php">Contact</a></li>
        </ul>
    </nav>

    <a class="btn_connexion" href="connexion.php">Se connecter</a>
</header>

<main class="form_page">
    <form class="form_box" action="proposer.php" method="post" enctype="multipart/form-data">
        <h2>Proposer une invention</h2>

        <label for="nom">Ton nom</label>
        <input type="text" id="nom" name="nom" required>

        <label for="email">Ton email</label>
        <input type="email" id="email" name="email" required>

        <label for="invention">Nom de l'invention</label>
        <input type="text" id="invention" name="invention" required>

        <label for="annee">Année (entre 2006 et 2046)</label>
        <input type="number" id="annee" name="annee" min="2006" max="2046" required>

        <label for="salle">Salle du musée</label>
        <select id="salle" name="salle">
            <option value="sante">Santé</option>
            <option value="espace">Espace</option>
            <option value="environnement">Environnement</option>
            <option value="numerique">Numérique / IA</option>
            <option value="autre">Autre</option>
        </select>

        <label for="inventeur">Inventeur / équipe</label>
        <input type="text" id="inventeur" name="inventeur">

        <label for="description">Description</label>
        <textarea id="description" name="description" required></textarea>

        <label for="image">Image (facultatif)</label>
        <input type="file" id="image" name="image" accept="image/*">

        <button type="submit">Envoyer ma proposition</button>
    </form>
</main>

<footer>
    <p>© 2026 Musée - Tous droits réservés</p>
</footer>
</body>
</html>