<?php
include("../includes/role_guard.php");
requireRole("admin");

include("../includes/db.php");
include("../includes/header.php");

$clients = mysqli_query($conn, "SELECT * FROM users WHERE role='client' ORDER BY id DESC");
$clientsCount = mysqli_num_rows($clients);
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
.licence-thumb{width:96px;height:64px;object-fit:cover;border-radius:12px;border:1px solid #e5e7eb;background:#f8fafc;}
.table-actions{display:flex;gap:10px;flex-wrap:wrap;}
.table-actions .btn{padding:10px 14px;border-radius:10px;font-size:14px;}
@media(max-width:768px){.admin-page-header{align-items:flex-start;flex-direction:column;}.admin-count{text-align:left;width:100%;}}
</style>

<?php include("admin_style.php"); ?>

<div class="container admin-page">
    <section class="admin-page-header">
        <div>
            <span class="admin-kicker">Gestion admin</span>
            <h1>Clients</h1>
            <p>Consultez les comptes clients, leurs emails et leurs permis de conduire.</p>
        </div>

        <div class="admin-count">
            <strong><?= $clientsCount ?></strong>
            <span>Clients</span>
        </div>
    </section>

    <div class="admin-table-card">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Adresse mail</th>
                    <th>Mot de passe</th>
                    <th>Permis</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($client = mysqli_fetch_assoc($clients)): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($client['nom']) ?></strong></td>
                        <td class="muted-text"><?= htmlspecialchars($client['email']) ?></td>
                        <td><span class="password-stars">********</span></td>
                        <td>
                            <?php if(!empty($client['permis_photo'])): ?>
                                <img class="licence-thumb" src="../uploads/permis/<?= htmlspecialchars($client['permis_photo']) ?>" alt="Permis">
                            <?php else: ?>
                                <span class="muted-text">Aucun permis</span>
                            <?php endif; ?>
                        </td>
                        <td class="table-actions">
                            <a class="btn btn-primary" href="edit_user.php?id=<?= $client['id'] ?>&role=client">Edit</a>
                            <a class="btn btn-danger" onclick="return confirm('Supprimer ce client ?')" href="delete_user.php?id=<?= $client['id'] ?>&role=client">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include("../includes/footer.php"); ?>
