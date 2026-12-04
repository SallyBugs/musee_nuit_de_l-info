<?php
session_start();
if (isset($_GET["erreur"]) && $_GET["erreur"] === "connexion_requise") {
    echo "Vous devez être connecté pour accéder à cette page.";
}
?>
<form action="../src/traitement/traitement_login.php" method="post">
    <input type="email" name="email" required>
    <input type="password" name="mot_de_passe" required>
    <button type="submit">Se connecter</button>
</form>
<a href="inscription.php">Créer un compte</a>