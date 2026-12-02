<?php

class Blessure
{
    // on genere les blessure entre 0 et 3 joueur choisi en hazard
    public static function genBlessure(PDO $pdo, int $idEquipe): array
    {
        $nb = random_int(0, 3);
        if ($nb === 0) {
            return [];
        }
    
        $sql = "SELECT j.id_joueur, j.prenom, j.nom
                FROM joueur j
                JOIN affectation a ON a.id_joueur = j.id_joueur
                WHERE a.id_equipe = ?
                  AND a.date_fin IS NULL
                  AND NOT EXISTS (
                      SELECT 1 FROM blessure b
                      WHERE b.id_joueur = j.id_joueur AND b.date_fin IS NULL
                  )
                ORDER BY RAND()
                LIMIT $nb";
    
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$idEquipe]);
        $blesses = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
        $insert = $pdo->prepare(
            'INSERT INTO blessure (date_debut, date_fin, id_joueur) VALUES (NOW(), NULL, ?)'
        );
    
        foreach ($blesses as $joueur) {
            $insert->execute([$joueur['id_joueur']]);
        }
    
        return $blesses;
    }


}
    