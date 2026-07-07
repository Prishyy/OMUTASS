<?php
/* OMUTASS - CodeGenerator.php - Générateur de codes primaires uniques au format PREFIXAAAAnnnnnn */

class CodeGenerator
{
    /**
     * Préfixes par entité (table => préfixe).
     * Format final : PRÉFIXE + ANNÉE(4) + SÉQUENCE(6 chiffres zero-padded)
     * Exemple : USR2026000001, ORG2026000042
     */
    private const PREFIXES = [
        // Référentiel géographique
        'gpotb001' => 'PAYS',
        'gpotb002' => 'REG',
        'gpotb003' => 'DEP',
        'gpotb004' => 'COM',
        'gpotb005' => 'VIL',
        'gpotb006' => 'QUA',
        'gpotb007' => 'ADR',
        // Référentiel divers
        'gpotb008' => 'DEV',
        'gpotb009' => 'LNG',
        'gpotb011' => 'TOR',
        'gpotb012' => 'COR',
        'gpotb013' => 'STO',
        'gpotb014' => 'SEC',
        // Organisations
        'gpotb015' => 'ORG',
        // Utilisateurs & habilitations
        'gpotb016' => 'USR',
        'gpotb017' => 'GRP',
        'gpotb018' => 'UGR',
        'gpotb019' => 'PRF',
        'gpotb020' => 'ROL',
        'gpotb021' => 'PRM',
        'gpotb022' => 'MNU',
        'gpotb023' => 'SMN',
        'gpotb024' => 'GMN',
        'gpotb025' => 'GPM',
        'gpotb026' => 'SES',
        'gpotb027' => 'HCX',
        'gpotb028' => 'AUD',
        'gpotb029' => 'PRG',
        'gpotb030' => 'POR',
        'gpotb031' => 'GRL',
        // Membres
        'gpotb032' => 'MBR',
        'gpotb033' => 'TYM',
        'gpotb034' => 'SXE',
        'gpotb035' => 'SMA',
        'gpotb036' => 'PFS',
        'gpotb037' => 'NIV',
        'gpotb038' => 'TPC',
        'gpotb039' => 'PCM',
        'gpotb040' => 'BNF',
        'gpotb041' => 'LNP',
        'gpotb042' => 'STM',
        'gpotb043' => 'FCM',
        'gpotb044' => 'HMB',
        // Cotisations
        'gpotb045' => 'TYC',
        'gpotb046' => 'COT',
        'gpotb047' => 'PAI',
        'gpotb048' => 'MPM',
        'gpotb049' => 'REC',
        'gpotb050' => 'EXO',
        'gpotb051' => 'PNL',
        'gpotb052' => 'HCO',
        // Décaissements
        'gpotb053' => 'TDC',
        'gpotb054' => 'DDE',
        'gpotb055' => 'VDC',
        'gpotb056' => 'DCA',
        'gpotb057' => 'JUS',
        'gpotb058' => 'BND',
        'gpotb059' => 'MDC',
        'gpotb060' => 'HDC',
        // Opportunités
        'gpotb061' => 'TOP',
        'gpotb062' => 'DOP',
        'gpotb063' => 'OPP',
        'gpotb064' => 'BOP',
        'gpotb065' => 'CAN',
        'gpotb067' => 'SCA',
        'gpotb068' => 'HOP',
        // Messagerie / Notifications
        'gpotb105' => 'TNO',
        'gpotb106' => 'NOT',
        'gpotb107' => 'NOU',
        'gpotb108' => 'MSG',
        'gpotb109' => 'CNV',
        'gpotb110' => 'MCN',
        'gpotb111' => 'ANC',
        // Système
        'gpotb113' => 'PRS',
        'gpotb115' => 'JAC',
        'gpotb116' => 'PAD',
        'gpotb117' => 'SAV',
        'gpotb118' => 'RST',
        'gpotb119' => 'TDB',
        'gpotb120' => 'STT',
        'gpotb121' => 'JER',
    ];

    /**
     * Génère un code unique pour une table donnée.
     *
     * Algorithme :
     *  1. Récupère le MAX du code primaire dans la table.
     *  2. Extrait la partie séquence (6 derniers chiffres).
     *  3. Incrémente et recompose le code.
     *
     * @param string $table   Nom de la table (ex: 'gpotb016')
     * @param string $prefix  Préfixe à utiliser (ex: 'USR') — si vide, utilise le tableau PREFIXES
     * @param PDO    $db      Instance PDO
     * @return string         Le code généré (ex: 'USR2026000001')
     * @throws RuntimeException si le préfixe est introuvable
     */
    public static function generate(string $table, string $prefix, PDO $db): string
    {
        // Résolution du préfixe
        if (empty($prefix)) {
            $table_lower = strtolower($table);
            if (!isset(self::PREFIXES[$table_lower])) {
                throw new RuntimeException("Préfixe introuvable pour la table : {$table}");
            }
            $prefix = self::PREFIXES[$table_lower];
        }

        $annee = date('Y');
        $pattern = $prefix . $annee;

        // Récupérer la clé primaire de la table (première colonne commençant par "Code")
        $primaryKey = self::getPrimaryKey($table, $db);

        // Chercher le MAX existant pour cette année
        $sql = "SELECT MAX(`{$primaryKey}`) AS max_code
                FROM `{$table}`
                WHERE `{$primaryKey}` LIKE :pattern";

        $stmt = $db->prepare($sql);
        $stmt->execute([':pattern' => $pattern . '%']);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $sequence = 1;

        if ($row && !empty($row['max_code'])) {
            // Extraire les 6 derniers chiffres du code max
            $maxCode   = $row['max_code'];
            $seqPart   = substr($maxCode, strlen($pattern));
            $sequence  = (int) $seqPart + 1;
        }

        return $pattern . str_pad((string) $sequence, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Génère un code à partir d'un préfixe donné directement (sans passer par la table).
     * Utile pour les sous-ressources ou codes spéciaux.
     */
    public static function generateWithPrefix(string $prefix, PDO $db, string $table): string
    {
        return self::generate($table, $prefix, $db);
    }

    /**
     * Retourne le préfixe enregistré pour une table.
     */
    public static function getPrefix(string $table): ?string
    {
        return self::PREFIXES[strtolower($table)] ?? null;
    }

    /**
     * Détermine la clé primaire d'une table en inspectant ses colonnes.
     * Cherche la première colonne dont le nom commence par "Code".
     */
    private static function getPrimaryKey(string $table, PDO $db): string
    {
        $stmt = $db->query("DESCRIBE `{$table}`");
        $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($columns as $col) {
            if (stripos($col['Field'], 'Code') === 0 && $col['Key'] === 'PRI') {
                return $col['Field'];
            }
        }

        // Fallback : première colonne Code
        foreach ($columns as $col) {
            if (stripos($col['Field'], 'Code') === 0) {
                return $col['Field'];
            }
        }

        // Dernier recours : première colonne
        return $columns[0]['Field'];
    }
}
