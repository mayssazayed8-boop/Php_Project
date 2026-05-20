<?php
include("../includes/role_guard.php");
requireRole("admin");

include("../includes/auth.php");
include("../includes/db.php");
include("../includes/header.php");

$clients = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users WHERE role='client'")
);

$agences = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM users WHERE role='agence'")
);

$reservations = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM reservations")
);

$cars = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM cars")
);

$pendingReservations = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM reservations WHERE statut='en_attente'")
);

$paidReservations = mysqli_num_rows(
    mysqli_query($conn, "SELECT * FROM reservations WHERE paiement='paye'")
);
?>

<style>
body{
    background:#f3f6fb;
}

.admin-dashboard{
    max-width:1180px;
}

.admin-hero{
    min-height:250px;
    display:flex;
    align-items:flex-end;
    justify-content:space-between;
    gap:24px;
    padding:38px;
    margin-bottom:26px;
    border-radius:20px;
    color:white;
    background:
        linear-gradient(135deg, rgba(15,23,42,0.94), rgba(37,99,235,0.78)),
        url("https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=1400") center/cover;
    box-shadow:0 24px 60px rgba(15,23,42,0.22);
}

.admin-hero h1{
    color:white;
    font-size:46px;
    line-height:1.05;
    margin:8px 0 12px;
}

.admin-hero p{
    max-width:560px;
    color:rgba(255,255,255,0.86);
    font-size:17px;
}

.admin-kicker{
    display:inline-block;
    color:#bfdbfe;
    font-size:13px;
    font-weight:800;
    letter-spacing:.08em;
    text-transform:uppercase;
}

.admin-stats-grid{
    display:grid;
    grid-template-columns:repeat(4, minmax(0, 1fr));
    gap:18px;
    margin-bottom:24px;
}

.admin-stat-card{
    position:relative;
    min-height:170px;
    padding:24px;
    border:1px solid #e5e7eb;
    border-radius:16px;
    background:white;
    color:#111827;
    text-decoration:none;
    box-shadow:0 14px 34px rgba(15,23,42,0.08);
    transition:.25s ease;
}

.admin-stat-card:hover{
    transform:translateY(-4px);
    box-shadow:0 20px 42px rgba(15,23,42,0.12);
}

.admin-stat-card h2{
    margin-top:34px;
    font-size:44px;
    line-height:1;
}

.admin-stat-card p{
    margin-top:10px;
    color:#6b7280;
    font-size:15px;
}

.stat-icon{
    position:absolute;
    top:18px;
    right:18px;
    width:40px;
    height:40px;
    display:grid;
    place-items:center;
    border-radius:12px;
    background:#eff6ff;
    color:#2563eb;
    font-weight:800;
}

.admin-panel{
    padding:28px;
    margin-bottom:24px;
    border:1px solid #e5e7eb;
    border-radius:16px;
    background:white;
    box-shadow:0 14px 34px rgba(15,23,42,0.07);
}

.panel-heading h2{
    margin-top:4px;
    font-size:28px;
}

.status-grid{
    display:grid;
    grid-template-columns:repeat(3, minmax(0, 1fr));
    gap:14px;
    margin-top:18px;
}

.status-item{
    padding:20px;
    border-radius:14px;
    background:#f8fafc;
    border:1px solid #eef2f7;
}

.status-item span{
    display:block;
    color:#6b7280;
    font-weight:700;
}

.status-item strong{
    display:block;
    margin-top:8px;
    font-size:30px;
    color:#111827;
}

.admin-actions{
    display:grid;
    grid-template-columns:repeat(3, minmax(0, 1fr));
    gap:16px;
}

.admin-actions a{
    padding:22px;
    border-radius:16px;
    border:1px solid #e5e7eb;
    background:white;
    color:#111827;
    text-decoration:none;
    box-shadow:0 12px 30px rgba(15,23,42,0.06);
    transition:.25s ease;
}

.admin-actions a:hover{
    border-color:#bfdbfe;
    transform:translateY(-3px);
}

.admin-actions strong,
.admin-actions span{
    display:block;
}

.admin-actions strong{
    margin-bottom:8px;
    font-size:18px;
}

.admin-actions span{
    color:#6b7280;
    font-size:14px;
}

@media(max-width:992px){
    .admin-stats-grid,
    .admin-actions{
        grid-template-columns:repeat(2, minmax(0, 1fr));
    }
}

@media(max-width:700px){
    .admin-hero{
        align-items:flex-start;
        flex-direction:column;
        padding:26px;
    }

    .admin-hero h1{
        font-size:34px;
    }

    .admin-stats-grid,
    .status-grid,
    .admin-actions{
        grid-template-columns:1fr;
    }
}
</style>

<?php include("admin_style.php"); ?>

<div class="container admin-dashboard">
    <section class="admin-hero">
        <div>
            <span class="admin-kicker">Espace administrateur</span>
            <h1>Dashboard Admin</h1>
            <p>Suivez les clients, les agences et les reservations depuis un seul espace clair.</p>
        </div>

        <a class="btn btn-primary" href="reservations.php">Voir les reservations</a>
    </section>

    <div class="admin-stats-grid">
        <a class="admin-stat-card dashboard-card-link" href="clients.php">
            <span class="stat-icon">C</span>
            <h2><?php echo $clients; ?></h2>
            <p>Nombre total des clients</p>
        </a>

        <a class="admin-stat-card dashboard-card-link" href="agences.php">
            <span class="stat-icon">A</span>
            <h2><?php echo $agences; ?></h2>
            <p>Nombre total des agences</p>
        </a>

        <a class="admin-stat-card dashboard-card-link" href="reservations.php">
            <span class="stat-icon">R</span>
            <h2><?php echo $reservations; ?></h2>
            <p>Nombre total des reservations</p>
        </a>

        <div class="admin-stat-card">
            <span class="stat-icon">V</span>
            <h2><?php echo $cars; ?></h2>
            <p>Voitures ajoutees</p>
        </div>
    </div>

    <section class="admin-panel">
        <div class="panel-heading">
            <div>
                <span class="admin-kicker">Apercu rapide</span>
                <h2>Etat des reservations</h2>
            </div>
        </div>

        <div class="status-grid">
            <div class="status-item">
                <span>En attente</span>
                <strong><?php echo $pendingReservations; ?></strong>
            </div>

            <div class="status-item">
                <span>Payees</span>
                <strong><?php echo $paidReservations; ?></strong>
            </div>

            <div class="status-item">
                <span>Total</span>
                <strong><?php echo $reservations; ?></strong>
            </div>
        </div>
    </section>

    <section class="admin-actions">
        <a href="clients.php">
            <strong>Gestion des clients</strong>
            <span>Consulter, modifier ou supprimer les comptes clients.</span>
        </a>

        <a href="agences.php">
            <strong>Gestion des agences</strong>
            <span>Voir les agences, leurs voitures et leurs reservations.</span>
        </a>

        <a href="reservations.php">
            <strong>Gestion des reservations</strong>
            <span>Modifier les dates, le statut et le paiement.</span>
        </a>
    </section>
</div>

<?php include("../includes/footer.php"); ?>
