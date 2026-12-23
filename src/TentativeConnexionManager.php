<?php

class TentativeConnexionManager
{
    public const MAX_ECHECS = 5;

    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function compterEchecsRecents(string $mail): int
    {
        $sql = 'SELECT COUNT(*) FROM tentative_connexion
                WHERE mail = :mail
                AND date_tentative > NOW() - INTERVAL 15 MINUTE';

        $requete = $this->pdo->prepare($sql);
        $requete->execute(['mail' => $mail]);

        return (int) $requete->fetchColumn();
    }

    public function enregistrerEchec(string $mail): void
    {
        $requete = $this->pdo->prepare('INSERT INTO tentative_connexion (mail) VALUES (:mail)');
        $requete->execute(['mail' => $mail]);
    }

    public function effacerEchecs(string $mail): void
    {
        $requete = $this->pdo->prepare('DELETE FROM tentative_connexion WHERE mail = :mail');
        $requete->execute(['mail' => $mail]);
    }
}