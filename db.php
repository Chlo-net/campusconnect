<?php
// db.php : connexion à la base + outils communs. Inclus au début de chaque page.
session_start();

// 1) Connexion à SQLite : la base est un simple fichier, rien à installer.
$pdo = new PDO('sqlite:' . __DIR__ . '/campusconnect.db');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);       // erreur SQL = exception visible
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);  // lignes = tableaux ['nom' => ...]
$pdo->exec('PRAGMA foreign_keys = ON');                              // active les clés étrangères

// 2) Création des tables (seulement si elles n'existent pas encore).
$pdo->exec('CREATE TABLE IF NOT EXISTS entreprises (
    id       INTEGER PRIMARY KEY AUTOINCREMENT,
    nom      VARCHAR(100) NOT NULL,
    secteur  VARCHAR(80),
    ville    VARCHAR(80),
    site_web VARCHAR(255)
)');
$pdo->exec('CREATE TABLE IF NOT EXISTS offres (
    id            INTEGER PRIMARY KEY AUTOINCREMENT,
    titre         VARCHAR(120) NOT NULL,
    type          VARCHAR(30)  NOT NULL,
    statut        VARCHAR(20)  NOT NULL,
    description   TEXT,
    entreprise_id INTEGER NOT NULL REFERENCES entreprises(id)
)');

// 3) Données de démonstration, uniquement si la base est vide.
if ($pdo->query('SELECT COUNT(*) FROM entreprises')->fetchColumn() == 0) {
    $pdo->exec("INSERT INTO entreprises (nom, secteur, ville, site_web) VALUES
        ('NordTech',   'Développement web',     'Lille',             'https://nordtech.example'),
        ('PixelForge', 'Jeu vidéo',             'Roubaix',           ''),
        ('GreenData',  'Data et environnement', 'Villeneuve-d’Ascq', 'https://greendata.example')");
    $pdo->exec("INSERT INTO offres (titre, type, statut, description, entreprise_id) VALUES
        ('Stage développeur frontend', 'stage',      'ouverte',  'Intégration d’interfaces avec JavaScript.', 1),
        ('Alternance développeur web', 'alternance', 'ouverte',  'API REST et base de données.',              1),
        ('Stage support applicatif',   'stage',      'clôturée', 'Suivi des tickets utilisateurs.',           2),
        ('Stage analyste de données',  'stage',      'ouverte',  'Nettoyage et visualisation de données.',    3)");
}

// 4) Petites fonctions utiles.
// e() protège l'affichage : « <script> » saisi par un utilisateur sera affiché, pas exécuté (faille XSS).
function e($texte) {
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}
// Enregistre un message qui sera affiché sur la page suivante (après une redirection).
function message($texte, $erreur = false) {
    $_SESSION['message'] = ['texte' => $texte, 'erreur' => $erreur];
}
// Redirige vers une autre page puis arrête le script.
function rediriger($page) {
    header('Location: ' . $page);
    exit;
}
