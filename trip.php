<?php
require_once 'config/database.php';
require_login();

function go_dashboard($message = '') {
    if ($message !== '') {
        $_SESSION['flash_message'] = $message;
    }
    header('Location: Dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: Dashboard.php');
    exit;
}

verify_csrf();

$userId = (int) $_SESSION['user_id'];
$action = $_POST['action'] ?? '';

try {

    // Ajouter une nouvelle رحلة
    if ($action === 'create') {
        $departure = trim($_POST['departure_city'] ?? '');
        $arrival = trim($_POST['arrival_city'] ?? '');
        $date = $_POST['departure_datetime'] ?? '';
        $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
        $seats = filter_input(INPUT_POST, 'seats_total', FILTER_VALIDATE_INT);

        if (
            $departure === '' || $arrival === '' ||
            $date === '' || $price === false || $price <= 0 ||
            $seats === false || $seats < 1
        ) {
            go_dashboard('Veuillez remplir correctement tous les champs.');
        }

        if (strtotime($date) <= time()) {
            go_dashboard('La date du trajet doit être dans le futur.');
        }

        $stmt = $pdo->prepare(
            "INSERT INTO trips
             (driver_id, departure_city, arrival_city, departure_datetime, price, seats_total)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        $stmt->execute([
            $userId, $departure, $arrival, $date, $price, $seats
        ]);

        go_dashboard('Votre trajet a été ajouté.');
    }

    // Modifier un trajet
    if ($action === 'update') {
        $tripId = filter_input(INPUT_POST, 'trip_id', FILTER_VALIDATE_INT);
        $departure = trim($_POST['departure_city'] ?? '');
        $arrival = trim($_POST['arrival_city'] ?? '');
        $date = $_POST['departure_datetime'] ?? '';
        $price = filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT);
        $seats = filter_input(INPUT_POST, 'seats_total', FILTER_VALIDATE_INT);

        if (
            !$tripId || $departure === '' || $arrival === '' ||
            !$date || $price === false || $price <= 0 ||
            $seats === false || $seats < 1
        ) {
            go_dashboard('Informations du trajet invalides.');
        }

        $check = $pdo->prepare(
            "SELECT id FROM trips WHERE id = ? AND driver_id = ?"
        );
        $check->execute([$tripId, $userId]);

        if (!$check->fetch()) {
            go_dashboard('Trajet introuvable ou accès refusé.');
        }

        $reservedStmt = $pdo->prepare(
            "SELECT COALESCE(SUM(seats), 0)
             FROM reservations
             WHERE trip_id = ? AND status != 'cancelled'"
        );
        $reservedStmt->execute([$tripId]);
        $reservedSeats = (int) $reservedStmt->fetchColumn();

        if ($seats < $reservedSeats) {
            go_dashboard('Le nombre de places ne peut pas être inférieur aux réservations.');
        }

        $stmt = $pdo->prepare(
            "UPDATE trips
             SET departure_city = ?, arrival_city = ?,
                 departure_datetime = ?, price = ?, seats_total = ?
             WHERE id = ? AND driver_id = ?"
        );

        $stmt->execute([
            $departure, $arrival, $date, $price, $seats, $tripId, $userId
        ]);

        go_dashboard('Trajet modifié avec succès.');
    }

    // Supprimer un trajet
    if ($action === 'delete') {
        $tripId = filter_input(INPUT_POST, 'trip_id', FILTER_VALIDATE_INT);

        if (!$tripId) {
            go_dashboard('Trajet invalide.');
        }

        $check = $pdo->prepare(
            "SELECT id FROM trips WHERE id = ? AND driver_id = ?"
        );
        $check->execute([$tripId, $userId]);

        if (!$check->fetch()) {
            go_dashboard('Trajet introuvable ou accès refusé.');
        }

        $pdo->beginTransaction();

        $deleteReservations = $pdo->prepare(
            "DELETE FROM reservations WHERE trip_id = ?"
        );
        $deleteReservations->execute([$tripId]);

        $deleteTrip = $pdo->prepare(
            "DELETE FROM trips WHERE id = ? AND driver_id = ?"
        );
        $deleteTrip->execute([$tripId, $userId]);

        $pdo->commit();
        go_dashboard('Trajet supprimé.');
    }

    // Réserver des places
    if ($action === 'reserve') {
        $tripId = filter_input(INPUT_POST, 'trip_id', FILTER_VALIDATE_INT);
        $seats = filter_input(INPUT_POST, 'seats', FILTER_VALIDATE_INT);

        if (!$tripId || !$seats || $seats < 1) {
            go_dashboard('Nombre de places invalide.');
        }

        $pdo->beginTransaction();

        $tripStmt = $pdo->prepare(
            "SELECT * FROM trips WHERE id = ? FOR UPDATE"
        );
        $tripStmt->execute([$tripId]);
        $trip = $tripStmt->fetch();

        if (!$trip) {
            $pdo->rollBack();
            go_dashboard('Trajet introuvable.');
        }

        if ((int) $trip['driver_id'] === $userId) {
            $pdo->rollBack();
            go_dashboard('Vous ne pouvez pas réserver votre propre trajet.');
        }

        if (strtotime($trip['departure_datetime']) <= time()) {
            $pdo->rollBack();
            go_dashboard('Ce trajet a déjà commencé ou est passé.');
        }

        $sumStmt = $pdo->prepare(
            "SELECT COALESCE(SUM(seats), 0)
             FROM reservations
             WHERE trip_id = ? AND status != 'cancelled'"
        );
        $sumStmt->execute([$tripId]);
        $reservedSeats = (int) $sumStmt->fetchColumn();

        $availableSeats = (int) $trip['seats_total'] - $reservedSeats;

        if ($seats > $availableSeats) {
            $pdo->rollBack();
            go_dashboard('Il ne reste pas assez de places disponibles.');
        }

        $insert = $pdo->prepare(
            "INSERT INTO reservations (user_id, trip_id, seats, status)
             VALUES (?, ?, ?, 'pending')"
        );
        $insert->execute([$userId, $tripId, $seats]);

        $pdo->commit();
        go_dashboard('Votre demande de réservation a été envoyée.');
    }

    // Le conducteur change le statut d'une réservation
    if ($action === 'reservation_status') {
        $reservationId = filter_input(INPUT_POST, 'reservation_id', FILTER_VALIDATE_INT);
        $status = $_POST['status'] ?? '';

        if (!$reservationId || !in_array($status, ['confirmed', 'cancelled'], true)) {
            go_dashboard('Demande invalide.');
        }

        $check = $pdo->prepare(
            "SELECT r.id
             FROM reservations r
             INNER JOIN trips t ON t.id = r.trip_id
             WHERE r.id = ? AND t.driver_id = ?"
        );
        $check->execute([$reservationId, $userId]);

        if (!$check->fetch()) {
            go_dashboard('Vous ne pouvez pas modifier cette réservation.');
        }

        $update = $pdo->prepare(
            "UPDATE reservations SET status = ? WHERE id = ?"
        );
        $update->execute([$status, $reservationId]);

        go_dashboard('Statut de réservation mis à jour.');
    }

    go_dashboard('Action inconnue.');

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());
    go_dashboard('Une erreur est survenue. Vérifiez les informations et réessayez.');
}
