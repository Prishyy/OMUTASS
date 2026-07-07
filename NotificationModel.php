<?php
/* OMUTASS - NotificationModel.php - Modèle de gestion des notifications et messages */

require_once __DIR__ . '/BaseModel.php';

class NotificationModel extends BaseModel
{
    protected string $table      = 'gpotb106';
    protected string $primaryKey = 'CodeNotification';

    // ──────────────────────────────────────────────
    // Notifications
    // ──────────────────────────────────────────────

    /**
     * Retourne les notifications destinées à un utilisateur (via gpotb107).
     */
    public function findByUtilisateur(string $codeUser): array
    {
        $sql = "
            SELECT
                n.CodeNotification, n.Titre, n.Message, n.Statut,
                n.DateCreation, n.DateExpiration,
                tn.Libelle AS TypeNotificationLibelle,
                nu.CodeNotificationUtilisateur, nu.Lu, nu.DateLecture
            FROM gpotb107 nu
            INNER JOIN gpotb106 n  ON n.CodeNotification    = nu.CodeNotification
            LEFT JOIN  gpotb105 tn ON tn.CodeTypeNotification = n.CodeTypeNotification
            WHERE nu.CodeUtilisateur = :usr
            AND   n.Statut = 'PUBLIEE'
            AND   (n.DateExpiration IS NULL OR n.DateExpiration >= NOW())
            ORDER BY n.DateCreation DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':usr' => $codeUser]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Marque une notification utilisateur comme lue.
     */
    public function markAsRead(string $codeNotifUser): bool
    {
        $stmt = $this->db->prepare("
            UPDATE gpotb107
            SET Lu = 1, DateLecture = NOW()
            WHERE CodeNotificationUtilisateur = :code AND Lu = 0
        ");
        $stmt->execute([':code' => $codeNotifUser]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Retourne le nombre de notifications non lues pour un utilisateur.
     */
    public function getUnreadCount(string $codeUser): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS nb
            FROM gpotb107 nu
            INNER JOIN gpotb106 n ON n.CodeNotification = nu.CodeNotification
            WHERE nu.CodeUtilisateur = :usr
            AND   nu.Lu = 0
            AND   n.Statut = 'PUBLIEE'
            AND   (n.DateExpiration IS NULL OR n.DateExpiration >= NOW())
        ");
        $stmt->execute([':usr' => $codeUser]);
        return (int) $stmt->fetch(PDO::FETCH_ASSOC)['nb'];
    }

    /**
     * Envoie une notification à tous les utilisateurs d'une organisation.
     * Insère dans gpotb106, puis dans gpotb107 pour chaque utilisateur.
     *
     * @param string $codeOrg
     * @param string $titre
     * @param string $message
     * @param string $codeType   Code du type de notification
     * @param PDO    $db
     * @return string  Code de la notification créée
     */
    public function sendToOrganisation(
        string $codeOrg,
        string $titre,
        string $message,
        string $codeType,
        PDO $db
    ): string {
        $db->beginTransaction();
        try {
            // Créer la notification
            $codeNotif = CodeGenerator::generate('gpotb106', 'NOT', $db);
            $stmt = $db->prepare("
                INSERT INTO gpotb106
                    (CodeNotification, CodeOrganisation, CodeTypeNotification,
                     Titre, Message, DateCreation, Statut)
                VALUES (:code, :org, :type, :titre, :message, NOW(), 'PUBLIEE')
            ");
            $stmt->execute([
                ':code'    => $codeNotif,
                ':org'     => $codeOrg,
                ':type'    => $codeType,
                ':titre'   => $titre,
                ':message' => $message,
            ]);

            // Récupérer tous les utilisateurs actifs de l'organisation
            $stmtU = $db->prepare("
                SELECT CodeUtilisateur FROM gpotb016
                WHERE CodeOrganisation = :org AND Actif = 1 AND Statut = 'ACTIF'
            ");
            $stmtU->execute([':org' => $codeOrg]);
            $utilisateurs = $stmtU->fetchAll(PDO::FETCH_COLUMN);

            // Créer une entrée par utilisateur
            foreach ($utilisateurs as $codeUser) {
                $codeNU = CodeGenerator::generate('gpotb107', 'NOU', $db);
                $stmtNU = $db->prepare("
                    INSERT INTO gpotb107 (CodeNotificationUtilisateur, CodeNotification, CodeUtilisateur, Lu)
                    VALUES (:code, :notif, :usr, 0)
                ");
                $stmtNU->execute([
                    ':code'  => $codeNU,
                    ':notif' => $codeNotif,
                    ':usr'   => $codeUser,
                ]);
            }

            $db->commit();
            return $codeNotif;
        } catch (Throwable $e) {
            $db->rollBack();
            throw $e;
        }
    }

    // ──────────────────────────────────────────────
    // Messages (gpotb108)
    // ──────────────────────────────────────────────

    /**
     * Retourne les messages reçus par un utilisateur.
     */
    public function getMessages(string $codeUser): array
    {
        $sql = "
            SELECT
                msg.*,
                exp.Nom       AS NomExpediteur,
                exp.Prenoms   AS PrenomsExpediteur,
                exp.Photo     AS PhotoExpediteur
            FROM gpotb108 msg
            INNER JOIN gpotb016 exp ON exp.CodeUtilisateur = msg.CodeUtilisateurExpediteur
            WHERE msg.CodeUtilisateurDestinataire = :usr
            ORDER BY msg.DateEnvoi DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':usr' => $codeUser]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne la boîte d'envoi d'un utilisateur.
     */
    public function getMessagesSent(string $codeUser): array
    {
        $sql = "
            SELECT
                msg.*,
                dest.Nom      AS NomDestinataire,
                dest.Prenoms  AS PrenomsDestinataire
            FROM gpotb108 msg
            INNER JOIN gpotb016 dest ON dest.CodeUtilisateur = msg.CodeUtilisateurDestinataire
            WHERE msg.CodeUtilisateurExpediteur = :usr
            ORDER BY msg.DateEnvoi DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':usr' => $codeUser]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Envoie un message entre deux utilisateurs.
     */
    public function sendMessage(array $data): string
    {
        $codeMsg = CodeGenerator::generate('gpotb108', 'MSG', $this->db);
        $stmt = $this->db->prepare("
            INSERT INTO gpotb108
                (CodeMessage, CodeUtilisateurExpediteur, CodeUtilisateurDestinataire,
                 Objet, Contenu, DateEnvoi, Lu)
            VALUES (:code, :exp, :dest, :objet, :contenu, NOW(), 0)
        ");
        $stmt->execute([
            ':code'    => $codeMsg,
            ':exp'     => $data['CodeUtilisateurExpediteur'],
            ':dest'    => $data['CodeUtilisateurDestinataire'],
            ':objet'   => $data['Objet'] ?? null,
            ':contenu' => $data['Contenu'],
        ]);
        return $codeMsg;
    }

    /**
     * Marque un message comme lu.
     */
    public function markMessageAsRead(string $codeMessage, string $codeUser): bool
    {
        $stmt = $this->db->prepare("
            UPDATE gpotb108
            SET Lu = 1, DateLecture = NOW()
            WHERE CodeMessage = :msg AND CodeUtilisateurDestinataire = :usr
        ");
        $stmt->execute([':msg' => $codeMessage, ':usr' => $codeUser]);
        return $stmt->rowCount() > 0;
    }

    // ──────────────────────────────────────────────
    // Annonces (gpotb111)
    // ──────────────────────────────────────────────

    /**
     * Retourne les annonces actives d'une organisation.
     */
    public function getAnnonces(string $codeOrg): array
    {
        $sql = "
            SELECT *
            FROM gpotb111
            WHERE CodeOrganisation = :org
            AND   Statut = 'PUBLIEE'
            AND   (DateExpiration IS NULL OR DateExpiration >= NOW())
            ORDER BY DatePublication DESC
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':org' => $codeOrg]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
