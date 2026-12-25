<?php
require_once 'config/database.php';

$departure = trim($_GET['departure'] ?? '');
$arrival = trim($_GET['arrival'] ?? '');

$sql = "SELECT trips.*, users.name AS driver_name
        FROM trips
        INNER JOIN users ON users.id = trips.driver_id
        WHERE trips.departure_datetime > NOW()";

$params = [];

if ($departure !== '') {
    $sql .= " AND trips.departure_city LIKE :departure";
    $params['departure'] = "%$departure%";
}

if ($arrival !== '') {
    $sql .= " AND trips.arrival_city LIKE :arrival";
    $params['arrival'] = "%$arrival%";
}

$sql .= " ORDER BY trips.departure_datetime ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$trips = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CovoitGo - Accueil</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">CovoitGo</a>

    <nav class="nav-links">
        <a href="index.php">Accueil</a>

        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="Dashboard.php">Dashboard</a>
            <a href="logout.php">Déconnexion</a>
        <?php else: ?>
            <a href="login.php">Connexion</a>
            <a href="register.php" class="btn btn-small">Inscription</a>
        <?php endif; ?>
    </nav>
</header>

<main>
    <section class="hero">
        <div class="hero-content">
            <span class="eyebrow">Voyagez ensemble</span>
            <h1>Partagez la route, réduisez les frais.</h1>
            <p>Trouvez un trajet ou proposez vos places disponibles.</p>

            <form method="GET" action="index.php" class="search-form">
                <input
                    type="text"
                    name="departure"
                    placeholder="Ville de départ"
                    value="<?= e($departure) ?>"
                >

                <input
                    type="text"
                    name="arrival"
                    placeholder="Ville d'arrivée"
                    value="<?= e($arrival) ?>"
                >

                <button type="submit" class="btn">Rechercher</button>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Les trajets disponibles</span>
                <h2>Découvrez les prochains voyages</h2>
            </div>

            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="Dashboard.php" class="btn btn-outline">Proposer un trajet</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline">Proposer un trajet</a>
            <?php endif; ?>
        </div>

        <?php if (count($trips) > 0): ?>
            <div class="trip-grid">
                <?php foreach ($trips as $trip): ?>
                    <?php
                    $seatStmt = $pdo->prepare(
                        "SELECT COALESCE(SUM(seats), 0)
                         FROM reservations
                         WHERE trip_id = ?
                         AND status != 'cancelled'"
                    );
                    $seatStmt->execute([$trip['id']]);
                    $reservedSeats = (int) $seatStmt->fetchColumn();
                    $availableSeats = (int) $trip['seats_total'] - $reservedSeats;
                    ?>

                    <article class="trip-card">
                        <div class="trip-route">
                            <div>
                                <span class="muted">Départ</span>
                                <h3><?= e($trip['departure_city']) ?></h3>
                            </div>
                            <span class="route-arrow">→</span>
                            <div>
                                <span class="muted">Arrivée</span>
                                <h3><?= e($trip['arrival_city']) ?></h3>
                            </div>
                        </div>

                        <div class="trip-info">
                            <p>
                                <strong>Date :</strong>
                                <?= e(date('d/m/Y H:i', strtotime($trip['departure_datetime']))) ?>
                            </p>
                            <p><strong>Conducteur :</strong> <?= e($trip['driver_name']) ?></p>
                            <p><strong>Prix :</strong> <?= e($trip['price']) ?> DH</p>
                            <p><strong>Places disponibles :</strong> <?= $availableSeats ?></p>
                        </div>

                        <?php if ($availableSeats > 0): ?>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <?php if ((int) $_SESSION['user_id'] !== (int) $trip['driver_id']): ?>
                                    <a class="btn btn-full"
                                       href="Dashboard.php?book=<?= (int) $trip['id'] ?>">
                                        Réserver
                                    </a>
                                <?php else: ?>
                                    <button class="btn btn-full" disabled>Votre trajet</button>
                                <?php endif; ?>
                            <?php else: ?>
                                <a class="btn btn-full" href="login.php">Connectez-vous pour réserver</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-full" disabled>Complet</button>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <h3>Aucun trajet trouvé</h3>
                <p>Essayez avec d'autres villes de départ ou d'arrivée.</p>
            </div>
        <?php endif; ?>
    </section>
</main>

<footer class="footer">
    <p>© <?= date('Y') ?> CovoitGo. Tous droits réservés.</p>
</footer>

</body>
</html>
