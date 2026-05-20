<?php
include("../includes/role_guard.php");
requireRole("admin");

include("../includes/db.php");
include("../includes/header.php");

$agences = mysqli_query($conn, "SELECT * FROM users WHERE role='agence' ORDER BY id DESC");
$agencesCount = mysqli_num_rows($agences);
?>

<style>
body{background:#f3f6fb;}
.admin-page{max-width:1180px;}
.admin-page-header{display:flex;align-items:flex-end;justify-content:space-between;gap:20px;margin-bottom:24px;padding:28px;border-radius:18px;background:white;box-shadow:0 16px 40px rgba(15,23,42,.08);border:1px solid #e5e7eb;}
.admin-page-header h1{font-size:38px;margin:4px 0 6px;color:#111827;}
.admin-page-header p{color:#6b7280;font-size:16px;}
.admin-kicker{font-size:13px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:#2563eb;}
.admin-count{min-width:120px;text-align:center;padding:18px;border-radius:16px;background:#eff6ff;color:#1d4ed8;}
.admin-count strong{display:block;font-size:34px;line-height:1;}
.admin-count span{display:block;margin-top:6px;font-size:13px;font-weight:700;}
.admin-table-card{background:white;border:1px solid #e5e7eb;border-radius:18px;box-shadow:0 16px 40px rgba(15,23,42,.08);overflow:hidden;}
.admin-table-card table{box-shadow:none;border-radius:0;}
.admin-table-card thead{background:#111827;}
.admin-table-card th{font-size:13px;text-transform:uppercase;letter-spacing:.04em;}
.admin-table-card td{vertical-align:middle;}
.muted-text{color:#6b7280;}
.password-stars{font-size:18px;letter-spacing:.08em;color:#111827;font-weight:800;}
.metric-pill{display:inline-flex;align-items:center;justify-content:center;min-width:44px;padding:8px 12px;border-radius:999px;background:#eff6ff;color:#1d4ed8;font-weight:800;}
.table-actions{display:flex;gap:10px;flex-wrap:wrap;}
.table-actions .btn{padding:10px 14px;border-radius:10px;font-size:14px;}
@media(max-width:768px){.admin-page-header{align-items:flex-start;flex-direction:column;}.admin-count{text-align:left;width:100%;}}
</style>

<?php include("admin_style.php"); ?>

<div class="container admin-page">
    <section class="admin-page-header">
        <div>
            <span class="admin-kicker">Gestion admin</span>
            <h1>Agences</h1>
            <p>Suivez les agences, leurs voitures ajoutees et leurs reservations.</p>
        </div>

        <div class="admin-count">
            <strong><?= $agencesCount ?></strong>
            <span>Agences</span>
        </div>
    </section>

    <div class="admin-table-card">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Adresse mail</th>
                    <th>Mot de passe</th>
                    <th>Voitures</th>
                    <th>Reservations</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($agence = mysqli_fetch_assoc($agences)): ?>
                    <?php
                    $agence_id = (int) $agence['id'];
                    $carsCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM cars WHERE agence_id = $agence_id"))['total'];
                    $reservationsCount = mysqli_fetch_assoc(mysqli_query($conn, "
                        SELECT COUNT(*) AS total
                        FROM reservations r
                        INNER JOIN cars c ON r.car_id = c.id
                        WHERE c.agence_id = $agence_id
                    "))['total'];
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($agence['nom']) ?></strong></td>
                        <td class="muted-text"><?= htmlspecialchars($agence['email']) ?></td>
                        <td><span class="password-stars">********</span></td>
                        <td><span class="metric-pill"><?= $carsCount ?></span></td>
                        <td><span class="metric-pill"><?= $reservationsCount ?></span></td>
                        <td class="table-actions">
                            <a class="btn btn-primary" href="edit_user.php?id=<?= $agence['id'] ?>&role=agence">Edit</a>
                            <a class="btn btn-danger" onclick="return confirm('Supprimer cette agence ? Ses voitures et reservations seront aussi supprimees.')" href="delete_user.php?id=<?= $agence['id'] ?>&role=agence">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
