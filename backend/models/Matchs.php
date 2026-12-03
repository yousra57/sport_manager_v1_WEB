<?php

class Matchs
{
    public static function tousLesMatchs(?int $coachId = null): array
    {
        $sql = "SELECT m.*, dom.nom_equipe AS equipe_domicile, ext.nom_equipe AS equipe_exterieure
                FROM matchs m
                JOIN equipe dom ON dom.id_equipe = m.id_equipe
                JOIN equipe ext ON ext.id_equipe = m.id_equipe_1
                WHERE m.status = 'termine'";

        if ($coachId !== null) {
            $st = Database::pdo()->prepare(
                $sql . ' AND dom.id_coach = ? AND ext.id_coach = ? ORDER BY m.date_match DESC, m.id_match DESC'
            );
            $st->execute([$coachId, $coachId]);

            return $st->fetchAll();
        }

        return Database::pdo()
            ->query($sql . ' ORDER BY m.date_match DESC, m.id_match DESC')
            ->fetchAll();
    }

    // pour la reinitialisation de la liste des matchs (uniquement ceux du coach si précisé)
    public static function reinitialiserMatchs(?int $coachId = null): void
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            if ($coachId !== null) {
                $stmt = $pdo->prepare(
                    'DELETE p FROM participer p
                     JOIN matchs m ON m.id_match = p.id_match
                     JOIN equipe dom ON dom.id_equipe = m.id_equipe
                     JOIN equipe ext ON ext.id_equipe = m.id_equipe_1
                     WHERE dom.id_coach = ? AND ext.id_coach = ?'
                );
                $stmt->execute([$coachId, $coachId]);

                $stmt = $pdo->prepare(
                    'DELETE m FROM matchs m
                     JOIN equipe dom ON dom.id_equipe = m.id_equipe
                     JOIN equipe ext ON ext.id_equipe = m.id_equipe_1
                     WHERE dom.id_coach = ? AND ext.id_coach = ?'
                );
                $stmt->execute([$coachId, $coachId]);
            } else {
                $pdo->exec('DELETE FROM participer');
                $pdo->exec('DELETE FROM matchs');
            }
            $pdo->commit();
        } catch (Throwable $erreur) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $erreur;
        }
    }

    public static function supprimerMatchsSelectionnes(array $ids, ?int $coachId = null): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn(int $id): bool => $id > 0)));
        if ($ids === []) {
            return;
        }

        $pdo = Database::pdo();
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $pdo->beginTransaction();
        try {
            if ($coachId !== null) {
                $params = [...$ids, $coachId, $coachId];

                $stmt = $pdo->prepare(
                    "DELETE p FROM participer p
                     JOIN matchs m ON m.id_match = p.id_match
                     JOIN equipe dom ON dom.id_equipe = m.id_equipe
                     JOIN equipe ext ON ext.id_equipe = m.id_equipe_1
                     WHERE m.id_match IN ($placeholders) AND m.status = 'termine' AND dom.id_coach = ? AND ext.id_coach = ?"
                );
                $stmt->execute($params);

                $stmt = $pdo->prepare(
                    "DELETE m FROM matchs m
                     JOIN equipe dom ON dom.id_equipe = m.id_equipe
                     JOIN equipe ext ON ext.id_equipe = m.id_equipe_1
                     WHERE m.id_match IN ($placeholders) AND m.status = 'termine' AND dom.id_coach = ? AND ext.id_coach = ?"
                );
                $stmt->execute($params);
            } else {
                $stmt = $pdo->prepare("DELETE FROM participer WHERE id_match IN ($placeholders)");
                $stmt->execute($ids);
                $stmt = $pdo->prepare("DELETE FROM matchs WHERE id_match IN ($placeholders) AND status = 'termine'");
                $stmt->execute($ids);
            }
            $pdo->commit();
        } catch (Throwable $erreur) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $erreur;
        }
    }

    private static function compterMatchs(string $conditionExtra, ?int $coachId = null): int
    {
        $where = "m.status = 'termine'" . ($conditionExtra !== '' ? ' AND ' . $conditionExtra : '');

        if ($coachId !== null) {
            $st = Database::pdo()->prepare(
                "SELECT COUNT(*)
                 FROM matchs m
                 JOIN equipe dom ON dom.id_equipe = m.id_equipe
                 JOIN equipe ext ON ext.id_equipe = m.id_equipe_1
                 WHERE $where AND dom.id_coach = ? AND ext.id_coach = ?"
            );
            $st->execute([$coachId, $coachId]);

            return (int) $st->fetchColumn();
        }

        return (int) Database::pdo()->query("SELECT COUNT(*) FROM matchs m WHERE $where")->fetchColumn();
    }

    // recupere le nombre des matchs joue
    public static function countMatch(?int $coachId = null): int
    {
        return self::compterMatchs('', $coachId);
    }

    // recupere le nombre des matchs nuls
    public static function matchNuls(?int $coachId = null): int
    {
        return self::compterMatchs('m.score_dom = m.score_ext', $coachId);
    }

    // recupere le nombre des matchs gagne
    public static function matchGagne(?int $coachId = null): int
    {
        return self::compterMatchs('m.score_dom > m.score_ext', $coachId);
    }

    // recupere le nombre des matchs perdu
    public static function matchPerdu(?int $coachId = null): int
    {
        return self::compterMatchs('m.score_dom < m.score_ext', $coachId);
    }

    // recupere les 4 derniers matchs joues
    public static function latestMatchs(?int $coachId = null): array
    {
        $sql = "SELECT m.*, dom.nom_equipe AS equipe_domicile, ext.nom_equipe AS equipe_exterieure
                FROM matchs m
                JOIN equipe dom ON dom.id_equipe = m.id_equipe
                JOIN equipe ext ON ext.id_equipe = m.id_equipe_1
                WHERE m.status = 'termine'";

        if ($coachId !== null) {
            $st = Database::pdo()->prepare(
                $sql . ' AND dom.id_coach = ? AND ext.id_coach = ? ORDER BY m.date_match DESC, m.id_match DESC LIMIT 4'
            );
            $st->execute([$coachId, $coachId]);

            return $st->fetchAll();
        }

        return Database::pdo()
            ->query($sql . ' ORDER BY m.date_match DESC, m.id_match DESC LIMIT 4')
            ->fetchAll();
    }

    // pour la simulation d'un match
    public static function matchSimul(int $idDomicile, int $idExterieur, ?int $coachId = null): array
    {
        if ($idDomicile === $idExterieur) {
            throw new InvalidArgumentException('Choisir deux équipes différentes.');
        }

        $scoreDom = random_int(0, 9);
        $scoreExt = random_int(0, 9);

        $pdo = Database::pdo();
        $pdo->beginTransaction();

        try {
            if ($coachId !== null) {
                $verif = $pdo->prepare(
                    'SELECT COUNT(*) FROM equipe WHERE id_equipe IN (?, ?) AND id_coach = ?'
                );
                $verif->execute([$idDomicile, $idExterieur, $coachId]);
                if ((int) $verif->fetchColumn() !== 2) {
                    throw new InvalidArgumentException('Les équipes sélectionnées doivent appartenir à votre espace.');
                }
            }

            $stmt = $pdo->prepare(
                "INSERT INTO matchs (date_prevue, date_match, score_dom, score_ext, status, id_equipe, id_equipe_1)
                 VALUES (NOW(), NOW(), ?, ?, 'termine', ?, ?)"
            );
            $stmt->execute([$scoreDom, $scoreExt, $idDomicile, $idExterieur]);

            $blesses = Blessure::genBlessure($pdo, $idDomicile);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }

        return [
            'score_dom' => $scoreDom,
            'score_ext' => $scoreExt,
            'blesses' => $blesses,
        ];
    }
}
