<?php
/*
declare(strict_types=1);

final class AuthCoach
{
    private const DUREE_SESSION = 8 * 60 * 60;
    private const HASH_FACTICE = '$2y$10$L54dUCPKu2uI6kwgORW7EObfRt9P5.CA6TJYYGUcwJflzYy0VTzIa';

    public static function compterTentative(string $adresse): bool
    {
        $pdo = Database::pdo();
        $fenetre = intdiv(time(), 900);
        $source = hash('sha256', $adresse);
        $requete = $pdo->prepare(
            'INSERT INTO coach_connexion_limite (source_hash, fenetre, tentatives) VALUES (?, ?, 0)
             ON DUPLICATE KEY UPDATE source_hash = source_hash'
        );
        $requete->execute([$source, $fenetre]);

        $requete = $pdo->prepare(
            'UPDATE coach_connexion_limite
             SET tentatives = CASE WHEN fenetre = ? THEN tentatives + 1 ELSE 1 END, fenetre = ?
             WHERE source_hash = ? AND (fenetre < ? OR (fenetre = ? AND tentatives < 20))'
        );
        $requete->execute([$fenetre, $fenetre, $source, $fenetre, $fenetre]);

        return $requete->rowCount() === 1;
    }

    public static function connecter(string $identifiant, string $motDePasse): ?array
    {
        $pdo = Database::pdo();
        $requete = $pdo->prepare(
            'SELECT id_coach, identifiant, nom, mot_de_passe_hash FROM coach WHERE identifiant = ?'
        );
        $requete->execute([$identifiant]);
        $coach = $requete->fetch();
        $hash = $coach['mot_de_passe_hash'] ?? self::HASH_FACTICE;
        if (!password_verify($motDePasse, $hash) || $coach === false) {
            return null;
        }

        $jeton = bin2hex(random_bytes(32));
        $expiration = time() + self::DUREE_SESSION;
        $nouveauHash = password_needs_rehash($hash, PASSWORD_DEFAULT)
            ? password_hash($motDePasse, PASSWORD_DEFAULT)
            : $hash;

        $pdo->beginTransaction();
        try {
            // Verrou partagé avec la réinitialisation du mot de passe.
            $requete = $pdo->prepare('SELECT mot_de_passe_hash FROM coach WHERE id_coach = ? FOR UPDATE');
            $requete->execute([$coach['id_coach']]);
            if ($requete->fetchColumn() !== $hash) {
                $pdo->rollBack();
                return null;
            }
            if ($nouveauHash !== $hash) {
                $requete = $pdo->prepare('UPDATE coach SET mot_de_passe_hash = ? WHERE id_coach = ?');
                $requete->execute([$nouveauHash, $coach['id_coach']]);
            }
            $requete = $pdo->prepare('DELETE FROM coach_session WHERE id_coach = ? AND expire_a <= ?');
            $requete->execute([$coach['id_coach'], time()]);
            $requete = $pdo->prepare(
                'INSERT INTO coach_session (jeton_hash, id_coach, expire_a) VALUES (?, ?, ?)'
            );
            $requete->execute([hash('sha256', $jeton), $coach['id_coach'], $expiration]);
            $pdo->commit();
        } catch (Throwable $erreur) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $erreur;
        }

        unset($coach['mot_de_passe_hash']);
        return [
            'coach' => $coach,
            'jeton' => $jeton,
            'type_jeton' => 'Bearer',
            'expire_a' => gmdate(DATE_ATOM, $expiration),
        ];
    }

    public static function parJeton(string $jeton): ?array
    {
        $requete = Database::pdo()->prepare(
            'SELECT c.id_coach, c.identifiant, c.nom
             FROM coach_session s JOIN coach c ON c.id_coach = s.id_coach
             WHERE s.jeton_hash = ? AND s.expire_a > ?'
        );
        $requete->execute([hash('sha256', $jeton), time()]);

        return $requete->fetch() ?: null;
    }

    public static function deconnecter(string $jeton): void
    {
        $requete = Database::pdo()->prepare('DELETE FROM coach_session WHERE jeton_hash = ?');
        $requete->execute([hash('sha256', $jeton)]);
    }
}
*/
