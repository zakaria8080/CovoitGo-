<?php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="CovoitGo, trouvez et partagez vos trajets partout au Maroc.">
    <title>CovoitGo - Voyagez ensemble</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="site-header">
    <div class="container header-inner">

        <a href="index.php" class="logo">
            covoit<span>go</span><small>.</small>
        </a>

        <nav class="main-nav">
            <a href="index.php" class="nav-active">Accueil</a>
            <a href="#how-it-works">Comment ça marche</a>
            <a href="#advantages">Avantages</a>
        </nav>

        <div class="header-actions">
            <a href="login.php" class="login-link">Connexion</a>
            <a href="register.php" class="btn btn-primary">Créer un compte <span>↗</span></a>
        </div>

    </div>
</header>

<main>

    <!-- HERO -->

    <section class="hero">
        <div class="container hero-grid">

            <div class="hero-content">

                <div class="eyebrow">
                    <span class="eyebrow-dot"></span>
                    LE COVOITURAGE AU MAROC
                </div>

                <h1>
                    La route est plus belle
                    <span>quand on la partage.</span>
                </h1>

                <p class="hero-description">
                    Voyagez autrement. Trouvez des conducteurs,
                    partagez les frais et découvrez de nouvelles
                    destinations partout au Maroc.
                </p>

                <div class="hero-actions">
                    <a href="#search" class="btn btn-primary btn-large">
                        Trouver un trajet <span>→</span>
                    </a>

                    <a href="register.php" class="btn btn-text">
                        Devenir membre <span>↗</span>
                    </a>
                </div>

                <div class="hero-trust">
                    <div class="trust-icon">✓</div>
                    <p>Simple, économique et convivial.</p>
                </div>

            </div>

            <div class="hero-visual">

                <div class="hero-photo">
                    <div class="photo-overlay"></div>

                    <div class="floating-label">
                        <span class="floating-icon">✦</span>
                        <div>
                            <strong>Voyagez ensemble</strong>
                            <small>Partagez chaque kilomètre</small>
                        </div>
                    </div>

                    <div class="destination-card">
                        <div class="destination-top">
                            <span>DESTINATION POPULAIRE</span>
                            <span class="destination-status">● Disponible</span>
                        </div>

                        <div class="route">
                            <div class="route-point">
                                <span class="route-dot"></span>
                                <div>
                                    <small>Départ</small>
                                    <strong>Agadir</strong>
                                </div>
                            </div>

                            <div class="route-line"></div>

                            <div class="route-point">
                                <span class="route-dot route-end"></span>
                                <div>
                                    <small>Arrivée</small>
                                    <strong>Marrakech</strong>
                                </div>
                            </div>
                        </div>

                        <div class="destination-bottom">
                            <span>À partir de</span>
                            <strong>100 <small>DH</small></strong>
                        </div>
                    </div>
                </div>

                <div class="visual-decoration"></div>

            </div>

        </div>
    </section>

    <!-- SEARCH -->

    <section class="search-section" id="search">
        <div class="container">

            <div class="search-card">

                <div class="search-heading">
                    <div>
                        <span class="section-label">VOTRE PROCHAIN VOYAGE</span>
                        <h2>Où souhaitez-vous aller ?</h2>
                    </div>
                    <span class="search-decoration">⌕</span>
                </div>

                <form action="recherche.php" method="GET" class="search-form">

                    <div class="search-field">
                        <label for="departure">Ville de départ</label>
                        <div class="input-with-icon">
                            <span>◎</span>
                            <input type="text" id="departure" name="departure"
                                   placeholder="Ex : Agadir" required>
                        </div>
                    </div>

                    <div class="search-field">
                        <label for="destination">Destination</label>
                        <div class="input-with-icon">
                            <span>⌖</span>
                            <input type="text" id="destination" name="destination"
                                   placeholder="Ex : Marrakech" required>
                        </div>
                    </div>

                    <div class="search-field">
                        <label for="date">Date du voyage</label>
                        <div class="input-with-icon">
                            <span>▦</span>
                            <input type="date" id="date" name="date">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary search-button">
                        Rechercher <span>→</span>
                    </button>

                </form>

            </div>

        </div>
    </section>

    <!-- ADVANTAGES -->

    <section class="section advantages" id="advantages">
        <div class="container">

            <div class="section-heading">
                <span class="section-label">POURQUOI COVOITGO ?</span>
                <h2>Plus qu'un trajet,<br>une meilleure façon de voyager.</h2>
                <p>Nous rendons le covoiturage simple et accessible à tous.</p>
            </div>

            <div class="advantage-grid">

                <article class="advantage-card">
                    <div class="advantage-icon">↗</div>
                    <h3>Économisez davantage</h3>
                    <p>Partagez les frais de déplacement et profitez de voyages plus économiques.</p>
                    <span class="card-number">01</span>
                </article>

                <article class="advantage-card">
                    <div class="advantage-icon">◎</div>
                    <h3>Voyagez facilement</h3>
                    <p>Recherchez votre destination et trouvez un trajet adapté à vos besoins.</p>
                    <span class="card-number">02</span>
                </article>

                <article class="advantage-card">
                    <div class="advantage-icon">✧</div>
                    <h3>Une communauté de confiance</h3>
                    <p>Consultez les profils et les avis pour voyager plus sereinement.</p>
                    <span class="card-number">03</span>
                </article>

            </div>

        </div>
    </section>

    <!-- HOW IT WORKS -->

    <section class="section how-section" id="how-it-works">
        <div class="container how-grid">

            <div class="how-intro">
                <span class="section-label">C'EST TRÈS SIMPLE</span>
                <h2>Trois étapes.<br>Un nouveau départ.</h2>
                <p>
                    Quelques clics suffisent pour trouver votre prochain
                    trajet ou partager votre voiture avec d'autres voyageurs.
                </p>

                <a href="register.php" class="btn btn-primary">
                    Commencer maintenant →
                </a>
            </div>

            <div class="steps">

                <div class="step">
                    <div class="step-number">01</div>
                    <div>
                        <h3>Créez votre compte</h3>
                        <p>Inscrivez-vous gratuitement avec vos informations personnelles.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">02</div>
                    <div>
                        <h3>Trouvez votre trajet</h3>
                        <p>Choisissez votre ville de départ, votre destination et votre date.</p>
                    </div>
                </div>

                <div class="step">
                    <div class="step-number">03</div>
                    <div>
                        <h3>Réservez votre place</h3>
                        <p>Choisissez un trajet disponible et préparez votre voyage.</p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <!-- CTA -->

    <section class="cta-section">
        <div class="container cta-content">
            <div>
                <span class="section-label light-label">VOTRE VOYAGE COMMENCE ICI</span>
                <h2>Prêt à prendre la route ?</h2>
                <p>Rejoignez CovoitGo et voyagez autrement.</p>
            </div>

            <a href="register.php" class="btn btn-white">
                Créer mon compte <span>→</span>
            </a>
        </div>
    </section>

</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <a href="index.php" class="logo">
            covoit<span>go</span><small>.</small>
        </a>
        <p>© 2026 CovoitGo. Tous droits réservés.</p>
        <a href="login.php">Espace membre ↗</a>
    </div>
</footer>

</body>
</html>
