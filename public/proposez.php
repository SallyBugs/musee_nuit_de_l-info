<?php
// Proposer une invention : réservé aux utilisateurs connectés.
// La proposition est enregistrée non validée ; un administrateur la publie ensuite.
require_once __DIR__ . "/../src/inclusions/fonctions.php";
exiger_connexion();
require_once __DIR__ . "/../src/bdd/connexion_bdd.php";

const ANNEE_MIN = 2006;
const ANNEE_MAX = 2046;
const TAILLE_IMAGE_MAX = 2 * 1024 * 1024; // 2 Mo
$typesImage = ["image/jpeg" => "jpg", "image/png" => "png", "image/webp" => "webp", "image/gif" => "gif"];

$themes = $pdo->query("SELECT id_theme, nom FROM theme ORDER BY id_theme")->fetchAll(PDO::FETCH_ASSOC);
$idsThemes = array_map("intval", array_column($themes, "id_theme"));

$erreurs = [];
$invention = "";
$annee = "";
$salle = 0;
$inventeur = "";
$description = "";
$ephemere = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Je récupère
    $invention = champ_post("invention");
    $annee = champ_post("annee");
    $salle = (int) champ_post("salle");
    $inventeur = champ_post("inventeur");
    $description = champ_post("description");
    $ephemere = isset($_POST["ephemere"]);

    // Je valide
    if (!csrf_valide()) {
        $erreurs[] = "Session expirée, merci de renvoyer le formulaire.";
    }
    if ($invention === "" || mb_strlen($invention) > 100) {
        $erreurs[] = "Le nom de l'invention est obligatoire (100 caractères maximum).";
    }
    $anneeValide = filter_var($annee, FILTER_VALIDATE_INT, ["options" => ["min_range" => ANNEE_MIN, "max_range" => ANNEE_MAX]]);
    if ($anneeValide === false) {
        $erreurs[] = "L'année doit être comprise entre " . ANNEE_MIN . " et " . ANNEE_MAX . ".";
    }
    if (!in_array($salle, $idsThemes, true)) {
        $erreurs[] = "Merci de choisir une salle du musée.";
    }
    if (mb_strlen($inventeur) > 100) {
        $erreurs[] = "Le nom de l'inventeur est trop long (100 caractères maximum).";
    }
    if ($description === "") {
        $erreurs[] = "La description est obligatoire.";
    }

    // Image facultative
    $extensionImage = null;
    $fichier = $_FILES["image"] ?? null;
    if (is_array($fichier) && isset($fichier["error"]) && $fichier["error"] !== UPLOAD_ERR_NO_FILE) {
        if ($fichier["error"] !== UPLOAD_ERR_OK || $fichier["size"] > TAILLE_IMAGE_MAX) {
            $erreurs[] = "L'image n'a pas pu être envoyée (2 Mo maximum).";
        } else {
            $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier["tmp_name"]);
            if (!isset($typesImage[$type])) {
                $erreurs[] = "L'image doit être au format JPG, PNG, WEBP ou GIF.";
            } else {
                $extensionImage = $typesImage[$type];
            }
        }
    }

    // J'utilise
    if (count($erreurs) === 0) {
        $cheminImage = null;
        if ($extensionImage !== null) {
            $nomFichier = bin2hex(random_bytes(16)) . "." . $extensionImage;
            if (move_uploaded_file($fichier["tmp_name"], __DIR__ . "/images/uploads/" . $nomFichier)) {
                $cheminImage = "images/uploads/" . $nomFichier;
            }
        }

        $pdo->beginTransaction();
        try {
            $requete = $pdo->prepare(
                "INSERT INTO faits (titre, description_faits, annee_faits, image, est_ephemere, est_valide, ref_utilisateur, ref_theme)
                 VALUES (:titre, :description, :annee, :image, :ephemere, 0, :utilisateur, :theme)"
            );
            $requete->execute([
                "titre" => $invention,
                "description" => $description,
                "annee" => $anneeValide,
                "image" => $cheminImage,
                "ephemere" => $ephemere ? 1 : 0,
                "utilisateur" => $_SESSION["id_utilisateur"],
                "theme" => $salle,
            ]);
            $idFait = (int) $pdo->lastInsertId();

            // Un ou plusieurs inventeurs séparés par des virgules
            foreach (explode(",", $inventeur) as $nomAuteur) {
                $nomAuteur = trim($nomAuteur);
                if ($nomAuteur === "") {
                    continue;
                }
                $requete = $pdo->prepare("SELECT id_auteur FROM auteur WHERE TRIM(CONCAT(prenom, ' ', nom)) = :nom LIMIT 1");
                $requete->execute(["nom" => $nomAuteur]);
                $idAuteur = $requete->fetchColumn();
                if ($idAuteur === false) {
                    $requete = $pdo->prepare("INSERT INTO auteur (nom, prenom, biographie) VALUES (:nom, '', '')");
                    $requete->execute(["nom" => mb_substr($nomAuteur, 0, 50)]);
                    $idAuteur = $pdo->lastInsertId();
                }
                $requete = $pdo->prepare("INSERT IGNORE INTO realiser (ref_auteur, ref_faits) VALUES (:auteur, :fait)");
                $requete->execute(["auteur" => $idAuteur, "fait" => $idFait]);
            }

            $pdo->commit();
        } catch (PDOException $exception) {
            $pdo->rollBack();
            if ($cheminImage !== null) {
                @unlink(__DIR__ . "/" . $cheminImage);
            }
            throw $exception;
        }

        rediriger("proposez.php?message=proposition_ok");
    }
}

$titrePage = "Proposer une invention";
$pageActive = "proposez.php";
require __DIR__ . "/../src/inclusions/header.php";
?>

<main class="form_page">
    <form class="form_box" action="proposez.php" method="post" enctype="multipart/form-data">
        <h2>Proposer une invention</h2>

        <?php afficher_message_get([
            "connexion_ok" => "Bienvenue " . $_SESSION["prenom"] . " ! Tu peux proposer une invention.",
            "proposition_ok" => "Merci ! Ta proposition sera exposée après validation par l'équipe du musée.",
        ]); ?>
        <?php afficher_erreurs($erreurs); ?>
        <?= champ_csrf() ?>

        <label for="invention">Nom de l'invention</label>
        <input type="text" id="invention" name="invention" maxlength="100" value="<?= e($invention) ?>" required>

        <label for="annee">Année (entre <?= ANNEE_MIN ?> et <?= ANNEE_MAX ?>)</label>
        <input type="number" id="annee" name="annee" min="<?= ANNEE_MIN ?>" max="<?= ANNEE_MAX ?>" value="<?= e($annee) ?>" required>

        <label for="salle">Salle du musée</label>
        <select id="salle" name="salle" required>
            <option value="">-- Choisir une salle --</option>
            <?php foreach ($themes as $theme) : ?>
                <option value="<?= (int) $theme["id_theme"] ?>" <?= $salle === (int) $theme["id_theme"] ? "selected" : "" ?>>
                    <?= e($theme["nom"]) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="inventeur">Inventeur / équipe (séparés par des virgules)</label>
        <input type="text" id="inventeur" name="inventeur" maxlength="100" value="<?= e($inventeur) ?>">

        <label for="description">Description</label>
        <textarea id="description" name="description" required><?= e($description) ?></textarea>

        <label for="image">Image (facultatif, 2 Mo max)</label>
        <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif">

        <label class="case_a_cocher">
            <input type="checkbox" name="ephemere" value="1" <?= $ephemere ? "checked" : "" ?>>
            Exposition éphémère
        </label>

        <button type="submit">Envoyer ma proposition</button>
    </form>
</main>

<?php require __DIR__ . "/../src/inclusions/footer.php"; ?>
