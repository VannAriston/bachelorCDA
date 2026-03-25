<?php
// ============================================================
//  models/Etudiant.php — Modèle POO étudiants
// ============================================================
require_once __DIR__ . '/../config/Database.php';

class Etudiant
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance();
    }

    /** READ — tous les étudiants */
    public function findAll(): array
    {
        return $this->pdo
            ->query("SELECT * FROM etudiants ORDER BY nom, prenom")
            ->fetchAll();
    }

    /** READ — un étudiant par ID */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM etudiants WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /** CREATE — ajouter un étudiant */
    public function create(array $data): bool
    {
        $sql = "INSERT INTO etudiants (prenom, nom, email, specialite, statut, photo, linkedin, github, promotion_id)
                VALUES (:prenom, :nom, :email, :specialite, :statut, :photo, :linkedin, :github, :promotion_id)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':prenom'       => htmlspecialchars(trim($data['prenom'])),
            ':nom'          => htmlspecialchars(trim($data['nom'])),
            ':email'        => trim($data['email']),
            ':specialite'   => $data['specialite'],
            ':statut'       => $data['statut'],
            ':photo'        => $data['photo']    ?? null,
            ':linkedin'     => $data['linkedin'] ?? null,
            ':github'       => $data['github']   ?? null,
            ':promotion_id' => (int)($data['promotion_id'] ?? 1),
        ]);
    }

    /** UPDATE — modifier un étudiant */
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE etudiants SET
                    prenom     = :prenom,
                    nom        = :nom,
                    email      = :email,
                    specialite = :specialite,
                    statut     = :statut,
                    photo      = :photo,
                    linkedin   = :linkedin,
                    github     = :github
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':prenom'     => htmlspecialchars(trim($data['prenom'])),
            ':nom'        => htmlspecialchars(trim($data['nom'])),
            ':email'      => trim($data['email']),
            ':specialite' => $data['specialite'],
            ':statut'     => $data['statut'],
            ':photo'      => $data['photo']    ?? null,
            ':linkedin'   => $data['linkedin'] ?? null,
            ':github'     => $data['github']   ?? null,
            ':id'         => $id,
        ]);
    }

    /** DELETE — supprimer un étudiant */
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM etudiants WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
