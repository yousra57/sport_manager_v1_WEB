<?php
/*
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$operation = $argv[1] ?? '';
$identifiant = trim($argv[2] ?? '');
$nom = trim($argv[3] ?? '');
if (($operation !== 'creer' && $operation !== 'reinitialiser')
    || $identifiant === '' || mb_strlen($identifiant) > 50
    || ($operation === 'creer' && ($nom === '' || mb_strlen($nom) > 100))) {
    fwrite(STDERR, "Usage : php backend/database/mot_de_passe_coach.php creer IDENTIFIANT \"NOM\"\n");
    fwrite(STDERR, "     ou php backend/database/mot_de_passe_coach.php reinitialiser IDENTIFIANT\n");
    exit(1);
}

require_once dirname(__DIR__) . '/bootstrap.php';

$pdo = null;
try {
    $motDePasse = bin2hex(random_bytes(16));
    $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
    $pdo = Database::pdo();
    $pdo->beginTransaction();
    if ($operation === 'creer') {
        $requete = $pdo->prepare('INSERT INTO coach (nom, identifiant, mot_de_passe_hash) VALUES (?, ?, ?)');
        $requete->execute([$nom, $identifiant, $hash]);
    } else {
        $requete = $pdo->prepare('SELECT id_coach FROM coach WHERE identifiant = ? FOR UPDATE');
        $requete->execute([$identifiant]);
        $coachId = $requete->fetchColumn();
        if ($coachId === false) {
            $pdo->rollBack();
            fwrite(STDERR, "Coach introuvable.\n");
            exit(1);
        }
        $requete = $pdo->prepare('UPDATE coach SET mot_de_passe_hash = ? WHERE id_coach = ?');
        $requete->execute([$hash, $coachId]);
        $requete = $pdo->prepare('DELETE FROM coach_session WHERE id_coach = ?');
        $requete->execute([$coachId]);
    }
    $pdo->commit();
    fwrite(STDOUT, "Mot de passe pour {$identifiant} : {$motDePasse}\n");
} catch (Throwable $erreur) {
    if ($pdo !== null && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $message = $erreur instanceof PDOException && (int) ($erreur->errorInfo[1] ?? 0) === 1062
        ? "Cet identifiant existe déjà.\n"
        : "Opération impossible. Vérifier la base, sa configuration et la migration auth_coach.sql.\n";
    fwrite(STDERR, $message);
    exit(1);
}
*/
