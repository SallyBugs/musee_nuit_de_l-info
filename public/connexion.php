<?php
require_once __DIR__ . "/../src/inclusions/fonctions.php";

if (est_connecte()) {
    rediriger("index.php");
}

$erreurs = [];
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Je récupère
    $email = champ_post("email");
    $mdp = isset($_POST["mdp"]) && is_string($_POST["mdp"]) ? $_POST["mdp"] : "";

    // Je valide
    if (!csrf_valide()) {
        $erreurs[] = "Session expirée, merci de renvoyer le formulaire.";
    } elseif ($email === "" || $mdp === "") {
        $erreurs[] = "L'email et le mot de passe sont obligatoires.";
    } else {
        // J'utilise
        require_once __DIR__ . "/../src/bdd/connexion_bdd.php";

        $requete = $pdo->prepare(
            "SELECT id_utilisateur, prenom, mdp, est_admin FROM utilisateur WHERE email = :email"
        );
        $requete->execute(["email" => $email]);
        $utilisateur = $requete->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur === false || !password_verify($mdp, $utilisateur["mdp"])) {
            $erreurs[] = "Identifiants incorrects.";
        } else {
            // Nouvel identifiant de session pour éviter la fixation de session
            session_regenerate_id(true);
            $_SESSION["id_utilisateur"] = (int) $utilisateur["id_utilisateur"];
            $_SESSION["prenom"] = $utilisateur["prenom"];
            $_SESSION["est_admin"] = (bool) $utilisateur["est_admin"];
            rediriger("proposez.php?message=connexion_ok");
        }
    }
}

$titrePage = "Connexion";
$pageActive = "";
require __DIR__ . "/../src/inclusions/header.php";
?>

<main class="form_page">
    <form class="form_box" action="connexion.php" method="post">
        <h2>Connexion</h2>

        <?php afficher_message_get([
            "inscription_ok" => "Compte créé ! Tu peux maintenant te connecter.",
            "connexion_requise" => "Connecte-toi pour proposer une invention.",
        ]); ?>
        <?php afficher_erreurs($erreurs); ?>
        <?= champ_csrf() ?>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>

        <label for="mdp">Mot de passe</label>
        <input type="password" id="mdp" name="mdp" required>

        <button type="submit">Se connecter</button>

        <p class="form_lien">Pas de compte ? <a href="inscription.php">Inscris-toi</a></p>
    </form>
</main>

<?php require __DIR__ . "/../src/inclusions/footer.php"; ?>
