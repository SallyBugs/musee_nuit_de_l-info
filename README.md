# Musée des inventions 2006 - 2046 (Nuit de l'info)

Site PHP / MySQL d'un musée virtuel : les visiteurs parcourent les inventions par salle,
les membres connectés proposent de nouvelles inventions, un administrateur les valide.

## Installation

1. Démarrer Apache + MySQL/MariaDB (LAMP, XAMPP, WAMP...).
2. Importer `sql/fichier1.sql` (phpMyAdmin > onglet SQL, ou `mariadb -u root -p < sql/fichier1.sql`).
   Le script crée la base `rke_musee_nuit_de_info`, les tables et des données d'exemple.
   **Attention : il supprime et recrée les tables existantes.**
3. Adapter si besoin les identifiants dans `src/bdd/connexion_bdd.php`.
4. Ouvrir `http://localhost/.../Surfrider_nuit_de_l-info/public/index.php`.

Compte administrateur de démonstration : `admin@musee.fr` / `admin1234` (à changer).

## Fonctionnalités

| Page | Rôle |
|------|------|
| `index.php` | Inventions validées, filtre par salle (`?theme=ID`) |
| `fait.php?id=ID` | Fiche détaillée d'une invention et de ses inventeurs |
| `inscription.php` / `connexion.php` | Création de compte (mot de passe haché) et connexion par session |
| `deconnexion.php` | Déconnexion (POST uniquement) |
| `proposez.php` | Proposer une invention (connexion requise, image facultative 2 Mo) |
| `contact.php` | Formulaire de contact enregistré en base |
| `admin.php` | Valider / retirer / supprimer les inventions, lire les messages (admin) |

## Arborescence

```
public/                 pages accessibles (racine web)
  assets/css/           style.css (général) + styles2.css (formulaires, admin)
  images/               images d'exemple, uploads/ = images envoyées
src/
  bdd/connexion_bdd.php connexion PDO ($pdo)
  inclusions/           fonctions.php (session, helpers, CSRF), header.php, footer.php
  traitement/           indextraitement.php (requêtes de la page d'accueil)
sql/fichier1.sql        création de la base + données
docs/                   MPD, commandes git, cours
```

## Sécurité

- Requêtes préparées (`prepare` / `execute`) pour toute donnée saisie.
- `htmlspecialchars` à l'affichage (fonction `e()`).
- Mots de passe : `password_hash` / `password_verify`, `session_regenerate_id` à la connexion.
- Jeton CSRF sur tous les formulaires POST.
- Upload : type vérifié avec `finfo`, taille limitée, nom de fichier aléatoire.
- Modèle POST / Redirect / GET (`header(..., 303)`) après chaque traitement réussi.
