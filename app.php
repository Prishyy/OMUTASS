<?php
/* OMUTASS - app.php - Constantes globales de l'application */

// ──────────────────────────────────────────────
// Informations générales
// ──────────────────────────────────────────────
define('APP_NAME',    'OMUTASS');
define('APP_VERSION', '1.0.0');
define('APP_URL',     'http://localhost/OMUTASS');

// ──────────────────────────────────────────────
// Fichiers / uploads
// ──────────────────────────────────────────────
define('UPLOAD_PATH',    dirname(__DIR__, 1) . '/../uploads/');
define('MAX_FILE_SIZE',  5 * 1024 * 1024); // 5 Mo

// ──────────────────────────────────────────────
// Session
// ──────────────────────────────────────────────
define('SESSION_LIFETIME', 7200); // 2 heures en secondes

// ──────────────────────────────────────────────
// Sécurité
// ──────────────────────────────────────────────
define('ENCRYPTION_KEY', 'OMUTASS_SECRET_KEY_2026_AFRIQUE!'); // 32 caractères
define('ENCRYPTION_IV',  '1234567890ABCDEF');                  // 16 caractères

// ──────────────────────────────────────────────
// Pays supportés
// ──────────────────────────────────────────────
define('PAYS_SUPPORTES', [
    'ML' => 'Mali',
    'BF' => 'Burkina Faso',
    'BJ' => 'Bénin',
    'CI' => "Côte d'Ivoire",
    'NG' => 'Nigeria',
    'MG' => 'Madagascar',
]);

// ──────────────────────────────────────────────
// Devises
// ──────────────────────────────────────────────
define('DEVISES_SUPPORTEES', [
    'XOF' => 'Franc CFA UEMOA',  // Mali, Burkina, Bénin, Côte d'Ivoire
    'NGN' => 'Naira nigérian',
    'MGA' => 'Ariary malgache',
]);

// ──────────────────────────────────────────────
// Pagination par défaut
// ──────────────────────────────────────────────
define('DEFAULT_PAGE_SIZE', 20);
define('MAX_PAGE_SIZE',     100);

// ──────────────────────────────────────────────
// Environnement
// ──────────────────────────────────────────────
define('APP_ENV',   'development'); // development | production
define('APP_DEBUG', true);

// ──────────────────────────────────────────────
// Fuseau horaire
// ──────────────────────────────────────────────
date_default_timezone_set('Africa/Abidjan');
