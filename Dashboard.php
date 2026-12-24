<?php ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CovoitGo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">

<div class="dashboard-layout">

    <!-- SIDEBAR -->

    <aside class="dashboard-sidebar">

        <a href="index.php" class="logo logo-light">
            covoit<span>go</span><small>.</small>
        </a>

        <div class="sidebar-section">
            <p class="sidebar-heading">MENU PRINCIPAL</p>

            <nav class="sidebar-nav">

                <a href="Dashboard.php" class="sidebar-item active">
                    <span class="sidebar-icon">▦</span>
                    Vue d'ensemble
                </a>

                <a href="recherche.php" class="sidebar-item">
                    <span class="sidebar-icon">⌕</span>
                    Rechercher
                </a>

                <a href="#" class="sidebar-item">
                    <span class="sidebar-icon">↗</span>
                    Mes trajets
                </a>

                <a href="#" class="sidebar-item">
                    <span class="sidebar-icon">▤</span>
                    Réservations
                </a>

                <a href="#" class="sidebar-item">
                    <span class="sidebar-icon">☆</span>
                    Mes avis
                </a>

            </nav>
        </div>

        <div class="sidebar-bottom">

            <div class="sidebar-help">
                <span class="help-icon">?</span>
                <strong>Besoin d'aide ?</strong>
                <p>Nous sommes là pour vous accompagner.</p>
                <a href="mailto:support@covoitgo.com">Contacter le support ↗</a>
            </div>

            <a href="logout.php" class="sidebar-item logout-item">
                <span class="sidebar-icon">↪</span>
                Déconnexion
            </a>

        </div>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="dashboard-content">

        <header class="dashboard-topbar">

            <div class="mobile-logo">
                <a href="index.php" class="logo">
                    covoit<span>go</span><small>.</small>
                </a>
            </div>

            <div class="breadcrumb">
                Mon espace <span>/</span> Vue d'ensemble
            </div>

            <div class="dashboard-user">

                <div class="user-avatar">U</div>

                <div class="user-details">
                    <strong>Utilisateur</strong>
                    <small>Membre CovoitGo</small>
                </div>

                <span class="user-arrow">⌄</span>

            </div>

        </header>

        <div class="dashboard-inner">

            <!-- WELCOME -->

            <section class="welcome-section">

                <div>
                    <span class="section-label">VOTRE ESPACE PERSONNEL</span>
                    <h1>Bonjour, bienvenue !</h1>
                    <p>Voici un aperçu de votre activité sur CovoitGo.</p>
                </div>

                <a href="#" class="btn btn-primary">
                    + Publier un trajet
                </a>

            </section>

            <!-- STATISTICS -->

            <section class="dashboard-stats">

                <article class="dashboard-stat">
                    <div class="stat-header">
                        <span>Trajets publiés</span>
                        <div class="stat-icon">↗</div>
                    </div>

                    <h2>08</h2>
                    <p>Nombre total de vos trajets</p>
                </article>

                <article class="dashboard-stat">
                    <div class="stat-header">
                        <span>Réservations reçues</span>
                        <div class="stat-icon">▤</div>
                    </div>

                    <h2>12</h2>
                    <p>Demandes sur vos trajets</p>
                </article>

                <article class="dashboard-stat">
                    <div class="stat-header">
                        <span>Mes réservations</span>
                        <div class="stat-icon">⌑</div>
                    </div>

                    <h2>05</h2>
                    <p>Vos places réservées</p>
                </article>

            </section>

            <!-- RECENT TRIPS -->

            <section class="dashboard-panel">

                <div class="panel-header">
                    <div>
                        <span class="section-label">VOTRE ACTIVITÉ</span>
                        <h2>Mes derniers trajets</h2>
                        <p>Consultez les informations de vos trajets publiés.</p>
                    </div>

                    <a href="#" class="text-link">Voir tout →</a>
                </div>

                <div class="dashboard-table-wrap">

                    <table class="dashboard-table">

                        <thead>
                            <tr>
                                <th>TRAJET</th>
                                <th>DATE</th>
                                <th>PRIX</th>
                                <th>PLACES</th>
                                <th>STATUT</th>
                            </tr>
                        </thead>

                        <tbody>

                            <tr>
                                <td>
                                    <div class="trip-name">
                                        <strong>Agadir</strong>
                                        <span>→</span>
                                        <strong>Marrakech</strong>
                                    </div>
                                </td>
                                <td>28 Déc. 2026</td>
                                <td>100 DH</td>
                                <td>2 places</td>
                                <td><span class="table-status status-available">Disponible</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="trip-name">
                                        <strong>Agadir</strong>
                                        <span>→</span>
                                        <strong>Casablanca</strong>
                                    </div>
                                </td>
                                <td>30 Déc. 2026</td>
                                <td>150 DH</td>
                                <td>3 places</td>
                                <td><span class="table-status status-pending">En attente</span></td>
                            </tr>

                            <tr>
                                <td>
                                    <div class="trip-name">
                                        <strong>Marrakech</strong>
                                        <span>→</span>
                                        <strong>Rabat</strong>
                                    </div>
                                </td>
                                <td>02 Jan. 2027</td>
                                <td>180 DH</td>
                                <td>1 place</td>
                                <td><span class="table-status status-available">Disponible</span></td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </section>

            <!-- BOTTOM PANELS -->

            <section class="dashboard-bottom">

                <article class="dashboard-panel activity-panel">
                    <div class="panel-header">
                        <div>
                            <span class="section-label">RÉCENT</span>
                            <h2>Activité récente</h2>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon">+</div>
                        <div>
                            <strong>Nouveau trajet publié</strong>
                            <p>Agadir vers Marrakech</p>
                            <small>Il y a 2 heures</small>
                        </div>
                    </div>

                    <div class="activity-item">
                        <div class="activity-icon">▤</div>
                        <div>
                            <strong>Nouvelle réservation</strong>
                            <p>Une place demandée sur votre trajet</p>
                            <small>Hier</small>
                        </div>
                    </div>

                </article>

                <article class="dashboard-panel quick-panel">
                    <span class="section-label">ACCÈS RAPIDE</span>
                    <h2>Que souhaitez-vous faire ?</h2>

                    <a href="recherche.php" class="quick-link">
                        <span>⌕</span>
                        <div>
                            <strong>Rechercher un trajet</strong>
                            <small>Trouvez votre prochaine destination</small>
                        </div>
                        <b>→</b>
                    </a>

                    <a href="#" class="quick-link">
                        <span>↗</span>
                        <div>
                            <strong>Publier un trajet</strong>
                            <small>Partagez votre prochain voyage</small>
                        </div>
                        <b>→</b>
                    </a>

                </article>

            </section>

            <footer class="dashboard-footer">
                <p>© 2026 CovoitGo. Tous droits réservés.</p>
                <span>Voyagez ensemble, voyagez mieux.</span>
            </footer>

        </div>

    </main>

</div>

</body>
</html>
