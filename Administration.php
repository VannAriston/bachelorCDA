<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration – Bachelor CDA Scholia</title>
    <link rel="stylesheet" href="Style/Style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* ── Liste étudiants ── */
        .student-list { display: flex; flex-direction: column; gap: 12px; }

        .student-row {
            display: flex;
            align-items: center;
            gap: 20px;
            background: #fff;
            border: 1px solid #e8e0ff;
            border-radius: 14px;
            padding: 16px 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.25s ease;
        }
        .student-row:hover {
            border-color: #FF6B2B;
            box-shadow: 0 4px 20px rgba(255,107,43,0.12);
            transform: translateY(-2px);
        }

        /* Avatar */
        .student-avatar {
            flex-shrink: 0;
            width: 56px; height: 56px;
            border-radius: 50%;
            overflow: hidden;
            border: 2px solid #e8e0ff;
        }
        .student-avatar img { width:100%; height:100%; object-fit:cover; display:block; }
        .avatar-initials {
            width:100%; height:100%;
            background: linear-gradient(135deg, #1B0190, #7B2FBE);
            color: #fff;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 700; font-size: 18px; letter-spacing: 1px;
        }

        /* Nom + spécialité */
        .student-main { flex: 1; min-width: 160px; }
        .student-name {
            font-family: 'Syne', sans-serif;
            font-weight: 700; font-size: 15px; color: #1a1a2e; margin-bottom: 4px;
        }
        .student-specialite { font-size: 12px; color: #FF6B2B; font-weight: 500; }

        /* Email */
        .student-email { flex: 1; min-width: 180px; }
        .info-label {
            display: block; font-size: 10px; font-weight: 700;
            letter-spacing: 1.5px; text-transform: uppercase; color: #aaa; margin-bottom: 3px;
        }
        .student-email a { font-size: 13px; color: #555; text-decoration: none; transition: color 0.2s; }
        .student-email a:hover { color: #FF6B2B; }

        /* Liens sociaux */
        .student-links { display: flex; gap: 8px; flex-shrink: 0; }
        .student-link {
            width: 32px; height: 32px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 14px; color: #fff; text-decoration: none;
            transition: transform 0.2s, opacity 0.2s;
        }
        .student-link:hover { transform: translateY(-2px); opacity: 0.85; }
        .linkedin-link { background: #0A66C2; }
        .github-link   { background: #1a1a2e; }

        /* Statut + actions */
        .student-statut { flex-shrink: 0; }
        .student-actions { display: flex; gap: 8px; flex-shrink: 0; }

        .btn-action {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 14px; border-radius: 8px; font-size: 13px;
            font-family: 'Syne', sans-serif; font-weight: 600;
            text-decoration: none; cursor: pointer;
            transition: all 0.2s ease; border: none;
        }
        .btn-edit {
            background: rgba(27,1,144,0.08); color: #1B0190;
            border: 1px solid rgba(27,1,144,0.2);
        }
        .btn-edit:hover { background: #1B0190; color: #fff; }
        .btn-delete {
            background: rgba(239,68,68,0.08); color: #dc2626;
            border: 1px solid rgba(239,68,68,0.2); padding: 8px 12px;
        }
        .btn-delete:hover { background: #dc2626; color: #fff; }

        /* Alertes */
        .alert { padding: 14px 20px; border-radius: 8px; margin-bottom: 24px; font-size: 14px; font-weight: 600; }
        .alert-success { background: rgba(34,197,94,0.1); border: 1px solid rgba(34,197,94,0.4); color: #16a34a; }
        .alert-error   { background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.4); color: #dc2626; }

        @media (max-width: 768px) {
            .student-row { flex-wrap: wrap; }
            .student-email { min-width: 100%; }
        }
    </style>
</head>
<body>

    <header>
        <nav>
            <a href="Index.html" class="nav-logo">CDA · SCHOLIA</a>
            <ul>
                <li><a href="Index.html">Accueil</a></li>
                <li><a href="Presentation.html">Présentation</a></li>
                <li><a href="Promo.html">Promo</a></li>
                <li><a href="Contact.html">Contact</a></li>
                <li><a href="Administration.php" class="active">Administration</a></li>
            </ul>
        </nav>
    </header>

    <?php
    // Chargement du contrôleur
    require_once __DIR__ . '/controllers/EtudiantController.php';
    $controller = new EtudiantController();
    ?>

    <main>
        <div class="page-banner">
            <h1>Administration</h1>
            <p>Gestion des étudiants et des données de la promo</p>
        </div>

        <div class="espace">
            <section class="section">

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success">✅ <?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-error">❌ <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php $controller->handleRequest(); ?>

            </section>
        </div>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-brand">
                <div class="logo">CDA · SCHOLIA</div>
                <p>Bachelor Concepteur Développeur d'Applications — École supérieure de commerce & d'informatique de Scholia.</p>
            </div>
            <div class="footer-col"></div>
            <div class="footer-col">
                <div class="social-links">
                    <a href="https://www.tiktok.com/@scholiafr" class="social-link tiktok"><i class="fa-brands fa-tiktok"></i></a>
                    <a href="https://www.facebook.com/scholiafr" class="social-link facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="https://www.instagram.com/scholiafr/" class="social-link instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://fr.linkedin.com/company/scholiafr" class="social-link linkedin"><i class="fa-brands fa-linkedin-in"></i></a>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 <span>Bachelor CDA</span> — Scholia. Tous droits réservés.</p>
        </div>
    </footer>

</body>
</html>
