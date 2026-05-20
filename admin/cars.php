<?php
include("../includes/role_guard.php");
requireRole("admin");

include("../includes/db.php");
include("../includes/header.php");
include("admin_style.php");

$cars = mysqli_query($conn, "
    SELECT c.*, u.nom AS agence_nom, u.email AS agence_email
    FROM cars c
    INNER JOIN users u ON c.agence_id = u.id
    ORDER BY c.id DESC
");
$carsCount = mysqli_num_rows($cars);
?>

<div class="container admin-page">
    <section class="admin-page-header">
        <div>
            <span class="admin-kicker">Gestion admin</span>
            <h1>Voitures</h1>
            <p>Consultez toutes les voitures, leurs agences, leurs prix et leur disponibilite.</p>
        </div>

        <div class="admin-count">
            <strong><?= $carsCount ?></strong>
            <span>Voitures</span>
        </div>
    </section>

    <div class="admin-table-card">
        <div class="admin-table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Voiture</th>
                        <th>Agence</th>
                        <th>Email agence</th>
                        <th>Prix / jour</th>
                        <th>Disponibilite</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($car = mysqli_fetch_assoc($cars)): ?>
                        <tr>
                            <td>
                                <img class="car-admin-thumb" src="<?= htmlspecialchars($car['image']) ?>" alt="Voiture">
                            </td>
                            <td>
                                <strong><?= htmlspecialchars($car['marque']." ".$car['modele']) ?></strong>
                            </td>
                            <td><?= htmlspecialchars($car['agence_nom']) ?></td>
                            <td class="muted-text"><?= htmlspecialchars($car['agence_email']) ?></td>
                            <td><span class="metric-pill"><?= htmlspecialchars($car['prix_jour']) ?> DT</span></td>
                            <td>
                                <?php if($car['disponible'] == 1): ?>
                                    <span class="badge-admin badge-paid">Disponible</span>
                                <?php else: ?>
                                    <span class="badge-admin badge-unpaid">Non disponible</span>
                                <?php endif; ?>
                            </td>
                            <td class="table-actions">
                                <a class="btn btn-primary" href="edit_car.php?id=<?= $car['id'] ?>">Edit</a>
                                <a class="btn btn-danger" onclick="return confirm('Supprimer cette voiture ? Les reservations liees seront aussi supprimees.')" href="delete_car.php?id=<?= $car['id'] ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
