<?php
include "../includes/role_guard.php";
requireRole("agence");

include "../includes/db.php";

$agence_id = $_SESSION['user']['id'];

if (isset($_POST['action'], $_POST['reservation_id'])) {
    $res_id = (int) $_POST['reservation_id'];
    $action = $_POST['action'];

    if (in_array($action, ['acceptee', 'refusee'])) {
        $row = mysqli_fetch_assoc(mysqli_query($conn, "
            SELECT r.car_id FROM reservations r
            INNER JOIN cars c ON r.car_id = c.id
            WHERE r.id = $res_id AND c.agence_id = $agence_id
        "));

        if ($row) {
            $car_id = (int) $row['car_id'];

            mysqli_query($conn, "
                UPDATE reservations SET statut = '$action' WHERE id = $res_id
            ");

            if ($action === 'refusee') {
                $others = mysqli_fetch_assoc(mysqli_query($conn, "
                    SELECT COUNT(*) AS cnt FROM reservations
                    WHERE car_id = $car_id AND id != $res_id
                    AND statut IN ('en_attente','acceptee')
                "))['cnt'];

                if ($others == 0) {
                    mysqli_query($conn, "UPDATE cars SET disponible = 1 WHERE id = $car_id");
                }
            }
        }
    }

    header("Location: reservations.php");
    exit();
}

$reservations = mysqli_query($conn, "
    SELECT r.*, c.marque, c.modele, c.image,
           u.nom AS client_nom, u.email AS client_email
    FROM reservations r
    INNER JOIN cars c ON r.car_id = c.id
    INNER JOIN users u ON r.client_id = u.id
    WHERE c.agence_id = $agence_id
    ORDER BY
        CASE r.statut WHEN 'en_attente' THEN 0 ELSE 1 END,
        r.id DESC
");
$count = mysqli_num_rows($reservations);

include "../includes/header.php";
?>

<?php include "../admin/admin_style.php"; ?>

<div class="container admin-page">

    <section class="admin-page-header">
        <div>
            <span class="admin-kicker">Espace Agence</span>
            <h1>Réservations</h1>
            <p>Gérez les demandes reçues — acceptez ou refusez chaque demande.</p>
        </div>
        <div class="admin-count">
            <strong><?= $count ?></strong>
            <span>Réservations</span>
        </div>
    </section>

    <?php
    $statusLabels = [
        'en_attente' => 'En attente',
        'acceptee'   => 'Acceptée',
        'refusee'    => 'Refusée',
        'annulee'    => 'Annulée',
    ];
    $statusClasses = [
        'en_attente' => 'badge-pending',
        'acceptee'   => 'badge-accepted',
        'refusee'    => 'badge-refused',
        'annulee'    => 'badge-cancelled',
    ];
    ?>

    <div class="admin-table-card">
        <div class="admin-table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Voiture</th>
                        <th>Date début</th>
                        <th>Date fin</th>
                        <th>Statut</th>
                        <th>Paiement</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($r = mysqli_fetch_assoc($reservations)):
                        $statusKey   = $r['statut'];
                        $statusLabel = $statusLabels[$statusKey] ?? $statusKey;
                        $statusClass = $statusClasses[$statusKey] ?? 'badge-cancelled';
                        $payClass    = $r['paiement'] === 'paye' ? 'badge-paid' : 'badge-unpaid';
                        $payLabel    = $r['paiement'] === 'paye' ? 'Payée' : 'Non payée';
                    ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($r['client_nom']) ?></strong>
                            <div class="muted-text" style="font-size:13px;">
                                <?= htmlspecialchars($r['client_email']) ?>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($r['marque'] . ' ' . $r['modele']) ?></td>
                        <td><?= htmlspecialchars($r['date_debut']) ?></td>
                        <td><?= htmlspecialchars($r['date_fin']) ?></td>
                        <td>
                            <span class="badge-admin <?= $statusClass ?>"><?= $statusLabel ?></span>
                        </td>
                        <td>
                            <span class="badge-admin <?= $payClass ?>"><?= $payLabel ?></span>
                        </td>
                        <td>
                            <?php if ($r['statut'] === 'en_attente'): ?>
                                <div class="table-actions">
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="reservation_id" value="<?= $r['id'] ?>">
                                        <input type="hidden" name="action" value="acceptee">
                                        <button type="submit" class="btn btn-primary">Accepter</button>
                                    </form>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="reservation_id" value="<?= $r['id'] ?>">
                                        <input type="hidden" name="action" value="refusee">
                                        <button
                                            type="submit"
                                            class="btn btn-danger"
                                            onclick="return confirm('Refuser cette réservation ?')">
                                            Refuser
                                        </button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span class="muted-text">—</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php include "../includes/footer.php"; ?>
