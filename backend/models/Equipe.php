<?php
// Requêtes SQL sur les équipes
class Equipe
{
    /** Récupère toutes les équipes (ou uniquement celles d'un coach), avec leur nombre de joueurs. */
    public static function all(?int $coachId = null): array
    {
        $sql = "SELECT e.*, e.id_equipe AS id, e.nom_equipe AS nom, c.nom AS coach_nom,
                       (SELECT COUNT(DISTINCT a.id_joueur) FROM affectation a
                        WHERE a.id_equipe = e.id_equipe 
                        AND a.date_fin IS NULL) AS nb_joueurs,
                       (SELECT COUNT(DISTINCT a.id_joueur) FROM affectation a
                        JOIN joueur j ON j.id_joueur = a.id_joueur
                        JOIN poste p ON p.id_post = j.id_post
                        WHERE a.id_equipe = e.id_equipe 
                        AND a.date_fin IS NULL 
                        AND p.nom_post = 'Gardien') AS nb_gardiens
                FROM equipe e
                LEFT JOIN coach c ON c.id_coach = e.id_coach";

        if ($coachId !== null) {
            $st = Database::pdo()->prepare($sql . ' WHERE e.id_coach = ? ORDER BY e.nom_equipe');
            $st->execute([$coachId]);

            return $st->fetchAll();
        }

        return Database::pdo()->query($sql . ' ORDER BY e.nom_equipe')->fetchAll();
    }

    // fonction pour récupérer une équipe précise (optionnellement restreinte à un coach)
    public static function find(int $id, ?int $coachId = null): ?array
    {
        $sql = 'SELECT e.*, e.id_equipe AS id, e.nom_equipe AS nom, c.nom AS coach_nom
                FROM equipe e
                JOIN coach c ON c.id_coach = e.id_coach
                WHERE e.id_equipe = ?';
        $params = [$id];

        if ($coachId !== null) {
            $sql .= ' AND e.id_coach = ?';
            $params[] = $coachId;
        }

        $st = Database::pdo()->prepare($sql);
        $st->execute($params);

        return $st->fetch() ?: null;
    }

    // recupere le nombre des equipes
    public static function equipeTotal(?int $coachId = null): int
    {
        if ($coachId !== null) {
            $st = Database::pdo()->prepare('SELECT COUNT(*) FROM equipe WHERE id_coach = ?');
            $st->execute([$coachId]);

            return (int) $st->fetchColumn();
        }

        $sql = 'SELECT COUNT(*) FROM equipe';
        return (int) Database::pdo()->query($sql)->fetchColumn();
    }

    // recupere les 3 equipes les plus recemment crees + nombre de joueurs dans chaque equipe
    public static function latestEquipe(?int $coachId = null): array
    {
        $sql = 'SELECT e.*,
            (
                SELECT COUNT(DISTINCT a.id_joueur)
                FROM affectation a
                WHERE a.id_equipe = e.id_equipe
                AND a.date_fin IS NULL
            ) AS nb_joueurs
            FROM equipe e';

        if ($coachId !== null) {
            $st = Database::pdo()->prepare(
                $sql . ' WHERE e.id_coach = ? ORDER BY e.date_creation DESC, e.id_equipe DESC LIMIT 3'
            );
            $st->execute([$coachId]);

            return $st->fetchAll();
        }

        return Database::pdo()
            ->query($sql . ' ORDER BY e.date_creation DESC, e.id_equipe DESC LIMIT 3')
            ->fetchAll();
    }
}
