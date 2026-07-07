<?php
/* OMUTASS - UtilisateurModel.php - Modèle de gestion des utilisateurs et habilitations */

require_once __DIR__ . '/BaseModel.php';

class UtilisateurModel extends BaseModel
{
    protected string $table      = 'gpotb016';
    protected string $primaryKey = 'CodeUtilisateur';

    // ──────────────────────────────────────────────
    // Recherches spécifiques
    // ──────────────────────────────────────────────

    /**
     * Trouve un utilisateur par son login (pour l'authentification).
     */
    public function findByLogin(string $login): ?array
    {
        $sql = "
            SELECT u.*, p.Libelle AS ProfilLibelle
            FROM gpotb016 u
            LEFT JOIN gpotb019 p ON p.CodeProfil = u.CodeProfil
            WHERE u.Login = :login AND u.Actif = 1
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':login' => $login]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    /**
     * Trouve un utilisateur par son adresse e-mail.
     */
    public function findByEmail(string $email): ?array
    {
        return $this->findOneBy('Email', $email);
    }

    // ──────────────────────────────────────────────
    // Menus et permissions (via groupes)
    // ──────────────────────────────────────────────

    /**
     * Retourne les menus auxquels l'utilisateur a accès via ses groupes.
     * Chemin : gpotb016 → gpotb018 (UtilisateurGroupe) → gpotb024 (GroupeMenu) → gpotb022 (Menu)
     */
    public function getMenus(string $codeUtilisateur): array
    {
        $sql = "
            SELECT DISTINCT
                m.CodeMenu, m.Libelle, m.Icone, m.URL, m.OrdreAffichage,
                sm.CodeSousMenu, sm.Libelle AS SousMenuLibelle,
                sm.URL AS SousMenuURL, sm.OrdreAffichage AS SousMenuOrdre
            FROM gpotb018 ug
            INNER JOIN gpotb024 gm  ON gm.CodeGroupe = ug.CodeGroupe
            INNER JOIN gpotb022 m   ON m.CodeMenu    = gm.CodeMenu AND m.Actif = 1
            LEFT JOIN  gpotb023 sm  ON sm.CodeMenu   = m.CodeMenu
            WHERE ug.CodeUtilisateur = :usr
            ORDER BY m.OrdreAffichage, sm.OrdreAffichage
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':usr' => $codeUtilisateur]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Structurer les menus avec leurs sous-menus
        $menus = [];
        foreach ($rows as $row) {
            $codeMenu = $row['CodeMenu'];
            if (!isset($menus[$codeMenu])) {
                $menus[$codeMenu] = [
                    'CodeMenu'      => $row['CodeMenu'],
                    'Libelle'       => $row['Libelle'],
                    'Icone'         => $row['Icone'],
                    'URL'           => $row['URL'],
                    'OrdreAffichage'=> $row['OrdreAffichage'],
                    'sousMenus'     => [],
                ];
            }
            if (!empty($row['CodeSousMenu'])) {
                $menus[$codeMenu]['sousMenus'][] = [
                    'CodeSousMenu'  => $row['CodeSousMenu'],
                    'Libelle'       => $row['SousMenuLibelle'],
                    'URL'           => $row['SousMenuURL'],
                    'OrdreAffichage'=> $row['SousMenuOrdre'],
                ];
            }
        }

        return array_values($menus);
    }

    /**
     * Retourne les permissions de l'utilisateur via ses groupes.
     * Chemin : gpotb016 → gpotb018 → gpotb025 (GroupePermission) → gpotb021 (Permission)
     */
    public function getPermissions(string $codeUtilisateur): array
    {
        $sql = "
            SELECT DISTINCT p.CodePermission, p.Libelle, p.Module
            FROM gpotb018 ug
            INNER JOIN gpotb025 gp ON gp.CodeGroupe    = ug.CodeGroupe
            INNER JOIN gpotb021 p  ON p.CodePermission = gp.CodePermission AND p.Actif = 1
            WHERE ug.CodeUtilisateur = :usr
            ORDER BY p.Module, p.Libelle
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':usr' => $codeUtilisateur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Retourne uniquement les codes/libellés des permissions (liste plate).
     */
    public function getPermissionCodes(string $codeUtilisateur): array
    {
        $perms = $this->getPermissions($codeUtilisateur);
        return array_column($perms, 'Libelle');
    }

    // ──────────────────────────────────────────────
    // Mises à jour spécifiques
    // ──────────────────────────────────────────────

    /**
     * Enregistre la date de dernière connexion.
     */
    public function updateLastLogin(string $code): void
    {
        $this->update($code, ['DerniereConnexion' => date('Y-m-d H:i:s')]);
    }

    /**
     * Met à jour le mot de passe hashé.
     */
    public function updatePassword(string $code, string $hash): bool
    {
        return $this->update($code, ['MotDePasse' => $hash]);
    }

    /**
     * Retourne les groupes d'un utilisateur.
     */
    public function getGroupes(string $codeUtilisateur): array
    {
        $sql = "
            SELECT g.CodeGroupe, g.Libelle, g.Description, ug.DateAffectation
            FROM gpotb018 ug
            INNER JOIN gpotb017 g ON g.CodeGroupe = ug.CodeGroupe
            WHERE ug.CodeUtilisateur = :usr AND g.Actif = 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':usr' => $codeUtilisateur]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Affecte un utilisateur à des groupes (remplace les affectations existantes).
     */
    public function setGroupes(string $codeUtilisateur, array $codeGroupes): void
    {
        $this->db->beginTransaction();
        try {
            // Supprime les affectations actuelles
            $stmt = $this->db->prepare("DELETE FROM gpotb018 WHERE CodeUtilisateur = :usr");
            $stmt->execute([':usr' => $codeUtilisateur]);

            // Insère les nouvelles affectations
            foreach ($codeGroupes as $codeGroupe) {
                $code = CodeGenerator::generate('gpotb018', 'UGR', $this->db);
                $stmt = $this->db->prepare("
                    INSERT INTO gpotb018 (CodeUtilisateurGroupe, CodeUtilisateur, CodeGroupe, DateAffectation)
                    VALUES (:code, :usr, :grp, NOW())
                ");
                $stmt->execute([
                    ':code' => $code,
                    ':usr'  => $codeUtilisateur,
                    ':grp'  => $codeGroupe,
                ]);
            }

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}
