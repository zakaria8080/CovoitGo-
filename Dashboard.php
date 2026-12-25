<?php
require_once 'config/database.php';
require_login();

$userId = (int) $_SESSION['user_id'];
$message = $_SESSION['flash_message'] ?? '';
unset($_SESSION['flash_message']);

// رحلات المستخدم
$stmt = $pdo->prepare(
    "SELECT * FROM trips WHERE driver_id = ? ORDER BY departure_datetime DESC"
);
$stmt->execute([$userId]);
$myTrips = $stmt->fetchAll();

// حجوزات المستخدم كمسافر
$stmt = $pdo->prepare(
    "SELECT r.*, t.departure_city, t.arrival_city,
            t.departure_datetime, t.price
     FROM reservations r
     INNER JOIN trips t ON t.id = r.trip_id
     WHERE r.user_id = ?
     ORDER BY r.id DESC"
);
$stmt->execute([$userId]);
$myReservations = $stmt->fetchAll();

// الحجوزات المستلمة من طرف السائق
$stmt = $pdo->prepare(
    "SELECT r.*, t.departure_city, t.arrival_city,
            t.departure_datetime, u.name AS passenger_name,
            u.email AS passenger_email, u.phone AS passenger_phone
     FROM reservations r
     INNER JOIN trips t ON t.id = r.trip_id
     INNER JOIN users u ON u.id = r.user_id
     WHERE t.driver_id = ?
     ORDER BY r.id DESC"
);
$stmt->execute([$userId]);
$receivedReservations = $stmt->fetchAll();

// الرحلة المختارة للحجز
$bookTrip = null;

if (isset($_GET['book'])) {
    $bookId = filter_input(INPUT_GET, 'book', FILTER_VALIDATE_INT);

    if ($bookId) {
        $stmt = $pdo->prepare(
            "SELECT * FROM trips WHERE id = ? AND driver_id != ?"
        );
        $stmt->execute([$bookId, $userId]);
        $bookTrip = $stmt->fetch();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - CovoitGo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <a href="index.php" class="logo">CovoitGo</a>

    <nav class="nav-links">
        <a href="index.php">Accueil</a>
        <a href="Dashboard.php">Dashboard</a>
        <a href="logout.php">Déconnexion</a>
    </nav>
</header>

<main class="dashboard-container">

    <div class="dashboard-heading">
        <div>
            <span class="eyebrow">Espace personnel</span>
            <h1>Bonjour, <?= e($_SESSION['user_name'] ?? 'Utilisateur') ?> 👋</h1>
            <p>Gérez vos trajets et vos réservations.</p>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert"><?= e($message) ?></div>
    <?php endif; ?>

    <?php if ($bookTrip): ?>
        <section class="panel" id="booking">
            <h2>Réserver ce trajet</h2>

            <p>
                <?= e($bookTrip['departure_city']) ?>
                →
                <?= e($bookTrip['arrival_city']) ?>
            </p>

            <p>
                Date :
                <?= e(date('d/m/Y H:i', strtotime($bookTrip['departure_datetime']))) ?>
            </p>

            <p>Prix par place : <?= e($bookTrip['price']) ?> DH</p>

            <form action="trip.php" method="POST" class="form-grid">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="reserve">
                <input type="hidden" name="trip_id" value="<?= (int) $bookTrip['id'] ?>">

                <div class="form-group">
                    <label for="seats">Nombre de places</label>
                    <input type="number" id="seats" name="seats" min="1" value="1" required>
                </div>

                <button type="submit" class="btn">Confirmer la demande</button>
                <a href="index.php" class="btn btn-outline">Annuler</a>
            </form>
        </section>
    <?php elseif (isset($_GET['book'])): ?>
        <div class="alert">Ce trajet est introuvable ou vous ne pouvez pas le réserver.</div>
    <?php endif; ?>

    <section class="panel">
        <h2>Publier un nouveau trajet</h2>

        <form action="trip.php" method="POST" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="create">

            <div class="form-group">
                <label>Ville de départ</label>
                <input type="text" name="departure_city" required>
            </div>

            <div class="form-group">
                <label>Ville d'arrivée</label>
                <input type="text" name="arrival_city" required>
            </div>

            <div class="form-group">
                <label>Date et heure</label>
                <input type="datetime-local" name="departure_datetime" required>
            </div>

            <div class="form-group">
                <label>Prix par place (DH)</label>
                <input type="number" name="price" min="1" step="0.01" required>
            </div>

            <div class="form-group">
                <label>Nombre total de places</label>
                <input type="number" name="seats_total" min="1" required>
            </div>

            <button type="submit" class="btn">Publier le trajet</button>
        </form>
    </section>

    <section class="panel">
        <h2>Mes trajets</h2>

        <?php if ($myTrips): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Départ</th>
                            <th>Arrivée</th>
                            <th>Date</th>
                            <th>Prix</th>
                            <th>Places</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($myTrips as $trip): ?>
                        <tr>
                            <td><?= e($trip['departure_city']) ?></td>
                            <td><?= e($trip['arrival_city']) ?></td>
                            <td><?= e(date('d/m/Y H:i', strtotime($trip['departure_datetime']))) ?></td>
                            <td><?= e($trip['price']) ?> DH</td>
                            <td><?= (int) $trip['seats_total'] ?></td>
                            <td>
                                <form action="trip.php" method="POST"
                                      onsubmit="return confirm('Supprimer ce trajet ?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="trip_id" value="<?= (int) $trip['id'] ?>">
                                    <button class="btn btn-danger btn-small" type="submit">
                                        Supprimer
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty-text">Vous n'avez publié aucun trajet.</p>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Mes réservations</h2>

        <?php if ($myReservations): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Départ</th>
                            <th>Arrivée</th>
                            <th>Date</th>
                            <th>Places</th>
                            <th>Statut</th>
                            <th>Évaluation</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($myReservations as $reservation): ?>
                        <tr>
                            <td><?= e($reservation['departure_city']) ?></td>
                            <td><?= e($reservation['arrival_city']) ?></td>
                            <td><?= e(date('d/m/Y H:i', strtotime($reservation['departure_datetime']))) ?></td>
                            <td><?= (int) $reservation['seats'] ?></td>
                            <td>
                                <span class="status status-<?= e($reservation['status']) ?>">
                                    <?= e($reservation['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if (
                                    $reservation['status'] === 'confirmed' &&
                                    strtotime($reservation['departure_datetime']) < time()
                                ): ?>
                                    <a href="reviews.php?trip_id=<?= (int) $reservation['trip_id'] ?>">
                                        Évaluer
                                    </a>
                                <?php else: ?>
                                    <span class="muted">Non disponible</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty-text">Vous n'avez effectué aucune réservation.</p>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Réservations reçues</h2>

        <?php if ($receivedReservations): ?>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Passager</th>
                            <th>Trajet</th>
                            <th>Date</th>
                            <th>Places</th>
                            <th>Statut</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($receivedReservations as $reservation): ?>
                        <tr>
                            <td>
                                <?= e($reservation['passenger_name']) ?><br>
                                <span class="muted"><?= e($reservation['passenger_email']) ?></span>
                            </td>
                            <td>
                                <?= e($reservation['departure_city']) ?>
                                → <?= e($reservation['arrival_city']) ?>
                            </td>
                            <td><?= e(date('d/m/Y H:i', strtotime($reservation['departure_datetime']))) ?></td>
                            <td><?= (int) $reservation['seats'] ?></td>
                            <td>
                                <span class="status status-<?= e($reservation['status']) ?>">
                                    <?= e($reservation['status']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($reservation['status'] === 'pending'): ?>
                                    <form action="trip.php" method="POST" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="reservation_status">
                                        <input type="hidden" name="reservation_id" value="<?= (int) $reservation['id'] ?>">
                                        <input type="hidden" name="status" value="confirmed">
                                        <button class="btn btn-small" type="submit">Accepter</button>
                                    </form>

                                    <form action="trip.php" method="POST" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                        <input type="hidden" name="action" value="reservation_status">
                                        <input type="hidden" name="reservation_id" value="<?= (int) $reservation['id'] ?>">
                                        <input type="hidden" name="status" value="cancelled">
                                        <button class="btn btn-danger btn-small" type="submit">Refuser</button>
                                    </form>
                                <?php else: ?>
                                    <span class="muted">Aucune action</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="empty-text">Vous n'avez reçu aucune réservation.</p>
        <?php endif; ?>
    </section>

</main>

<footer class="footer">
    <p>© <?= date('Y') ?> CovoitGo.</p>
</footer>

</body>
</html>
