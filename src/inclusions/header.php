<?php
// Variables attendues : $titrePage (titre de l'onglet), $pageActive (nom du fichier courant).
$titrePage = $titrePage ?? "Musée";
$pageActive = $pageActive ?? "";

$liens = [
    "index.php" => "Accueil",
    "proposez.php" => "Proposez",
    "contact.php" => "Contact",
];
if (est_admin()) {
    $liens["admin.php"] = "Administration";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titrePage) ?> - Musée des inventions</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/styles2.css">
</head>

<body>
<header>
    <h1><a class="titre_site" href="index.php">Musée</a></h1>
    <p>Les inventions de 2006 à 2046</p>

    <nav>
        <ul>
            <?php foreach ($liens as $fichier => $libelle) : ?>
                <li>
                    <a class="nav<?= $fichier === $pageActive ? ' nav_active' : '' ?>" href="<?= e($fichier) ?>"
                        <?= $fichier === $pageActive ? 'aria-current="page"' : '' ?>><?= e($libelle) ?></a>
                </li>
            <?php endforeach; ?>
        </ul>
    </nav>

    <?php if (est_connecte()) : ?>
        <form class="zone_compte" action="deconnexion.php" method="post">
            <span>Bonjour <?= e($_SESSION["prenom"]) ?></span>
            <?= champ_csrf() ?>
            <button class="btn_connexion" type="submit">Se déconnecter</button>
        </form>
    <?php else : ?>
        <a class="btn_connexion zone_compte" href="connexion.php">Se connecter</a>
    <?php endif; ?>
</header>
