<?php
// ============================================================
//  models/Message.php
//  Modèle POO — gestion des messages de contact
// ============================================================

require_once __DIR__ . '/../config/Database.php';

class Message
{
    // ── Propriétés ───────────────────────────────────────────
    private ?int    $id        = null;
    private string  $prenom    = '';
    private string  $nom       = '';
    private string  $email     = '';
    private string  $sujet     = 'autre';
    private string  $contenu   = '';
    private bool    $lu        = false;

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    // ── Getters ──────────────────────────────────────────────
    public function getId():      ?int    { return $this->id; }
    public function getPrenom():  string  { return $this->prenom; }
    public function getNom():     string  { return $this->nom; }
    public function getEmail():   string  { return $this->email; }
    public function getSujet():   string  { return $this->sujet; }
    public function getContenu(): string  { return $this->contenu; }
    public function isLu():       bool    { return $this->lu; }

    // ── Setters ──────────────────────────────────────────────
    public function setPrenom(string $prenom):   void { $this->prenom  = htmlspecialchars(trim($prenom)); }
    public function setNom(string $nom):         void { $this->nom     = htmlspecialchars(trim($nom)); }
    public function setContenu(string $contenu): void { $this->contenu = htmlspecialchars(trim($contenu)); }
    public function setLu(bool $lu):             void { $this->lu      = $lu; }

    public function setEmail(string $email): void
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Email invalide : $email");
        }
        $this->email = trim($email);
    }

    public function setSujet(string $sujet): void
    {
        $allowed = ['inscription', 'partenariat', 'info', 'autre'];
        if (!in_array($sujet, $allowed)) {
            throw new InvalidArgumentException("Sujet invalide : $sujet");
        }
        $this->sujet = $sujet;
    }

    // ── Hydratation ──────────────────────────────────────────
    public function hydrate(array $data): self
    {
        $this->id      = (int) $data['id'];
        $this->prenom  = $data['prenom'];
        $this->nom     = $data['nom'];
        $this->email   = $data['email'];
        $this->sujet   = $data['sujet'];
        $this->contenu = $data['contenu'];
        $this->lu      = (bool) $data['lu'];
        return $this;
    }

    // ════════════════════════════════════════════════════════
    //  CRUD
    // ════════════════════════════════════════════════════════

    /**
     * READ — Tous les messages (les non lus en premier)
     */
    public function findAll(): array
    {
        $sql  = "SELECT * FROM messages ORDER BY lu ASC, created_at DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * READ — Un message par son ID
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("SELECT * FROM messages WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * READ — Nombre de messages non lus
     */
    public function countUnread(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM messages WHERE lu = 0")->fetchColumn();
    }

    /**
     * CREATE — Enregistre un nouveau message
     */
    public function create(): bool
    {
        $sql = "INSERT INTO messages (prenom, nom, email, sujet, contenu)
                VALUES (:prenom, :nom, :email, :sujet, :contenu)";

        $stmt = $this->db->prepare($sql);
        $result = $stmt->execute([
            ':prenom'  => $this->prenom,
            ':nom'     => $this->nom,
            ':email'   => $this->email,
            ':sujet'   => $this->sujet,
            ':contenu' => $this->contenu,
        ]);

        if ($result) {
            $this->id = (int) $this->db->lastInsertId();
        }

        return $result;
    }

    /**
     * UPDATE — Marque un message comme lu
     */
    public function marquerLu(int $id): bool
    {
        $stmt = $this->db->prepare("UPDATE messages SET lu = 1 WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /**
     * DELETE — Supprime un message
     */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM messages WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
