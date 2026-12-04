<?php
// Administration : valider, retirer ou supprimer les propositions ; lire les messages de contact.
require_once __DIR__ . "/../src/inclusions/fonctions.php";
exiger_admin();
require_once __DIR__ . "/../src/bdd/connexion_bdd.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = champ_post("action");
    $id = filter_var(champ_post("id"), FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

    if (!csrf_valide() || $id === false) {
        rediriger("admin.php?erreur=action_invalide");
    }

    if ($action === "valider" || $action === "retirer") {
        $requete = $pdo->prepare("UPDATE faits SET est_valide = :valide WHERE id_faits = :id");
        $requete->execute(["valide" => $action === "valider" ? 1 : 0, "id" => $id]);
        rediriger("admin.php?message=" . ($action === "valider" ? "valide_ok" : "retire_ok"));
    }

    if ($action === "supprimer") {
        $requete = $pdo->prepare("SELECT image FROM faits WHERE id_faits = :id");
        $requete->execute(["id" => $id]);
        $image = $requete->fetchColumn();

        $requete = $pdo->prepare("DELETE FROM faits WHERE id_faits = :id");
        $requete->execute(["id" => $id]);

        // On ne supprime que les images envoyées par les visiteurs
        if (is_string($image) && str_starts_with($image, "images/uploads/")) {
            @unlink(__DIR__ . "/" . $image);
        }
        rediriger("admin.php?message=supprime_ok");
    }

    if ($action === "supprimer_message") {
        $requete = $pdo->prepare("DELETE FROM message_contact WHERE id_message = :id");
        $requete->execute(["id" => $id]);
        rediriger("admin.php?message=message_supprime_ok#messages");
    }

    rediriger("admin.php?erreur=action_invalide");
}

$faits = $pdo->query(
    "SELECT f.id_faits, f.titre, f.annee_faits, f.est_valide, f.est_ephemere, t.nom AS theme,
            CONCAT(u.prenom, ' ', u.nom) AS proposeur
     FROM faits f
     JOIN theme t ON t.id_theme = f.ref_theme
     JOIN utilisateur u ON u.id_utilisateur = f.ref_utilisateur
     ORDER BY f.est_valide, f.id_faits DESC"
)->fetchAll(PDO::FETCH_ASSOC);

$messages = $pdo->query(
    "SELECT id_message, nom, email, sujet, message, date_envoi FROM message_contact ORDER BY date_envoi DESC"
)->fetchAll(PDO::FETCH_ASSOC);

// Affiche un petit formulaire POST d'action sur une ligne.
function bouton_action($action, $id, $libelle, $confirmation = "")
{
    $onsubmit = $confirmation !== "" ? ' onsubmit="return confirm(\'' . e($confirmation) . '\');"' : "";
    return '<form class="form_action" method="post" action="admin.php"' . $onsubmit . '>'
        . champ_csrf()
        . '<input type="hidden" name="action" value="' . e($action) . '">'
        . '<input type="hidden" name="id" value="' . (int) $id . '">'
        . '<button type="submit" class="btn_' . e($action) . '">' . e($libelle) . '</button>'
        . '</form>';
}

$titrePage = "Administration";
$pageActive = "admin.php";
require __DIR__ . "/../src/inclusions/header.php";
?>

<main class="admin">
    <?php afficher_message_get([
        "valide_ok" => "L'invention est maintenant exposée.",
        "retire_ok" => "L'invention a été retirée de l'exposition.",
        "supprime_ok" => "L'invention a été supprimée.",
        "message_supprime_ok" => "Le message a été supprimé.",
        "action_invalide" => "Action impossible.",
    ]); ?>

    <h2>Inventions (<?= count($faits) ?>)</h2>
    <?php if (count($faits) === 0) : ?>
        <p>Aucune invention enregistrée.</p>
    <?php else : ?>
        <div class="tableau_conteneur">
            <table>
                <thead>
                <tr><th>Titre</th><th>Année</th><th>Salle</th><th>Proposée par</th><th>Statut</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($faits as $fait) : ?>
                    <tr>
                        <td><?= e($fait["titre"]) ?><?= $fait["est_ephemere"] ? ' <span class="badge">Éphémère</span>' : '' ?></td>
                        <td><?= (int) $fait["annee_faits"] ?></td>
                        <td><?= e($fait["theme"]) ?></td>
                        <td><?= e($fait["proposeur"]) ?></td>
                        <td><?= $fait["est_valide"] ? "Exposée" : "<strong>En attente</strong>" ?></td>
                        <td class="actions">
                            <?php if ($fait["est_valide"]) : ?>
                                <a href="fait.php?id=<?= (int) $fait["id_faits"] ?>">Voir</a>
                                <?= bouton_action("retirer", $fait["id_faits"], "Retirer") ?>
                            <?php else : ?>
                                <?= bouton_action("valider", $fait["id_faits"], "Valider") ?>
                            <?php endif; ?>
                            <?= bouton_action("supprimer", $fait["id_faits"], "Supprimer", "Supprimer définitivement cette invention ?") ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <h2 id="messages">Messages de contact (<?= count($messages) ?>)</h2>
    <?php if (count($messages) === 0) : ?>
        <p>Aucun message.</p>
    <?php endif; ?>
    <?php foreach ($messages as $msg) : ?>
        <article class="message_contact">
            <p class="carte_meta">
                <?= e(date("d/m/Y H:i", strtotime($msg["date_envoi"]))) ?> ·
                <?= e($msg["nom"]) ?> (<a href="mailto:<?= e($msg["email"]) ?>"><?= e($msg["email"]) ?></a>) ·
                <?= e($msg["sujet"]) ?>
            </p>
            <p><?= nl2br(e($msg["message"])) ?></p>
            <?= bouton_action("supprimer_message", $msg["id_message"], "Supprimer", "Supprimer ce message ?") ?>
        </article>
    <?php endforeach; ?>
</main>

<?php require __DIR__ . "/../src/inclusions/footer.php"; ?>
