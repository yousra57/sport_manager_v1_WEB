<?php

declare(strict_types=1);

final class StockageAuthCoach
{
    public static function lire(): array
    {
        return self::acceder();
    }

    public static function modifier(callable $modifier): mixed
    {
        return self::acceder($modifier);
    }

    private static function acceder(?callable $modifier = null): mixed
    {
        $dossier = getenv('AUTH_COACH_DATA_DIR') ?: __DIR__ . '/data/auth-coach';
        if (!is_dir($dossier) && !@mkdir($dossier, 0700, true) && !is_dir($dossier)) {
            throw new RuntimeException('Impossible de créer le dossier de stockage de l’authentification coach.');
        }

        $verrou = fopen($dossier . '/etat.lock', 'c');
        if ($verrou === false) {
            throw new RuntimeException('Impossible d’ouvrir le verrou de l’authentification coach.');
        }

        try {
            if (!flock($verrou, $modifier === null ? LOCK_SH : LOCK_EX)) {
                throw new RuntimeException('Impossible de verrouiller le stockage de l’authentification coach.');
            }

            $fichier = $dossier . '/etat.json';
            clearstatcache(true, $fichier);
            $etat = ['fenetre' => null, 'tentatives' => [], 'sessions' => []];
            if (file_exists($fichier)) {
                $json = file_get_contents($fichier);
                if ($json === false) {
                    throw new RuntimeException('Impossible de lire le stockage de l’authentification coach.');
                }
                $etat = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
            }

            if ($modifier === null) {
                return $etat;
            }

            $avant = $etat;
            $resultat = $modifier($etat);
            if ($etat !== $avant) {
                self::enregistrer($fichier, $etat);
            }
            return $resultat;
        } finally {
            fclose($verrou);
        }
    }

    private static function enregistrer(string $fichier, array $etat): void
    {
        // Le fichier de verrou reste en place pendant le remplacement de l’état.
        $json = json_encode($etat, JSON_THROW_ON_ERROR);
        $temporaire = $fichier . '.' . bin2hex(random_bytes(8)) . '.tmp';
        try {
            if (file_put_contents($temporaire, $json) !== strlen($json) || !rename($temporaire, $fichier)) {
                throw new RuntimeException('Impossible d’enregistrer le stockage de l’authentification coach.');
            }
        } finally {
            if (is_file($temporaire)) {
                unlink($temporaire);
            }
        }
    }
}
