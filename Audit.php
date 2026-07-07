<?php
/* OMUTASS - Audit.php - Journalisation des actions, activités et piste d'audit */

require_once __DIR__ . '/CodeGenerator.php';
require_once __DIR__ . '/Security.php';

class Audit
{
    /**
     * Enregistre une entrée dans le journal d'audit (gpotb028).
     * Utilisé pour tracer les modifications de données sensibles.
     *
     * @param string      $codeUtilisateur  Code de l'utilisateur acteur
     * @param string      $module           Module concerné (ex: 'MEMBRE', 'COTISATION')
     * @param string      $action           Action effectuée (ex: 'CREATION', 'MODIFICATION')
     * @param mixed       $ancienneValeur   Valeur avant modification (sérialisée en JSON)
     * @param mixed       $nouvelleValeur   Valeur après modification (sérialisée en JSON)
     * @param PDO         $db               Instance PDO
     */
    public static function log(
        string $codeUtilisateur,
        string $module,
        string $action,
        $ancienneValeur,
        $nouvelleValeur,
        PDO $db
    ): void {
        try {
            $code = CodeGenerator::generate('gpotb028', 'AUD', $db);

            $sql = "INSERT INTO gpotb028
                        (CodeJournalAudit, CodeUtilisateur, Module, ActionEffectuee,
                         AncienneValeur, NouvelleValeur, AdresseIP, DateAction)
                    VALUES
                        (:code, :usr, :module, :action,
                         :ancien, :nouveau, :ip, NOW())";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':code'    => $code,
                ':usr'     => $codeUtilisateur,
                ':module'  => $module,
                ':action'  => $action,
                ':ancien'  => is_null($ancienneValeur) ? null : json_encode($ancienneValeur, JSON_UNESCAPED_UNICODE),
                ':nouveau' => is_null($nouvelleValeur) ? null : json_encode($nouvelleValeur, JSON_UNESCAPED_UNICODE),
                ':ip'      => Security::getClientIP(),
            ]);
        } catch (Throwable $e) {
            // Ne pas faire planter l'appel principal si l'audit échoue
            self::logError('AUDIT', 'ERROR', 'Échec journal audit : ' . $e->getMessage(), $db);
        }
    }

    /**
     * Enregistre une entrée dans le journal d'activité (gpotb115).
     * Utilisé pour tracer les consultations et actions générales.
     *
     * @param string $codeUtilisateur
     * @param string $module
     * @param string $action
     * @param PDO    $db
     */
    public static function logActivity(
        string $codeUtilisateur,
        string $module,
        string $action,
        PDO $db
    ): void {
        try {
            $code = CodeGenerator::generate('gpotb115', 'JAC', $db);

            $sql = "INSERT INTO gpotb115
                        (CodeJournalActivite, CodeUtilisateur, Module, ActionEffectuee,
                         DateAction, AdresseIP, Navigateur)
                    VALUES
                        (:code, :usr, :module, :action,
                         NOW(), :ip, :nav)";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':code'   => $code,
                ':usr'    => $codeUtilisateur,
                ':module' => $module,
                ':action' => $action,
                ':ip'     => Security::getClientIP(),
                ':nav'    => Security::getUserAgent(),
            ]);
        } catch (Throwable $e) {
            // Silencieux : ne pas bloquer l'opération principale
        }
    }

    /**
     * Enregistre une entrée dans la piste d'audit (gpotb116).
     * Trace au niveau table : INSERT, UPDATE, DELETE.
     *
     * @param string $codeUtilisateur
     * @param string $table           Table concernée
     * @param string $cle             Valeur de la clé primaire concernée
     * @param string $typeOperation   INSERT | UPDATE | DELETE
     * @param mixed  $ancienneValeur  Ancien état (null pour INSERT)
     * @param mixed  $nouvelleValeur  Nouvel état (null pour DELETE)
     * @param PDO    $db
     */
    public static function logPisteAudit(
        string $codeUtilisateur,
        string $table,
        string $cle,
        string $typeOperation,
        $ancienneValeur,
        $nouvelleValeur,
        PDO $db
    ): void {
        try {
            $code = CodeGenerator::generate('gpotb116', 'PAD', $db);

            $sql = "INSERT INTO gpotb116
                        (CodePisteAudit, CodeUtilisateur, TableConcernee, ClePrimaire,
                         TypeOperation, AncienneValeur, NouvelleValeur, DateOperation)
                    VALUES
                        (:code, :usr, :table, :cle,
                         :type, :ancien, :nouveau, NOW())";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':code'    => $code,
                ':usr'     => $codeUtilisateur,
                ':table'   => $table,
                ':cle'     => $cle,
                ':type'    => strtoupper($typeOperation),
                ':ancien'  => is_null($ancienneValeur) ? null : json_encode($ancienneValeur, JSON_UNESCAPED_UNICODE),
                ':nouveau' => is_null($nouvelleValeur) ? null : json_encode($nouvelleValeur, JSON_UNESCAPED_UNICODE),
            ]);
        } catch (Throwable $e) {
            // Silencieux
        }
    }

    /**
     * Enregistre une erreur dans le journal d'erreurs (gpotb121).
     *
     * @param string $module
     * @param string $niveau   DEBUG | INFO | WARNING | ERROR | CRITICAL
     * @param string $message
     * @param PDO    $db
     * @param string $trace    Trace de la pile (optionnel)
     */
    public static function logError(
        string $module,
        string $niveau,
        string $message,
        PDO $db,
        string $trace = ''
    ): void {
        try {
            $code = CodeGenerator::generate('gpotb121', 'JER', $db);

            $sql = "INSERT INTO gpotb121
                        (CodeJournalErreur, Module, NiveauErreur, MessageErreur, TraceErreur, DateErreur)
                    VALUES
                        (:code, :module, :niveau, :message, :trace, NOW())";

            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':code'    => $code,
                ':module'  => $module,
                ':niveau'  => strtoupper($niveau),
                ':message' => $message,
                ':trace'   => $trace,
            ]);
        } catch (Throwable $e) {
            // Dernier recours : écriture dans le fichier d'erreurs PHP
            error_log("[OMUTASS] Échec logError : " . $e->getMessage());
        }
    }
}
