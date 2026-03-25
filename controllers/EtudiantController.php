<?php
// ============================================================
//  controllers/EtudiantController.php
// ============================================================
require_once __DIR__ . '/../models/Etudiant.php';

class EtudiantController
{
    private Etudiant $model;

    public function __construct()
    {
        $this->model = new Etudiant();
    }

    public function handleRequest(): void
    {
        $action   = $_GET['action'] ?? 'liste';
        $id       = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $success  = '';
        $error    = '';
        $editData = null;

        // SUPPRIMER
        if ($action === 'supprimer' && $id) {
            if ($this->model->delete($id)) {
                $success = "Étudiant supprimé avec succès.";
            } else {
                $error = "Erreur lors de la suppression.";
            }
            $action = 'liste';
        }

        // AJOUTER (POST)
        if ($action === 'ajouter' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->valider($_POST);
                $this->model->create($_POST);
                $success = "Étudiant ajouté avec succès.";
                $action  = 'liste';
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        // MODIFIER — chargement (GET)
        if ($action === 'modifier' && $id && $_SERVER['REQUEST_METHOD'] === 'GET') {
            $editData = $this->model->findById($id);
            if (!$editData) {
                $error  = "Étudiant introuvable.";
                $action = 'liste';
            }
        }

        // MODIFIER — sauvegarde (POST)
        if ($action === 'modifier' && $id && $_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $this->valider($_POST);
                $existing = $this->model->findById($id);
                $_POST['photo'] = empty($_POST['photo']) ? ($existing['photo'] ?? null) : $_POST['photo'];
                $this->model->update($id, $_POST);
                $success = "Étudiant modifié avec succès.";
                $action  = 'liste';
            } catch (Exception $e) {
                $error    = $e->getMessage();
                $editData = $_POST;
            }
        }

        $etudiants = $this->model->findAll();

        // Charge la vue correspondante
        if ($action === 'ajouter' || ($action === 'modifier' && $editData)) {
            require __DIR__ . '/../views/etudiants/form.php';
        } else {
            require __DIR__ . '/../views/etudiants/liste.php';
        }
    }

    private function valider(array $data): void
    {
        if (empty($data['prenom']) || empty($data['nom']) || empty($data['email'])) {
            throw new Exception("Prénom, nom et email sont obligatoires.");
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email invalide.");
        }
    }
}
