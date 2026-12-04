<?php
require_once __DIR__ . "/../src/inclusions/fonctions.php";
require_once __DIR__ . "/../src/traitement/indextraitement.php";

$titrePage = "Accueil";
$pageActive = "index.php";
require __DIR__ . "/../src/inclusions/header.php";
?>

<main>
    <?php afficher_message_get([
        "deconnexion_ok" => "Vous êtes déconnecté. À bientôt !",
        "acces_refuse" => "Cette page est réservée aux administrateurs.",
    ]); ?>

    <nav class="filtres" aria-label="Filtrer par salle">
        <a class="filtre<?= $themeChoisi === 0 ? ' filtre_actif' : '' ?>" href="index.php">Toutes les salles</a>
        <?php foreach ($themes as $theme) : ?>
            <a class="filtre<?= $themeChoisi === (int) $theme["id_theme"] ? ' filtre_actif' : '' ?>"
               href="index.php?theme=<?= (int) $theme["id_theme"] ?>"><?= e($theme["nom"]) ?></a>
        <?php endforeach; ?>
    </nav>

    <?php if (count($faits) === 0) : ?>
        <p class="vide">Aucune invention exposée dans cette salle pour le moment.
            <a href="proposez.php">Proposez-en une !</a></p>
    <?php endif; ?>

    <div class="carte_group">
        <?php foreach ($faits as $fait) : ?>
            <article class="carte">
                <a class="carte_lien" href="fait.php?id=<?= (int) $fait["id_faits"] ?>">
                    <?php if ($fait["image"] !== null && $fait["image"] !== "") : ?>
                        <img src="<?= e($fait["image"]) ?>" alt="<?= e($fait["titre"]) ?>">
                    <?php else : ?>
                        <div class="carte_sans_image" aria-hidden="true"><?= (int) $fait["annee_faits"] ?></div>
                    <?php endif; ?>
                    <h2><?= e($fait["titre"]) ?></h2>
                </a>
                <p class="carte_meta">
                    <?= (int) $fait["annee_faits"] ?> · <?= e($fait["theme"]) ?>
                    <?php if ($fait["est_ephemere"]) : ?> · <span class="badge">Éphémère</span><?php endif; ?>
                </p>
                <p><?= e($fait["description_faits"]) ?></p>
                <?php if ($fait["auteurs"] !== null) : ?>
                    <p class="carte_auteur">Par <?= e($fait["auteurs"]) ?></p>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
</main>

<?php require __DIR__ . "/../src/inclusions/footer.php"; ?>
