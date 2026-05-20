*<?php
include "../includes/role_guard.php";
requireRole("agence");

include "../includes/db.php";

$agence_id = $_SESSION['user']['id'];

$totalCars = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM cars WHERE agence_id = $agence_id
"))['total'];

$availableCars = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) as total FROM cars WHERE agence_id = $agence_id AND disponible = 1
"))['total'];

$unavailableCars = $totalCars - $availableCars;

$totalReservations = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM reservations r
    INNER JOIN cars c ON r.car_id = c.id
    WHERE c.agence_id = $agence_id
"))['total'];

$pendingReservations = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM reservations r
    INNER JOIN cars c ON r.car_id = c.id
    WHERE c.agence_id = $agence_id AND r.statut = 'en_attente'
"))['total'];

$paidReservations = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM reservations r
    INNER JOIN cars c ON r.car_id = c.id
    WHERE c.agence_id = $agence_id AND r.paiement = 'paye'
"))['total'];

include "../includes/header.php";
?>

<?php include "../admin/admin_style.php"; ?>

<div class="container admin-dashboard">

    <section class="admin-hero">
        <div>
            <span class="admin-kicker">Espace Agence</span>
            <h1>Dashboard Agence</h1>
            <p>Gérez votre flotte de voitures et suivez les réservations de vos clients en temps réel.</p>
        </div>
        <a class="btn btn-primary" href="add_car.php">Ajouter une voiture</a>
    </section>

    <div class="admin-stats-grid">
        <div class="admin-stat-card">
            <span class="stat-icon">V</span>
            <h2><?= $totalCars ?></h2>
            <p>Total voitures</p>
        </div>

        <div class="admin-stat-card">
            <span class="stat-icon">✓</span>
            <h2><?= $availableCars ?></h2>
            <p>Voitures disponibles</p>
        </div>

        <div class="admin-stat-card">
            <span class="stat-icon">✕</span>
            <h2><?= $unavailableCars ?></h2>
            <p>Voitures non disponibles</p>
        </div>

        <div class="admin-stat-card">
            <span class="stat-icon">R</span>
            <h2><?= $totalReservations ?></h2>
            <p>Total réservations</p>
        </div>
    </div>

    <section class="admin-panel">
        <div class="panel-heading">
            <div>
                <span class="admin-kicker">Aperçu rapide</span>
                <h2>État des réservations</h2>
            </div>
        </div>

        <div class="status-grid">
            <div class="status-item">
                <span>En attente</span>
                <strong><?= $pendingReservations ?></strong>
            </div>

            <div class="status-item">
                <span>Payées</span>
                <strong><?= $paidReservations ?></strong>
            </div>

            <div class="status-item">
                <span>Total</span>
                <strong><?= $totalReservations ?></strong>
            </div>
        </div>
    </section>

    <section class="admin-actions" style="margin-bottom:32px;">
        <a href="add_car.php">
            <strong>Ajouter une voiture</strong>
            <span>Enregistrer une nouvelle voiture dans votre flotte.</span>
        </a>

        <a href="reservations.php">
            <strong>Réservations</strong>
            <span>Accepter ou refuser les demandes de vos clients.</span>
        </a>

        <a href="#mes-voitures">
            <strong>Mes voitures</strong>
            <span>Consulter, modifier ou supprimer vos voitures.</span>
        </a>
    </section>

    <section id="mes-voitures" class="admin-panel">
        <div class="panel-heading" style="margin-bottom:20px;">
            <div>
                <span class="admin-kicker">Flotte</span>
                <h2>Mes voitures</h2>
            </div>
        </div>

        <div class="cars-grid">
            <?php
            $cars = mysqli_query($conn, "SELECT * FROM cars WHERE agence_id = $agence_id");
            while ($car = mysqli_fetch_assoc($cars)):
            ?>
            <div class="card">
                <img src="<?= htmlspecialchars($car['image']) ?>" alt="car image">
                <h3><?= htmlspecialchars($car['marque'] . ' ' . $car['modele']) ?></h3>
                <p>💰 <?= htmlspecialchars($car['prix_jour']) ?> / jour</p>

                <?php if ($car['disponible'] == 1): ?>
                    <span class="badge badge-success">Disponible</span>
                <?php else: ?>
                    <span class="badge badge-danger">Non disponible</span>
                <?php endif; ?>

                <br><br>

                <a class="btn btn-primary" href="add_car.php?id=<?= $car['id'] ?>">Modifier</a>
                <a class="btn btn-danger"
                   onclick="return confirm('Supprimer cette voiture ?')"
                   href="delete_car.php?id=<?= $car['id'] ?>">Supprimer</a>
            </div>
            <?php endwhile; ?>
        </div>
    </section>

</div>

<?php include "../includes/footer.php"; ?>
