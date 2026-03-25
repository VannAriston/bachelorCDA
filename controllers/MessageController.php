<?php
// ============================================================
//  controllers/MessageController.php
//  Contrôleur — gestion des messages de contact
// ============================================================

require_once __DIR__ . '/../models/Message.php';

class MessageController
{
    private Message $model;

    public function __construct()
    {
        $this->model = new Message();
    }

    // ── Formulaire de contact (vue publique) ─────────────────
    public function index(): void
    {
        $success = $_SESSION['success'] ?? null;
        $error   = $_SESSION['error']   ?? null;
        unset($_SESSION['success'], $_SESSION['error']);
        require __DIR__ . '/../views/messages/index.php';
    }

    // ── Traitement envoi du formulaire (POST) ────────────────
    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('contact');
        }

        try {
            $this->model->setPrenom($_POST['prenom']   ?? '');
            $this->model->setNom($_POST['nom']         ?? '');
            $this->model->setEmail($_POST['email']     ?? '');
            $this->model->setSujet($_POST['sujet']     ?? 'autre');
            $this->model->setContenu($_POST['message'] ?? '');

            // Validation champs obligatoires
            if (
                empty($this->model->getPrenom()) ||
                empty($this->model->getNom())    ||
                empty($this->model->getContenu())
            ) {
                throw new RuntimeException("Merci de remplir tous les champs obligatoires.");
            }

            $this->model->create();
            $_SESSION['success'] = "Votre message a bien été envoyé. Nous vous répondrons rapidement !";

        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }

        $this->redirect('contact');
    }

    // ── Liste des messages (admin) ────────────────────────────
    public function admin(): void
    {
        $messages = $this->model->findAll();
        $unread   = $this->model->countUnread();
        $success  = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);
        require __DIR__ . '/../views/messages/admin.php';
    }

    // ── Marquer comme lu ─────────────────────────────────────
    public function marquerLu(int $id): void
    {
        $this->model->marquerLu($id);
        $this->redirect('messages/admin');
    }

    // ── Suppression ──────────────────────────────────────────
    public function delete(int $id): void
    {
        try {
            $this->model->delete($id);
            $_SESSION['success'] = "Message supprimé.";
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
        }
        $this->redirect('messages/admin');
    }

    // ── Redirection ──────────────────────────────────────────
    private function redirect(string $path): void
    {
        header("Location: /index.php?route=$path");
        exit;
    }
}
