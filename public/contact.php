<?php
require_once __DIR__ . "/../src/inclusions/fonctions.php";

$sujets = [
    "question" => "Question",
    "visite" => "Réserver une visite",
    "autre" => "Autre",
];

$erreurs = [];
$nom = "";
$email = "";
$sujet = "question";
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Je récupère
    $nom = champ_post("nom");
    $email = champ_post("email");
    $sujet = champ_post("sujet");
    $message = champ_post("message");

    // Je valide
    if (!csrf_valide()) {
        $erreurs[] = "Session expirée, merci de renvoyer le formulaire.";
    }
    if ($nom === "" || mb_strlen($nom) > 50) {
        $erreurs[] = "Le nom est obligatoire (50 caractères maximum).";
    }
    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false || mb_strlen($email) > 100) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    if (!isset($sujets[$sujet])) {
        $erreurs[] = "Le sujet choisi n'existe pas.";
        $sujet = "question";
    }
    if ($message === "") {
        $erreurs[] = "Le message est obligatoire.";
    }

    // J'utilise
    if (count($erreurs) === 0) {
        require_once __DIR__ . "/../src/bdd/connexion_bdd.php";
        $requete = $pdo->prepare(
            "INSERT INTO message_contact (nom, email, sujet, message) VALUES (:nom, :email, :sujet, :message)"
        );
        $requete->execute([
            "nom" => $nom,
            "email" => $email,
            "sujet" => $sujet,
            "message" => $message,
        ]);
        rediriger("contact.php?message=envoi_ok");
    }
}

$titrePage = "Contact";
$pageActive = "contact.php";
require __DIR__ . "/../src/inclusions/header.php";
?>

<main class="form_page">
    <form class="form_box" action="contact.php" method="post">
        <h2>Contact</h2>

        <?php afficher_message_get(["envoi_ok" => "Message envoyé, merci ! Nous te répondrons rapidement."]); ?>
        <?php afficher_erreurs($erreurs); ?>
        <?= champ_csrf() ?>

        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" maxlength="50" value="<?= e($nom) ?>" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" maxlength="100" value="<?= e($email) ?>" required>

        <label for="sujet">Sujet</label>
        <select id="sujet" name="sujet">
            <?php foreach ($sujets as $valeur => $libelle) : ?>
                <option value="<?= e($valeur) ?>" <?= $sujet === $valeur ? "selected" : "" ?>><?= e($libelle) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="message">Message</label>
        <textarea id="message" name="message" required><?= e($message) ?></textarea>

        <button type="submit">Envoyer</button>
    </form>
</main>

<?php require __DIR__ . "/../src/inclusions/footer.php"; ?>
