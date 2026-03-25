<?php // views/etudiants/liste.php — Affichage de la liste des étudiants ?>

<div class="admin-header">
    <h2>👥 Étudiants de la promo
        <span style="font-size:14px; font-weight:400; color:#888; margin-left:8px;">
            <?= count($etudiants) ?> étudiant<?= count($etudiants) > 1 ? 's' : '' ?>
        </span>
    </h2>
    <a href="Administration.php?action=ajouter" class="btn btn-primary">+ Ajouter un étudiant</a>
</div>

<?php if (empty($etudiants)): ?>
    <div style="text-align:center; padding:60px 20px; color:#888;">
        <div style="font-size:48px; margin-bottom:16px;">👥</div>
        <p style="font-size:16px; margin-bottom:12px;">Aucun étudiant enregistré.</p>
        <a href="Administration.php?action=ajouter" class="btn btn-primary">Ajouter le premier étudiant</a>
    </div>
<?php else: ?>

    <div class="student-list">
        <?php foreach ($etudiants as $e): ?>
        <div class="student-row">

            <!-- Avatar -->
            <div class="student-avatar">
                <?php if (!empty($e['photo'])): ?>
                    <img src="Assets/eleves/<?= htmlspecialchars($e['photo']) ?>"
                         alt="<?= htmlspecialchars($e['prenom']) ?>"
                         onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                    <div class="avatar-initials" style="display:none;">
                        <?= strtoupper(substr($e['prenom'],0,1) . substr($e['nom'],0,1)) ?>
                    </div>
                <?php else: ?>
                    <div class="avatar-initials">
                        <?= strtoupper(substr($e['prenom'],0,1) . substr($e['nom'],0,1)) ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Nom + spécialité -->
            <div class="student-main">
                <div class="student-name"><?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?></div>
                <div class="student-specialite"><?= htmlspecialchars($e['specialite']) ?></div>
            </div>

            <!-- Email -->
            <div class="student-email">
                <span class="info-label">Email</span>
                <a href="mailto:<?= htmlspecialchars($e['email']) ?>"><?= htmlspecialchars($e['email']) ?></a>
            </div>

            <!-- Liens -->
            <div class="student-links">
                <?php if (!empty($e['linkedin'])): ?>
                    <a href="<?= htmlspecialchars($e['linkedin']) ?>" target="_blank"
                       class="student-link linkedin-link" title="LinkedIn">
                        <i class="fa-brands fa-linkedin-in"></i>
                    </a>
                <?php endif; ?>
                <?php if (!empty($e['github'])): ?>
                    <a href="<?= htmlspecialchars($e['github']) ?>" target="_blank"
                       class="student-link github-link" title="GitHub">
                        <i class="fa-brands fa-github"></i>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Statut -->
            <div class="student-statut">
                <span class="badge <?= $e['statut'] === 'Actif' ? 'badge-active' : 'badge-violet' ?>">
                    <?= htmlspecialchars($e['statut']) ?>
                </span>
            </div>

            <!-- Actions -->
            <div class="student-actions">
                <a href="Administration.php?action=modifier&id=<?= $e['id'] ?>"
                   class="btn-action btn-edit">
                    <i class="fa-solid fa-pen"></i> Modifier
                </a>
                <a href="Administration.php?action=supprimer&id=<?= $e['id'] ?>"
                   class="btn-action btn-delete"
                   onclick="return confirm('Supprimer <?= htmlspecialchars($e['prenom'] . ' ' . $e['nom']) ?> ?')">
                    <i class="fa-solid fa-trash"></i>
                </a>
            </div>

        </div>
        <?php endforeach; ?>
    </div>

<?php endif; ?>
