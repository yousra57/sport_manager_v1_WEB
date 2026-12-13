<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/StockageAuthCoach.php';

final class AuthCoach
{
    private const DUREE_SESSION = 8 * 60 * 60;
    private const HASH_FACTICE = '$2y$10$L54dUCPKu2uI6kwgORW7EObfRt9P5.CA6TJYYGUcwJflzYy0VTzIa';

    public static function compterTentative(string $adresse): bool
    {
        $fenetre = intdiv(time(), 180); // Fenêtre de 3 minutes.
        $source = hash('sha256', $adresse);

        return StockageAuthCoach::modifier(static function (array &$etat) use ($fenetre, $source): bool {
            if ($etat['fenetre'] === null || $etat['fenetre'] < $fenetre) {
                $etat['fenetre'] = $fenetre;
                $etat['tentatives'] = [];
            }

            $tentatives = $etat['tentatives'][$source] ?? 0;
            if ($tentatives >= 5) {
                return false;
            }

            $etat['tentatives'][$source] = $tentatives + 1;
            return true;
        });
    }

    public static function inscrire(string $nom, string $identifiant, string $motDePasse): ?array
    {
        $pdo = Database::pdo();
        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

        try {
            $requete = $pdo->prepare(
                'INSERT INTO coach (nom, identifiant, mot_de_passe_hash) VALUES (?, ?, ?)'
            );
            $requete->execute([$nom, $identifiant, $hash]);
        } catch (PDOException $erreur) {
            if ((int) ($erreur->errorInfo[1] ?? 0) === 1062) {
                return null;
            }
            throw $erreur;
        }

        return self::connecter($identifiant, $motDePasse);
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
            $pdo->commit();
        } catch (Throwable $erreur) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $erreur;
        }

        $jetonHash = hash('sha256', $jeton);
        $session = [
            'id_coach' => $coach['id_coach'],
            'expire_a' => $expiration,
            // Un changement de hash invalide les sessions liées à l’ancien mot de passe.
            'empreinte_mot_de_passe' => hash('sha256', $nouveauHash),
        ];
        StockageAuthCoach::modifier(static function (array &$etat) use ($jetonHash, $session): void {
            $maintenant = time();
            $etat['sessions'] = array_filter(
                $etat['sessions'],
                static fn (array $session): bool => $session['expire_a'] > $maintenant
            );
            $etat['sessions'][$jetonHash] = $session;
        });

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
        $session = StockageAuthCoach::lire()['sessions'][hash('sha256', $jeton)] ?? null;
        if ($session === null || $session['expire_a'] <= time()) {
            return null;
        }

        $requete = Database::pdo()->prepare(
            'SELECT id_coach, identifiant, nom, mot_de_passe_hash FROM coach WHERE id_coach = ?'
        );
        $requete->execute([$session['id_coach']]);
        $coach = $requete->fetch();
        if ($coach === false
            || !hash_equals($session['empreinte_mot_de_passe'], hash('sha256', $coach['mot_de_passe_hash']))) {
            return null;
        }

        unset($coach['mot_de_passe_hash']);
        return $coach;
    }

    public static function mettreAJourProfil(int $coachId, string $nom, string $identifiant): ?array
    {
        $pdo = Database::pdo();

        try {
            $requete = $pdo->prepare(
                'UPDATE coach SET nom = ?, identifiant = ? WHERE id_coach = ?'
            );
            $requete->execute([$nom, $identifiant, $coachId]);
        } catch (PDOException $erreur) {
            if ((int) ($erreur->errorInfo[1] ?? 0) === 1062) {
                return null;
            }
            throw $erreur;
        }

        $select = $pdo->prepare(
            'SELECT id_coach, identifiant, nom FROM coach WHERE id_coach = ?'
        );
        $select->execute([$coachId]);
        $coach = $select->fetch();

        return $coach ?: null;
    }

    public static function deconnecter(string $jeton): void
    {
        $jetonHash = hash('sha256', $jeton);
        StockageAuthCoach::modifier(static function (array &$etat) use ($jetonHash): void {
            unset($etat['sessions'][$jetonHash]);
        });
    }
}
