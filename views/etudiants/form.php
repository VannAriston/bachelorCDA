<?php // views/etudiants/form.php — Formulaire ajout / modification ?>

<div class="admin-header">
    <h2><?= $action === 'modifier' ? '✏️ Modifier un étudiant' : '➕ Ajouter un étudiant' ?></h2>
    <a href="Administration.php" class="btn btn-outline">← Retour à la liste</a>
</div>

<form class="contact-form"
      method="POST"
      action="Administration.php?action=<?= $action ?><?= $id ? "&id=$id" : '' ?>">

    <div class="form-row">
        <div class="form-group">
            <label for="prenom">Prénom *</label>
            <input type="text" id="prenom" name="prenom" required
                   placeholder="Prénom"
                   value="<?= htmlspecialchars($editData['prenom'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="nom">Nom *</label>
            <input type="text" id="nom" name="nom" required
                   placeholder="Nom"
                   value="<?= htmlspecialchars($editData['nom'] ?? '') ?>">
        </div>
    </div>

    <div class="form-group">
        <label for="email">Email *</label>
        <input type="email" id="email" name="email" required
               placeholder="prenom.nom@scholia.fr"
               value="<?= htmlspecialchars($editData['email'] ?? '') ?>">
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="specialite">Spécialité</label>
            <select id="specialite" name="specialite">
                <?php
                $specialites = [
                    'Développeur Web', 'Développeur Mobile', 'Développeur Full-Stack',
                    'Développeur Back-End', 'UX/UI Designer', 'Chef de projet',
                    'Data Analyst', 'Commerce Digital', 'Marketing & Dev'
                ];
                foreach ($specialites as $s):
                    $sel = isset($editData['specialite']) && $editData['specialite'] === $s ? 'selected' : '';
                ?>
                    <option value="<?= $s ?>" <?= $sel ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label for="statut">Statut</label>
            <select id="statut" name="statut">
                <?php foreach (['Actif', 'En alternance', 'Diplômé', 'Abandonné'] as $st):
                    $sel = isset($editData['statut']) && $editData['statut'] === $st ? 'selected' : '';
                ?>
                    <option value="<?= $st ?>" <?= $sel ?>><?= $st ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-row">
        <div class="form-group">
            <label for="linkedin">LinkedIn</label>
            <input type="url" id="linkedin" name="linkedin"
                   placeholder="https://linkedin.com/in/..."
                   value="<?= htmlspecialchars($editData['linkedin'] ?? '') ?>">
        </div>
        <div class="form-group">
            <label for="github">GitHub</label>
            <input type="url" id="github" name="github"
                   placeholder="https://github.com/..."
                   value="<?= htmlspecialchars($editData['github'] ?? '') ?>">
        </div>
    </div>

    <div class="form-group">
        <label for="photo">Nom du fichier photo</label>
        <input type="text" id="photo" name="photo"
               placeholder="eleve1.jpg"
               value="<?= htmlspecialchars($editData['photo'] ?? '') ?>">
        <small style="color:#888; font-size:12px;">
            Fichier à placer dans <code>Assets/eleves/</code>
        </small>
    </div>

    <div style="display:flex; gap:12px; margin-top:8px;">
        <a href="Administration.php" class="btn btn-outline" style="flex:1; justify-content:center;">
            Annuler
        </a>
        <button type="submit" class="btn btn-primary" style="flex:1; justify-content:center;">
            <?= $action === 'modifier' ? '💾 Enregistrer' : '➕ Ajouter' ?>
        </button>
    </div>

</form>
