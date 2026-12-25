<?php
require_once 'config/database.php';
require_login();

$userId = (int) $_SESSION['user_id'];
$tripId = filter_input(INPUT_GET, 'trip_id', FILTER_VALIDATE_INT);
$message = '';

if (!$tripId) {
    header('Location: Dashboard.php');
    exit;
}

// التحقق من الحجز والرحلة
$stmt = $pdo->prepare(
    "SELECT t.*, r.id AS reservation_id
     FROM reservations r
     INNER JOIN trips t ON t.id = r.trip_id
     WHERE r.user_id = ?
       AND r.trip_id = ?
       AND r.status = 'confirmed'
       AND t.departure_datetime < NOW()
     LIMIT 1"
);
$stmt->execute([$userId, $tripId]);
$trip = $stmt->fetch();

if (!$trip) {
    die('Vous ne pouvez pas évaluer ce trajet.');
}

// التحقق واش سبق للمستخدم قيّم الرحلة
$stmt = $pdo->prepare(
    "SELECT id FROM reviews WHERE user_id = ? AND trip_id = ?"
);
$stmt->execute([$userId, $tripId]);
$alreadyReviewed = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if ($alreadyReviewed) {
        $message = 'Vous avez déjà évalué ce trajet.';
    } else {
        $rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT);
        $comment = trim($_POST['comment'] ?? '');

        if (!$rating || $rating < 1 || $rating > 5) {
            $message = 'La note doit être entre 1 et 5.';
        } elseif ($comment === '') {
            $message = 'Veuillez écrire un commentaire.';
        } else {
            $insert = $pdo->prepare(
                "INSERT INTO reviews (user_id, trip_id, rating, comment)
                 VALUES (?, ?, ?, ?)"
            );
            $insert->execute([$userId, $tripId, $rating, $comment]);

            header('Location: Dashboard.php');
            exit;
        }
    }
}

// Les avis de ce trajet
$stmt = $pdo->prepare(
    "SELECT reviews.*, users.name AS user_name
     FROM reviews
     INNER JOIN users ON users.id = reviews.user_id
     WHERE reviews.trip_id = ?
     ORDER BY reviews.id DESC"
);
$stmt->execute([$tripId]);
$reviews = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Évaluer un trajet - CovoitGo</title>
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
    <section class="panel">
        <span class="eyebrow">Votre avis compte</span>
        <h1>Évaluer ce trajet</h1>

        <div class="review-trip">
            <h3>
                <?= e($trip['departure_city']) ?>
                → <?= e($trip['arrival_city']) ?>
            </h3>
            <p>
                <?= e(date('d/m/Y H:i', strtotime($trip['departure_datetime']))) ?>
            </p>
        </div>

        <?php if ($message): ?>
            <div class="alert"><?= e($message) ?></div>
        <?php endif; ?>

        <?php if (!$alreadyReviewed): ?>
            <form method="POST" class="form-grid">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                <div class="form-group">
                    <label for="rating">Note</label>
                    <select name="rating" id="rating" required>
                        <option value="">Choisir une note</option>
                        <option value="5">5 - Excellent</option>
                        <option value="4">4 - Très bien</option>
                        <option value="3">3 - Bien</option>
                        <option value="2">2 - Moyen</option>
                        <option value="1">1 - Mauvais</option>
                    </select>
                </div>

                <div class="form-group form-full">
                    <label for="comment">Commentaire</label>
                    <textarea name="comment" id="comment" rows="5"
                              placeholder="Écrivez votre avis..." required></textarea>
                </div>

                <button type="submit" class="btn">Envoyer mon avis</button>
                <a href="Dashboard.php" class="btn btn-outline">Retour</a>
            </form>
        <?php else: ?>
            <div class="alert">Vous avez déjà évalué ce trajet.</div>
        <?php endif; ?>
    </section>

    <section class="panel">
        <h2>Les avis des passagers</h2>

        <?php if ($reviews): ?>
            <div class="review-list">
                <?php foreach ($reviews as $review): ?>
                    <article class="review-card">
                        <div class="review-header">
                            <strong><?= e($review['user_name']) ?></strong>
                            <span class="rating"><?= (int) $review['rating'] ?>/5</span>
                        </div>
                        <p><?= nl2br(e($review['comment'])) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="empty-text">Aucun avis pour le moment.</p>
        <?php endif; ?>
    </section>
</main>

<footer class="footer">
    <p>© <?= date('Y') ?> CovoitGo.</p>
</footer>

</body>
</html>
