<?php
/**
 * PointagePro — Point d'entrée principal
 * Fichier : index.php  (racine www/pointagepro/)
 *
 * Utilise realpath() pour obtenir le chemin absolu réel
 * avec les bons séparateurs selon l'OS (Windows ou Linux).
 */

// ── 1. Chemin absolu de la racine via realpath() ─────────────
// realpath() retourne le chemin canonique avec les bons séparateurs
// Windows : C:\wamp64\www\pointagepro
// Linux   : /var/www/html/pointagepro
$rootPath = realpath(__DIR__);

if ($rootPath === false) {
    die('Erreur : impossible de résoudre le chemin du projet.');
}

// Ajouter le séparateur final
define('ROOT_PATH', $rootPath . DIRECTORY_SEPARATOR);

// ── 2. Configuration principale ──────────────────────────────
require_once ROOT_PATH . 'config' . DIRECTORY_SEPARATOR . 'app.php';

// ── 3. Autres fichiers de configuration ──────────────────────
require_once PATH_CONFIG . 'database.php';
require_once PATH_CONFIG . 'auth.php';
require_once PATH_CONFIG . 'helpers.php';

// ── 4. Tous les modèles (chargés une seule fois) ─────────────
require_once PATH_MODELS . 'User.php';
require_once PATH_MODELS . 'Session.php';
require_once PATH_MODELS . 'Presence.php';
require_once PATH_MODELS . 'QRToken.php';
require_once PATH_MODELS . 'Notification.php';
require_once PATH_MODELS . 'Rapport.php';
require_once PATH_MODELS . 'AIService.php';

// ── 5. Tous les contrôleurs (chargés une seule fois) ─────────
require_once PATH_CONTROLLERS . 'AuthController.php';
require_once PATH_CONTROLLERS . 'DashboardController.php';
require_once PATH_CONTROLLERS . 'SessionController.php';
require_once PATH_CONTROLLERS . 'PresenceController.php';
require_once PATH_CONTROLLERS . 'QRCodeController.php';
require_once PATH_CONTROLLERS . 'UserController.php';
require_once PATH_CONTROLLERS . 'RapportController.php';
require_once PATH_CONTROLLERS . 'NotifController.php';

// ── 6. Routage ───────────────────────────────────────────────
require_once PATH_CONFIG . 'routes.php';
