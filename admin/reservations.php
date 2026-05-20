<?php
include("../includes/role_guard.php");
requireRole("admin");

include("../includes/db.php");
include("../includes/header.php");

$reservations = mysqli_query($conn, "
    SELECT
        r.*,
        client.nom AS client_nom,
        client.email AS client_email,
        agence.nom AS agence_nom,
        c.marque,
        c.modele,
        c.prix_jour
    FROM reservations r
    INNER JOIN users client ON r.client_id = client.id
    INNER JOIN cars c ON r.car_id = c.id
    INNER JOIN users agence ON c.agence_id = agence.id
    ORDER BY r.id DESC
");
$reservationsCount = mysqli_num_rows($reservations);
?>

<style>
body{background:#f3f6fb;}
.admin-page{max-width:1240px;}
.admin-page-header{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:24px;padding:28px;border-radius:18px;background:white;box-shadow:0 16px 40px rgba(15,23,42,.08);border:1px solid #e5e7eb;}
.admin-page-header h1{font-size:38px;margin:4px 0 6px;color:#111827;}
.admin-page-header p{color:#6b7280;font-size:16px;}
.admin-kicker{font-size:13px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#2563eb;}
.admin-count{min-width:140px;text-align:center;padding:18px;border-radius:16px;background:#eff6ff;color:#1d4ed8;}
.admin-count strong{display:block;font-size:34px;line-height:1;}
.admin-count span{display:block;margin-top:6px;font-size:13px;font-weight:700;}
.admin-table-card{background:white;border:1px solid #e5e7eb;border-radius:18px;box-shadow:0 16px 40px rgba(15,23,42,.08);overflow:hidden;}
.admin-table-scroll{overflow-x:auto;}
.admin-table-card table{box-shadow:none;border-radius:0;min-width:1050px;}
.admin-table-card thead{background:#111827;}
.admin-table-card th{font-size:13px;text-transform:uppercase;letter-spacing:.04em;}
.admin-table-card td{vertical-align:middle;}
.muted-text{color:#6b7280;}
.car-name{font-weight:800;color:#111827;}
.badge-admin{display:inline-flex;align-items:center;padding:7px 11px;border-radius:999px;font-size:13px;font-weight:800;}
.badge-pending{background:#fef3c7;color:#92400e;}
.badge-accepted,.badge-paid{background:#dcfce7;color:#166534;}
.badge-refused,.badge-unpaid{background:#fee2e2;color:#991b1b;}
.badge-cancelled{background:#e5e7eb;color:#374151;}
.table-actions{display:flex;gap:10px;flex-wrap:wrap;}
.table-actions .btn{padding:10px 14px;border-radius:10px;font-size:14px;}
@media(max-width:768px){.admin-page-header{align-items:flex-start;flex-direction:column;}.admin-count{text-align:left;width:100%;}}
</style>

<?php include("admin_style.php"); ?>

<div class="container admin-page">
    <section class="admin-page-header">
        <div>
            <span class="admin-kicker">Gestion admin</span>
            <h1>Reservations</h1>
            <p>Controlez les demandes, les dates, le statut et le paiement des reservations.</p>
        </div>

        <div class="admin-count">
            <strong><?= $reservationsCount ?></strong>
            <span>Reservations</span>
        </div>
    </section>

    <div class="admin-table-card">
        <div class="admin-table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Client</th>
                        <th>Email client</th>
                        <th>Agence</th>
                        <th>Voiture</th>
                        <th>Date debut</th>
                        <th>Date fin</th>
                        <th>Statut</th>
                        <th>Paiement</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($reservation = mysqli_fetch_assoc($reservations)): ?>
                        <?php
                        $statusClass = [
                            'en_attente' => 'badge-pending',
                            'acceptee' => 'badge-accepted',
                            'refusee' => 'badge-refused',
                            'annulee' => 'badge-cancelled'
                        ][$reservation['statut']] ?? 'badge-cancelled';

                        $paymentClass = $reservation['paiement'] === 'paye' ? 'badge-paid' : 'badge-unpaid';
                        ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($reservation['client_nom']) ?></strong></td>
                            <td class="muted-text"><?= htmlspecialchars($reservation['client_email']) ?></td>
                            <td><?= htmlspecialchars($reservation['agence_nom']) ?></td>
                            <td class="car-name"><?= htmlspecialchars($reservation['marque']." ".$reservation['modele']) ?></td>
                            <td><?= htmlspecialchars($reservation['date_debut']) ?></td>
                            <td><?= htmlspecialchars($reservation['date_fin']) ?></td>
                            <td><span class="badge-admin <?= $statusClass ?>"><?= htmlspecialchars($reservation['statut']) ?></span></td>
                            <td><span class="badge-admin <?= $paymentClass ?>"><?= htmlspecialchars($reservation['paiement']) ?></span></td>
                            <td class="table-actions">
                                <a class="btn btn-primary" href="edit_reservation.php?id=<?= $reservation['id'] ?>">Edit</a>
                                <a class="btn btn-danger" onclick="return confirm('Supprimer cette reservation ?')" href="delete_reservation.php?id=<?= $reservation['id'] ?>">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
