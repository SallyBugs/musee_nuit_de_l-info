<?php
require_once __DIR__ . "/../src/inclusions/fonctions.php";

if (est_connecte()) {
    rediriger("index.php");
}

$erreurs = [];
$nom = "";
$prenom = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Je récupère
    $nom = champ_post("nom");
    $prenom = champ_post("prenom");
    $email = champ_post("email");
    $mdp = isset($_POST["mdp"]) && is_string($_POST["mdp"]) ? $_POST["mdp"] : "";
    $mdpConfirmation = isset($_POST["mdp_confirmation"]) && is_string($_POST["mdp_confirmation"]) ? $_POST["mdp_confirmation"] : "";

    // Je valide
    if (!csrf_valide()) {
        $erreurs[] = "Session expirée, merci de renvoyer le formulaire.";
    }
    if ($nom === "" || mb_strlen($nom) > 50) {
        $erreurs[] = "Le nom est obligatoire (50 caractères maximum).";
    }
    if ($prenom === "" || mb_strlen($prenom) > 50) {
        $erreurs[] = "Le prénom est obligatoire (50 caractères maximum).";
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 100) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if (mb_strlen($mdp) < 8) {
        $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }
    if ($mdp !== $mdpConfirmation) {
        $erreurs[] = "Les deux mots de passe ne correspondent pas.";
    }

    // J'utilise
    if (count($erreurs) === 0) {
        require_once __DIR__ . "/../src/bdd/connexion_bdd.php";

        $requete = $pdo->prepare("SELECT id_utilisateur FROM utilisateur WHERE email = :email");
        $requete->execute(["email" => $email]);

        if ($requete->fetch() !== false) {
            $erreurs[] = "Un compte existe déjà avec cette adresse e-mail.";
        } else {
            $requete = $pdo->prepare(
                "INSERT INTO utilisateur (nom, prenom, email, mdp) VALUES (:nom, :prenom, :email, :mdp)"
            );
            $requete->execute([
                "nom" => $nom,
                "prenom" => $prenom,
                "email" => $email,
                "mdp" => password_hash($mdp, PASSWORD_DEFAULT),
            ]);
            rediriger("connexion.php?message=inscription_ok");
        }
    }
}

$titrePage = "Inscription";
$pageActive = "";
require __DIR__ . "/../src/inclusions/header.php";
?>

<main class="form_page">
    <form class="form_box" action="inscription.php" method="post">
        <h2>Inscription</h2>

        <?php afficher_erreurs($erreurs); ?>
        <?= champ_csrf() ?>

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" maxlength="50" value="<?= e($nom) ?>" required>

        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" maxlength="50" value="<?= e($prenom) ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" value="<?= e($email) ?>" required>

        <label for="mdp">Mot de passe (8 caractères minimum)</label>
        <input type="password" id="mdp" name="mdp" minlength="8" required>

        <label for="mdp_confirmation">Confirmer le mot de passe</label>
        <input type="password" id="mdp_confirmation" name="mdp_confirmation" minlength="8" required>

        <button type="submit">Créer mon compte</button>

        <p class="form_lien">Déjà inscrit ? <a href="connexion.php">Connecte-toi</a></p>
    </form>
</main>

<?php require __DIR__ . "/../src/inclusions/footer.php"; ?>
