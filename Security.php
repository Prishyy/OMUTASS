<?php
/* OMUTASS - Security.php - Utilitaires de sécurité : hachage, tokens, sanitisation, chiffrement */

class Security
{
    // Algorithme de chiffrement symétrique
    private const CIPHER = 'AES-256-CBC';

    // ──────────────────────────────────────────────
    // Mots de passe
    // ──────────────────────────────────────────────

    /**
     * Hache un mot de passe avec BCRYPT.
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Vérifie un mot de passe contre son hash BCRYPT.
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    // ──────────────────────────────────────────────
    // Tokens
    // ──────────────────────────────────────────────

    /**
     * Génère un token hexadécimal aléatoire et sécurisé.
     *
     * @param int $length Nombre d'octets aléatoires (le token aura 2× cette longueur en hex)
     */
    public static function generateToken(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }

    // ──────────────────────────────────────────────
    // Sanitisation
    // ──────────────────────────────────────────────

    /**
     * Nettoie récursivement les données (string ou tableau).
     * Supprime les balises HTML et échappe les caractères spéciaux.
     *
     * @param mixed $data
     * @return mixed
     */
    public static function sanitize($data)
    {
        if (is_array($data)) {
            return array_map([self::class, 'sanitize'], $data);
        }

        if (is_string($data)) {
            $data = trim($data);
            $data = strip_tags($data);
            $data = htmlspecialchars($data, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            return $data;
        }

        return $data;
    }

    /**
     * Sanitise les données mais conserve les entiers/booléens tels quels.
     *
     * @param mixed $data
     * @return mixed
     */
    public static function sanitizeStrict($data)
    {
        if (is_int($data) || is_float($data) || is_bool($data) || is_null($data)) {
            return $data;
        }
        return self::sanitize($data);
    }

    // ──────────────────────────────────────────────
    // Validation
    // ──────────────────────────────────────────────

    /**
     * Valide un format e-mail.
     */
    public static function validateEmail(string $email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Valide un numéro de téléphone africain.
     * Accepte : +XXXXXXXXXXX, 00XXXXXXXXXXX ou XXXXXXXXXX (8 à 15 chiffres).
     */
    public static function validatePhone(string $phone): bool
    {
        $phone = preg_replace('/\s+/', '', $phone);
        return (bool) preg_match('/^(\+|00)?[0-9]{8,15}$/', $phone);
    }

    /**
     * Valide la force d'un mot de passe :
     * au moins 8 caractères, une majuscule, une minuscule, un chiffre.
     */
    public static function validatePasswordStrength(string $password): bool
    {
        return strlen($password) >= 8
            && preg_match('/[A-Z]/', $password)
            && preg_match('/[a-z]/', $password)
            && preg_match('/[0-9]/', $password);
    }

    // ──────────────────────────────────────────────
    // Chiffrement / Déchiffrement
    // ──────────────────────────────────────────────

    /**
     * Chiffre une chaîne avec AES-256-CBC.
     * Retourne la donnée chiffrée encodée en base64.
     *
     * @param string $data Donnée en clair
     * @return string|false
     */
    public static function encrypt(string $data)
    {
        $key = self::getKey();
        $iv  = self::getIV();

        $encrypted = openssl_encrypt($data, self::CIPHER, $key, 0, $iv);
        if ($encrypted === false) {
            return false;
        }

        return base64_encode($encrypted);
    }

    /**
     * Déchiffre une chaîne préalablement chiffrée avec encrypt().
     *
     * @param string $data Donnée chiffrée en base64
     * @return string|false
     */
    public static function decrypt(string $data)
    {
        $key  = self::getKey();
        $iv   = self::getIV();
        $data = base64_decode($data);

        return openssl_decrypt($data, self::CIPHER, $key, 0, $iv);
    }

    // ──────────────────────────────────────────────
    // Internes
    // ──────────────────────────────────────────────

    /** Retourne la clé AES de 32 octets à partir de la constante. */
    private static function getKey(): string
    {
        $key = defined('ENCRYPTION_KEY') ? ENCRYPTION_KEY : 'OMUTASS_DEFAULT_KEY_32CHARS_HERE';
        return substr(str_pad($key, 32, '0'), 0, 32);
    }

    /** Retourne l'IV AES de 16 octets à partir de la constante. */
    private static function getIV(): string
    {
        $iv = defined('ENCRYPTION_IV') ? ENCRYPTION_IV : '0000000000000000';
        return substr(str_pad($iv, 16, '0'), 0, 16);
    }

    /**
     * Vérifie si une requête provient d'une adresse IP valide.
     */
    public static function getClientIP(): string
    {
        $headers = [
            'HTTP_CF_CONNECTING_IP',
            'HTTP_X_FORWARDED_FOR',
            'HTTP_X_REAL_IP',
            'REMOTE_ADDR',
        ];

        foreach ($headers as $header) {
            if (!empty($_SERVER[$header])) {
                $ip = trim(explode(',', $_SERVER[$header])[0]);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return $ip;
                }
            }
        }

        return '0.0.0.0';
    }

    /**
     * Retourne le User-Agent du navigateur.
     */
    public static function getUserAgent(): string
    {
        return $_SERVER['HTTP_USER_AGENT'] ?? 'Inconnu';
    }
}
