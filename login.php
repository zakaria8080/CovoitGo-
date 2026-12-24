<?php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - CovoitGo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">

<main class="auth-layout">

    <section class="auth-side">

        <a href="index.php" class="logo logo-light">
            covoit<span>go</span><small>.</small>
        </a>

        <div class="auth-side-content">

            <span class="section-label light-label">BIENVENUE CHEZ COVOITGO</span>

            <h1>
                Chaque voyage
                commence par
                <span>une rencontre.</span>
            </h1>

            <p>
                Retrouvez vos trajets, gérez vos réservations
                et continuez votre aventure avec notre communauté.
            </p>

            <div class="auth-quote">
                <span>“</span>
                <p>La meilleure partie du voyage, c'est aussi les personnes qu'on rencontre.</p>
            </div>

        </div>

        <p class="auth-copyright">© 2026 CovoitGo. Tous droits réservés.</p>

    </section>

    <section class="auth-main">

        <div class="auth-box">

            <a href="index.php" class="back-home">← Retour à l'accueil</a>

            <div class="auth-title">
                <span class="section-label">ESPACE MEMBRE</span>
                <h2>Heureux de vous revoir !</h2>
                <p>Connectez-vous pour continuer votre expérience.</p>
            </div>

            <form action="" method="POST">

                <div class="form-field">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email"
                           placeholder="exemple@email.com" autocomplete="email" required>
                </div>

                <div class="form-field">
                    <div class="label-row">
                        <label for="password">Mot de passe</label>
                    </div>

                    <input type="password" id="password" name="password"
                           placeholder="Entrez votre mot de passe"
                           autocomplete="current-password" required>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Se connecter <span>→</span>
                </button>

            </form>

            <div class="auth-divider">
                <span>OU</span>
            </div>

            <p class="auth-bottom-text">
                Vous n'avez pas encore de compte ?
                <a href="register.php">Créer un compte</a>
            </p>

            <div class="auth-note">
                <span>✓</span>
                Vos informations restent protégées.
            </div>

        </div>

    </section>

</main>

</body>
</html>
