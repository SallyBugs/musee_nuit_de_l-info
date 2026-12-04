<form action="../src/traitement/traitement_inscription.php" method="post">
    <label for="prenom"> Prenom </label>
    <input type="text" name=prenom required>
    <label for="nom"> Nom </label>
    <input type="text" name=nom required>
    <label for="email"> Email </label>
    <input type="email" name="email" required>
    <label for="mot_de_passe"> mot de passe </label>
    <input type="password" name="mot_de_passe" required>
    <label for="confirmation">Confirmer le mot de passe</label>
    <input type="password" name="confirmation">
    <button type="submit">S'inscrire</button>
    <br>
    <a href="login.php">Se Connecter</a>
</form>