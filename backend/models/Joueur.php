<?php
// Requêtes SQL sur les joueurs
class Joueur
{
    private const SELECT = 'SELECT j.*, j.id_joueur AS id,
                                   e.id_equipe AS equipe_id,
                                   e.nom_equipe AS equipe_nom,
                                   p.nom_post AS poste_nom,
                                   NULL AS poste_description,
                                   j.force_physique AS `force`,
                                   EXISTS (SELECT 1 FROM blessure b
                                           WHERE b.id_joueur = j.id_joueur AND b.date_fin IS NULL) AS est_blesse
                            FROM joueur j
                            JOIN poste p ON p.id_post = j.id_post
                            LEFT JOIN affectation a ON a.id_joueur = j.id_joueur AND a.date_fin IS NULL
                            LEFT JOIN equipe e ON e.id_equipe = a.id_equipe';

    /** Récupère tous les joueurs (ou uniquement ceux des équipes d'un coach), avec équipe et poste. */
    public static function all(?int $coachId = null): array
    {
        if ($coachId !== null) {
            $st = Database::pdo()->prepare(self::SELECT . ' WHERE e.id_coach = ? ORDER BY e.nom_equipe, j.numero');
            $st->execute([$coachId]);

            return $st->fetchAll();
        }

        return Database::pdo()
            ->query(self::SELECT . ' ORDER BY e.nom_equipe, j.numero')
            ->fetchAll();
    }

    /** Récupère les joueurs d'une équipe (optionnellement restreinte à un coach). */
    public static function byEquipe(int $equipeId, ?int $coachId = null): array
    {
        $sql = self::SELECT . ' WHERE e.id_equipe = ?';
        $params = [$equipeId];

        if ($coachId !== null) {
            $sql .= ' AND e.id_coach = ?';
            $params[] = $coachId;
        }

        $st = Database::pdo()->prepare($sql . ' ORDER BY j.numero');
        $st->execute($params);

        return $st->fetchAll();
    }

    /** Récupère un joueur avec son équipe, son poste et ses compétences (optionnellement restreint à un coach). */
    public static function find(int $id, ?int $coachId = null): ?array
    {
        $sql = self::SELECT . ' WHERE j.id_joueur = ?';
        $params = [$id];

        if ($coachId !== null) {
            $sql .= ' AND e.id_coach = ?';
            $params[] = $coachId;
        }

        $st = Database::pdo()->prepare($sql);
        $st->execute($params);

        return $st->fetch() ?: null;
    }

    // Récupère la liste des postes (pour la liste déroulante du formulaire) 
    public static function postes(): array
    {
        return Database::pdo()->query('SELECT id_post, nom_post FROM poste ORDER BY id_post')->fetchAll();
    }

    // Recupere le nombre des joueurs blesses
    public static function countInjured(?int $coachId = null): int
    {
        if ($coachId !== null) {
            $st = Database::pdo()->prepare(
                'SELECT COUNT(DISTINCT b.id_joueur)
                 FROM blessure b
                 JOIN affectation a ON a.id_joueur = b.id_joueur AND a.date_fin IS NULL
                 JOIN equipe e ON e.id_equipe = a.id_equipe
                 WHERE b.date_fin IS NULL AND e.id_coach = ?'
            );
            $st->execute([$coachId]);

            return (int) $st->fetchColumn();
        }

        $sql = 'SELECT COUNT(DISTINCT id_joueur) FROM blessure WHERE date_fin IS NULL';
        return (int) Database::pdo()->query($sql)->fetchColumn();
    }

    // Récupère les blessures actives les plus récentes
    public static function latestInjured(int $limit = 3, ?int $coachId = null): array
    {
        $limit = max(1, $limit);

        if ($coachId !== null) {
            $sql = "SELECT j.id_joueur, j.prenom, j.nom,
                           p.nom_post AS poste_nom,
                           e.nom_equipe AS equipe_nom,
                           b.date_debut
                    FROM blessure b
                    JOIN joueur j ON j.id_joueur = b.id_joueur
                    JOIN poste p ON p.id_post = j.id_post
                    JOIN affectation a ON a.id_joueur = j.id_joueur AND a.date_fin IS NULL
                    JOIN equipe e ON e.id_equipe = a.id_equipe
                    WHERE b.date_fin IS NULL AND e.id_coach = ?
                    ORDER BY b.date_debut DESC, b.id_blessure DESC
                    LIMIT $limit";

            $st = Database::pdo()->prepare($sql);
            $st->execute([$coachId]);

            return $st->fetchAll();
        }

        $sql = "SELECT j.id_joueur, j.prenom, j.nom,
                       p.nom_post AS poste_nom,
                       e.nom_equipe AS equipe_nom,
                       b.date_debut
                FROM blessure b
                JOIN joueur j ON j.id_joueur = b.id_joueur
                JOIN poste p ON p.id_post = j.id_post
                LEFT JOIN affectation a ON a.id_joueur = j.id_joueur AND a.date_fin IS NULL
                LEFT JOIN equipe e ON e.id_equipe = a.id_equipe
                WHERE b.date_fin IS NULL
                ORDER BY b.date_debut DESC, b.id_blessure DESC
                LIMIT $limit";

        return Database::pdo()->query($sql)->fetchAll();
    }

    // compte tous les joueurs (ou uniquement ceux des équipes du coach)
    public static function countPlayers(?int $coachId = null): int
    {
        if ($coachId !== null) {
            $st = Database::pdo()->prepare(
                'SELECT COUNT(DISTINCT a.id_joueur)
                 FROM affectation a
                 JOIN equipe e ON e.id_equipe = a.id_equipe
                 WHERE a.date_fin IS NULL AND e.id_coach = ?'
            );
            $st->execute([$coachId]);

            return (int) $st->fetchColumn();
        }

        $sql = 'SELECT COUNT(*) FROM joueur';
        return (int) Database::pdo()->query($sql)->fetchColumn();
    }


    /** ------ CRUD fonction pour le formulait d'ajout d'un joueur (et son affectation à l'équipe) => retourne son id --- */
    public static function creer(array $d): int
    {
        $pdo = Database::pdo();
        // Transaction : les 2 INSERT réussissent ensemble, ou aucun n'est enregistré
        $pdo->beginTransaction();       // l'équipe d'un joueur est dans la table affectation, pas dans joueur. Si une des deux requêtes échoue, tout est annulé
        try {
    // REQUÊTE 1) On insère le joueur. Les "?" sont remplacés par les valeurs du tableau (requête préparée : protège contre l'injection SQL)
            $pdo->prepare('INSERT INTO joueur (prenom, nom, age, numero, vitesse, endurance, technique, force_physique, id_post)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)') 
                ->execute([$d['prenom'], $d['nom'], $d['age'], $d['numero'], $d['vitesse'],
                        $d['endurance'], $d['technique'], $d['force_physique'], $d['id_post']]);
    // 2) On récupère l'id que MariaDB vient de générer pour ce joueur
            $id = (int) $pdo->lastInsertId();

    // 3) L'équipe n'est pas dans la table joueur : elle est dans "affectation". On ne l'ajoute que si une équipe a été choisie
            if ($d['id_equipe'] !== null) {
                $pdo->prepare('INSERT INTO affectation (date_debut, id_equipe, id_joueur) VALUES (NOW(), ?, ?)')
                    ->execute([$d['id_equipe'], $id]);
            }
            $pdo->commit();     // tout s'est bien passé : on valide

            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();       // une erreur : on annule tout
            throw $e;
        }
    }

    /** CRUD : formulaire modification joueur =>  modifie un joueur et change son équipe si besoin : si l'équipe change, clôture l'ancienne affectation et en ouvre une nouvelle */
    public static function modifier(int $id, array $d): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();       // l'équipe d'un joueur est dans la table affectation, pas dans joueur. Si une des deux requêtes échoue, tout est annulé
        try {
    // 1) On met à jour les infos du joueur
            $pdo->prepare('UPDATE joueur SET prenom = ?, nom = ?, age = ?, numero = ?, vitesse = ?,
                                endurance = ?, technique = ?, force_physique = ?, id_post = ?
                        WHERE id_joueur = ?')        // Le WHERE est indispensable : sans lui, tous les joueurs seraient modifiés
                ->execute([$d['prenom'], $d['nom'], $d['age'], $d['numero'], $d['vitesse'],
                        $d['endurance'], $d['technique'], $d['force_physique'], $d['id_post'], $id]);

    // 2) On cherche l'équipe actuelle du joueur (l'affectation sans date de fin)
            $st = $pdo->prepare('SELECT id_equipe FROM affectation WHERE id_joueur = ? AND date_fin IS NULL');
            $st->execute([$id]);
            $actuelle = $st->fetchColumn();         // false si le joueur n'a pas d'équipe
            $actuelle = $actuelle === false ? null : (int) $actuelle;

    // 3) Si l'équipe choisie est différente de l'équipe actuelle :
            if ($actuelle !== $d['id_equipe']) {
            // on "ferme" l'ancienne affectation (on garde l'historique au lieu de la supprimer)
                $pdo->prepare('UPDATE affectation SET date_fin = NOW() WHERE id_joueur = ? AND date_fin IS NULL')
                    ->execute([$id]);
            // puis on ouvre une nouvelle affectation vers la nouvelle équipe (si une équipe est choisie)
                if ($d['id_equipe'] !== null) {
                    $pdo->prepare('INSERT INTO affectation (date_debut, id_equipe, id_joueur) VALUES (NOW(), ?, ?)')
                        ->execute([$d['id_equipe'], $id]);
                }
            }
            $pdo->commit();          // tout s'est bien passé : on valide
        } catch (Throwable $e) {
            $pdo->rollBack();           // une erreur : on annule tout
            throw $e;
        }
    }

    /** DELETE : supprime un joueur et toutes les lignes qui dépendent de lui. */
    public static function supprimer(int $id): void
    {
        $pdo = Database::pdo();

        // Transaction : si une suppression échoue, aucune n'est faite.
        $pdo->beginTransaction();
        try {
            // Les autres tables pointent vers le joueur (clés étrangères).
            // MariaDB refuse de supprimer le joueur tant qu'elles contiennent ses lignes,
            // donc on supprime d'abord ces lignes "enfants"...

            // 1) ses participations aux matchs
            $pdo->prepare('DELETE FROM participer WHERE id_joueur = ?')->execute([$id]);

            // 2) ses blessures
            $pdo->prepare('DELETE FROM blessure WHERE id_joueur = ?')->execute([$id]);

            // 3) son historique d'équipes
            $pdo->prepare('DELETE FROM affectation WHERE id_joueur = ?')->execute([$id]);

            // 4) ... puis le joueur lui-même
            $pdo->prepare('DELETE FROM joueur WHERE id_joueur = ?')->execute([$id]);

            $pdo->commit();   // tout s'est bien passé : on valide
        } catch (Throwable $e) {
            $pdo->rollBack(); // une erreur : on annule tout
            throw $e;
        }
    }
}
