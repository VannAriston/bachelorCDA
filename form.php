<?php
// views/etudiants/form.php — Formulaire ajout / modification
$isEdit    = isset($etudiant);
$pageTitle = $isEdit ? 'Modifier un étudiant' : 'Ajouter un étudiant';
$action    = $isEdit
    ? "/index.php?route=etudiants/update&id={$etudiant['id']}"
    : "/index.php?route=etudiants/store";

require __DIR__ . '/../layout/header.php';
?>

<div class="page-banner">
    <h1><?= $isEdit ? 'Modifier un étudiant' : 'Ajouter un étudiant' ?></h1>
</div>

<section class="section" style="max-width: 720px;">

    <form class="contact-form" method="POST" action="<?= $action ?>" enctype="multipart/form-data">

        <div class="form-row">
            <div class="form-group">
                <label for="prenom">Prénom *</label>
                <input type="text" id="prenom" name="prenom" required
                       placeholder="Prénom"
                       value="<?= htmlspecialchars($etudiant['prenom'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="nom">Nom *</label>
                <input type="text" id="nom" name="nom" required
                       placeholder="Nom"
                       value="<?= htmlspecialchars($etudiant['nom'] ?? '') ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required
                   placeholder="prenom.nom@scholia.fr"
                   value="<?= htmlspecialchars($etudiant['email'] ?? '') ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="specialite">Spécialité *</label>
                <select id="specialite" name="specialite" required>
                    <?php
                    $specialites = [
                        'Développeur Web', 'Développeur Mobile', 'Développeur Full-Stack',
                        'Développeur Back-End', 'UX/UI Designer', 'Chef de projet',
                        'Data Analyst', 'Commerce Digital', 'Marketing & Dev'
                    ];
                    foreach ($specialites as $s):
                        $sel = isset($etudiant) && $etudiant['specialite'] === $s ? 'selected' : '';
                    ?>
                        <option value="<?= $s ?>" <?= $sel ?>><?= $s ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="statut">Statut *</label>
                <select id="statut" name="statut" required>
                    <?php
                    $statuts = ['Actif', 'En alternance', 'Diplômé', 'Abandonné'];
                    foreach ($statuts as $st):
                        $sel = isset($etudiant) && $etudiant['statut'] === $st ? 'selected' : '';
                    ?>
                        <option value="<?= $st ?>" <?= $sel ?>><?= $st ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="photo">Photo
                <?php if ($isEdit && !empty($etudiant['photo'])): ?>
                    <span style="color:#888; font-weight:400;">(actuelle : <?= htmlspecialchars($etudiant['photo']) ?>)</span>
                <?php endif; ?>
            </label>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp">
            <small style="color:#888; font-size:12px;">JPG, PNG ou WEBP — max 2 Mo</small>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="linkedin">LinkedIn</label>
                <input type="url" id="linkedin" name="linkedin"
                       placeholder="https://linkedin.com/in/..."
                       value="<?= htmlspecialchars($etudiant['linkedin'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label for="github">GitHub</label>
                <input type="url" id="github" name="github"
                       placeholder="https://github.com/..."
                       value="<?= htmlspecialchars($etudiant['github'] ?? '') ?>">
            </div>
        </div>

        <div style="display:flex; gap:12px; margin-top:8px;">
            <a href="/index.php?route=etudiants/admin" class="btn btn-outline" style="flex:1; justify-content:center;">
                Annuler
            </a>
            <button type="submit" class="btn btn-primary" style="flex:1; justify-content:center;">
                <?= $isEdit ? '💾 Enregistrer les modifications' : '➕ Ajouter l\'étudiant' ?>
            </button>
        </div>

    </form>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
