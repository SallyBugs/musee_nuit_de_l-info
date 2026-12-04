<?php
// Fiche détaillée d'une invention validée : fait.php?id=ID
require_once __DIR__ . "/../src/inclusions/fonctions.php";
require_once __DIR__ . "/../src/bdd/connexion_bdd.php";

$id = false;
if (isset($_GET["id"]) && is_string($_GET["id"])) {
    $id = filter_var($_GET["id"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);
}

$fait = false;
if ($id !== false) {
    $requete = $pdo->prepare(
        "SELECT f.*, t.nom AS theme, t.description AS theme_description
         FROM faits f JOIN theme t ON t.id_theme = f.ref_theme
         WHERE f.id_faits = :id AND f.est_valide = 1"
    );
    $requete->execute(["id" => $id]);
    $fait = $requete->fetch(PDO::FETCH_ASSOC);
}

if ($fait === false) {
    http_response_code(404);
    $auteurs = [];
} else {
    $requete = $pdo->prepare(
        "SELECT a.nom, a.prenom, a.biographie
         FROM auteur a JOIN realiser r ON r.ref_auteur = a.id_auteur
         WHERE r.ref_faits = :id ORDER BY a.nom"
    );
    $requete->execute(["id" => $id]);
    $auteurs = $requete->fetchAll(PDO::FETCH_ASSOC);
}

$titrePage = $fait === false ? "Invention introuvable" : $fait["titre"];
$pageActive = "";
require __DIR__ . "/../src/inclusions/header.php";
?>

<main class="fiche">
    <?php if ($fait === false) : ?>
        <p class="message_erreur">Cette invention n'existe pas ou n'est pas encore exposée.</p>
        <p><a class="lien_retour" href="index.php">← Retour au musée</a></p>
    <?php else : ?>
        <article class="carte carte_fiche">
            <?php if ($fait["image"] !== null && $fait["image"] !== "") : ?>
                <img src="<?= e($fait["image"]) ?>" alt="<?= e($fait["titre"]) ?>">
            <?php endif; ?>
            <h2><?= e($fait["titre"]) ?></h2>
            <p class="carte_meta">
                <?= (int) $fait["annee_faits"] ?> · Salle <?= e($fait["theme"]) ?>
                <?php if ($fait["est_ephemere"]) : ?> · <span class="badge">Exposition éphémère</span><?php endif; ?>
            </p>
            <p class="fiche_texte"><?= nl2br(e($fait["description_faits"])) ?></p>

            <?php if (count($auteurs) > 0) : ?>
                <h3>Inventeur(s)</h3>
                <?php foreach ($auteurs as $auteur) : ?>
                    <p class="fiche_texte"><strong><?= e(trim($auteur["prenom"] . " " . $auteur["nom"])) ?></strong>
                        <?php if ($auteur["biographie"] !== "") : ?> — <?= e($auteur["biographie"]) ?><?php endif; ?>
                    </p>
                <?php endforeach; ?>
            <?php endif; ?>
        </article>
        <p><a class="lien_retour" href="index.php?theme=<?= (int) $fait["ref_theme"] ?>">← Retour à la salle <?= e($fait["theme"]) ?></a></p>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/../src/inclusions/footer.php"; ?>
