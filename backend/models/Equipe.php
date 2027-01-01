<?php
// Requêtes SQL sur les équipes
class Equipe
{
    private const BASE_SELECT = "SELECT e.*, e.id_equipe AS id, e.nom_equipe AS nom, c.nom AS coach_nom,
                       (SELECT COUNT(DISTINCT a.id_joueur) FROM affectation a
                        WHERE a.id_equipe = e.id_equipe 
                        AND a.date_fin IS NULL) AS nb_joueurs,
                       (SELECT COUNT(DISTINCT a.id_joueur) FROM affectation a
                        JOIN joueur j ON j.id_joueur = a.id_joueur
                        JOIN poste p ON p.id_post = j.id_post
                        WHERE a.id_equipe = e.id_equipe 
                        AND a.date_fin IS NULL 
                        AND p.nom_post = 'Gardien') AS nb_gardiens,
                       (SELECT COUNT(DISTINCT a.id_joueur) FROM affectation a
                        WHERE a.id_equipe = e.id_equipe 
                        AND a.date_fin IS NULL
                        AND NOT EXISTS (
                            SELECT 1 FROM blessure b
                            WHERE b.id_joueur = a.id_joueur AND b.date_fin IS NULL
                        )) AS nb_joueurs_valides,
                       (SELECT COUNT(DISTINCT a.id_joueur) FROM affectation a
                        JOIN joueur j ON j.id_joueur = a.id_joueur
                        JOIN poste p ON p.id_post = j.id_post
                        WHERE a.id_equipe = e.id_equipe 
                        AND a.date_fin IS NULL 
                        AND p.nom_post = 'Gardien'
                        AND NOT EXISTS (
                            SELECT 1 FROM blessure b
                            WHERE b.id_joueur = a.id_joueur AND b.date_fin IS NULL
                        )) AS nb_gardiens_valides
                FROM equipe e
                LEFT JOIN coach c ON c.id_coach = e.id_coach";

    /** Récupère toutes les équipes (ou uniquement celles d'un coach), avec leur nombre de joueurs. */
    public static function all(?int $coachId = null): array
    {
        if ($coachId !== null) {
            $st = Database::pdo()->prepare(self::BASE_SELECT . ' WHERE e.id_coach = ? ORDER BY e.nom_equipe');
            $st->execute([$coachId]);

            return $st->fetchAll();
        }

        return Database::pdo()->query(self::BASE_SELECT . ' ORDER BY e.nom_equipe')->fetchAll();
    }

    /** Récupère les équipes d'un coach avec assez de joueurs non blessés (et au moins un gardien non blessé). */
    public static function eligiblesPourCoach(int $coachId, int $minJoueurs = 7, int $minGardiens = 1): array
    {
        $sql = 'SELECT * FROM (' . self::BASE_SELECT . ' WHERE e.id_coach = ?) eq
                WHERE eq.nb_joueurs_valides >= ? AND eq.nb_gardiens_valides >= ?
                ORDER BY eq.nom_equipe';

        $st = Database::pdo()->prepare($sql);
        $st->execute([$coachId, $minJoueurs, $minGardiens]);

        return $st->fetchAll();
    }

    /** Récupère les équipes des autres coachs avec assez de joueurs non blessés (et au moins un gardien non blessé). */
    public static function autresCoachsEligibles(int $coachId, int $minJoueurs = 7, int $minGardiens = 1): array
    {
        $sql = 'SELECT * FROM (' . self::BASE_SELECT . ' WHERE e.id_coach <> ?) eq
                WHERE eq.nb_joueurs_valides >= ? AND eq.nb_gardiens_valides >= ?
                ORDER BY eq.coach_nom, eq.nom_equipe';

        $st = Database::pdo()->prepare($sql);
        $st->execute([$coachId, $minJoueurs, $minGardiens]);

        return $st->fetchAll();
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


    /** INSERT : crée une équipe pour le coach connecté. Retourne son id. */
    public static function creer(int $coachId, array $d): int
    {
        $pdo = Database::pdo();
        // CURDATE() = date du jour (la date de création n'est pas saisie par l'utilisateur)
        // actif = 1 : une nouvelle équipe est active par défaut
        $pdo->prepare('INSERT INTO equipe (nom_equipe, date_creation, couleur, couleur_secondaire, actif, id_coach)
                    VALUES (?, CURDATE(), ?, ?, 1, ?)')
            ->execute([$d['nom_equipe'], $d['couleur'], $d['couleur_secondaire'], $coachId]);

        return (int) $pdo->lastInsertId();
    }

    /** UPDATE : modifie le nom et les couleurs (pas la date de création). */
    public static function modifier(int $id, int $coachId, array $d): void
    {
        // Le WHERE avec id_coach garantit qu'on ne modifie que l'équipe de CE coach
        Database::pdo()
            ->prepare('UPDATE equipe SET nom_equipe = ?, couleur = ?, couleur_secondaire = ?
                    WHERE id_equipe = ? AND id_coach = ?')
            ->execute([$d['nom_equipe'], $d['couleur'], $d['couleur_secondaire'], $id, $coachId]);
    }

    /** Vrai si ce coach a déjà une équipe avec ce nom ($ignorerId = l'équipe qu'on modifie). */
    public static function nomExiste(int $coachId, string $nom, ?int $ignorerId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM equipe WHERE id_coach = ? AND nom_equipe = ?';
        $params = [$coachId, $nom];

        // En modification, l'équipe ne doit pas se comparer à elle-même
        if ($ignorerId !== null) {
            $sql .= ' AND id_equipe <> ?';
            $params[] = $ignorerId;
        }

        $st = Database::pdo()->prepare($sql);
        $st->execute($params);

        return (int) $st->fetchColumn() > 0;
    }

    /** Active (1) ou désactive (0) une équipe. Elle n'est jamais supprimée. */
    public static function definirActif(int $id, int $coachId, bool $actif): void
    {
        Database::pdo()
            ->prepare('UPDATE equipe SET actif = ? WHERE id_equipe = ? AND id_coach = ?')
            ->execute([$actif ? 1 : 0, $id, $coachId]);
    }

    /** Retire un joueur de l'équipe : on ferme son affectation (l'historique est conservé). */
    public static function retirerJoueur(int $equipeId, int $joueurId): void
    {
        Database::pdo()
            ->prepare('UPDATE affectation SET date_fin = NOW()
                    WHERE id_equipe = ? AND id_joueur = ? AND date_fin IS NULL')
            ->execute([$equipeId, $joueurId]);
    }
}
