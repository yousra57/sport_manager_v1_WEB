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
}
