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

    /** Récupère tous les joueurs (avec équipe et poste). */
    public static function all(): array
    {
        return Database::pdo()
            ->query(self::SELECT . ' ORDER BY e.nom_equipe, j.numero')
            ->fetchAll();
    }

    /** Récupère les joueurs d'une équipe. */
    public static function byEquipe(int $equipeId): array
    {
        $st = Database::pdo()->prepare(self::SELECT . ' WHERE e.id_equipe = ? ORDER BY j.numero');
        $st->execute([$equipeId]);

        return $st->fetchAll();
    }

    /** Récupère un joueur avec son équipe, son poste et ses compétences. */
    public static function find(int $id): ?array
    {
        $st = Database::pdo()->prepare(self::SELECT . ' WHERE j.id_joueur = ?');
        $st->execute([$id]);

        return $st->fetch() ?: null;
    }

    // Recup 
    public static function postes(): array
    {
        return Database::pdo()->query('SELECT id_post, nom_post FROM poste ORDER BY id_post')->fetchAll();
    }

    // Recupere le nomber des joueur blesse
    public static function countInjured(): int{
        $sql = 'SELECT COUNT(DISTINCT id_joueur) FROM blessure WHERE date_fin IS NULL';
        return(int) Database::pdo()->query($sql)->fetchColumn();
    }

    // Récupère les cinq blessures actives les plus récentes
    public static function latestInjured(int $limit = 5): array
    {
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
                LIMIT 3";

        return Database::pdo()->query($sql)->fetchAll();
    }

    //compte tous les joueur
    public static function countPlayers(): int{
        $sql = 'SELECT COUNT(*) FROM joueur';
        return (int) Database::pdo()->query($sql)->fetchColumn();
    }


    /** ------ CRUD fonction pour le formulait d'ajout d'un joueur (et son affectation à l'équipe) => retourne son id --- */
    public static function creer(array $d): int
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('INSERT INTO joueur (prenom, nom, age, numero, vitesse, endurance, technique, force_physique, id_post)
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)') // Requêtes préparées (?) : elles protègent contre l'injection SQL
                ->execute([$d['prenom'], $d['nom'], $d['age'], $d['numero'], $d['vitesse'],
                        $d['endurance'], $d['technique'], $d['force_physique'], $d['id_post']]);
            $id = (int) $pdo->lastInsertId();

            if ($d['id_equipe'] !== null) {
                $pdo->prepare('INSERT INTO affectation (date_debut, id_equipe, id_joueur) VALUES (NOW(), ?, ?)')
                    ->execute([$d['id_equipe'], $id]);
            }
            $pdo->commit();

            return $id;
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    /** CRUD : formulaire modification joueur =>  si l'équipe change, clôture l'ancienne affectation et en ouvre une nouvelle */
    public static function modifier(int $id, array $d): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE joueur SET prenom = ?, nom = ?, age = ?, numero = ?, vitesse = ?,
                                endurance = ?, technique = ?, force_physique = ?, id_post = ?
                        WHERE id_joueur = ?')
                ->execute([$d['prenom'], $d['nom'], $d['age'], $d['numero'], $d['vitesse'],
                        $d['endurance'], $d['technique'], $d['force_physique'], $d['id_post'], $id]);

            $st = $pdo->prepare('SELECT id_equipe FROM affectation WHERE id_joueur = ? AND date_fin IS NULL');
            $st->execute([$id]);
            $actuelle = $st->fetchColumn();
            $actuelle = $actuelle === false ? null : (int) $actuelle;

            if ($actuelle !== $d['id_equipe']) {
                $pdo->prepare('UPDATE affectation SET date_fin = NOW() WHERE id_joueur = ? AND date_fin IS NULL')
                    ->execute([$id]);
                if ($d['id_equipe'] !== null) {
                    $pdo->prepare('INSERT INTO affectation (date_debut, id_equipe, id_joueur) VALUES (NOW(), ?, ?)')
                        ->execute([$d['id_equipe'], $id]);
                }
            }
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}
