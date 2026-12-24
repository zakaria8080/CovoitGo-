<?php 


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - CovoitGo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">

<main class="auth-layout">

    <section class="auth-side">

        <a href="index.php" class="logo logo-light">
            covoit<span>go</span><small>.</small>
        </a>

        <div class="auth-side-content">

            <span class="section-label light-label">REJOIGNEZ NOTRE COMMUNAUTÉ</span>

            <h1>
                De nouvelles routes.
                <span>De nouvelles histoires.</span>
            </h1>

            <p>
                Créez votre compte et découvrez une autre façon
                de voyager, plus simple, plus économique et plus humaine.
            </p>

            <div class="auth-benefits">
                <div><span>✓</span> Trouvez facilement vos trajets</div>
                <div><span>✓</span> Réservez vos places en quelques clics</div>
                <div><span>✓</span> Partagez vos expériences</div>
            </div>

        </div>

        <p class="auth-copyright">© 2026 CovoitGo. Tous droits réservés.</p>

    </section>

    <section class="auth-main">

        <div class="auth-box register-box">

            <a href="index.php" class="back-home">← Retour à l'accueil</a>

            <div class="auth-title">
                <span class="section-label">INSCRIPTION GRATUITE</span>
                <h2>Créer votre compte</h2>
                <p>Rejoignez la communauté CovoitGo dès aujourd'hui.</p>
            </div>

            <form action="" method="POST">

                <div class="form-field">
                    <label for="name">Nom complet</label>
                    <input type="text" id="name" name="name"
                           placeholder="Votre nom complet"
                           autocomplete="name" required>
                </div>

                <div class="form-field">
                    <label for="email">Adresse email</label>
                    <input type="email" id="email" name="email"
                           placeholder="exemple@email.com"
                           autocomplete="email" required>
                </div>

                <div class="form-field">
                    <label for="phone">Numéro de téléphone</label>
                    <input type="tel" id="phone" name="phone"
                           placeholder="06XXXXXXXX"
                           autocomplete="tel" required>
                </div>

                <div class="form-field">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password"
                           placeholder="Créer un mot de passe"
                           autocomplete="new-password"
                           minlength="8" required>
                    <small class="input-help">Minimum 8 caractères.</small>
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Créer mon compte <span>→</span>
                </button>

            </form>

            <p class="auth-bottom-text">
                Vous avez déjà un compte ?
                <a href="login.php">Se connecter</a>
            </p>

        </div>

    </section>

</main>

</body>
</html>
