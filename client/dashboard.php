<?php
include "../includes/role_guard.php";
requireRole("client");

include "../includes/db.php";

$client_id = $_SESSION['user']['id'];

// Mark a confirmed reservation as paid (fictive: card data not stored)
if (isset($_POST['pay_reservation'])) {
    $res_id = (int) $_POST['reservation_id'];
    $check  = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT id FROM reservations
        WHERE id = $res_id AND client_id = $client_id AND statut = 'acceptee' AND paiement = 'non_paye'
    "));
    if ($check) {
        mysqli_query($conn, "UPDATE reservations SET paiement = 'paye' WHERE id = $res_id");
    }
    header("Location: dashboard.php");
    exit();
}

// Cancel a pending reservation
if (isset($_POST['cancel_reservation'])) {
    $res_id = (int) $_POST['reservation_id'];
    $row    = mysqli_fetch_assoc(mysqli_query($conn, "
        SELECT car_id FROM reservations
        WHERE id = $res_id AND client_id = $client_id AND statut = 'en_attente'
    "));
    if ($row) {
        $car_id = (int) $row['car_id'];
        mysqli_query($conn, "UPDATE reservations SET statut = 'annulee' WHERE id = $res_id");
        mysqli_query($conn, "UPDATE cars SET disponible = 1 WHERE id = $car_id");
    }
    header("Location: dashboard.php");
    exit();
}

// All active reservations (pending + confirmed)
$resResult = mysqli_query($conn, "
    SELECT r.*, c.marque, c.modele, c.image, c.prix_jour, u.nom AS agence_nom
    FROM reservations r
    INNER JOIN cars c ON r.car_id = c.id
    INNER JOIN users u ON c.agence_id = u.id
    WHERE r.client_id = $client_id
      AND r.statut IN ('en_attente', 'acceptee')
    ORDER BY r.id DESC
");
$pending   = [];
$confirmed = [];
while ($row = mysqli_fetch_assoc($resResult)) {
    if ($row['statut'] === 'en_attente') {
        $pending[] = $row;
    } else {
        $confirmed[] = $row;
    }
}

// Featured priority: acceptee+non_paye > acceptee+paye > en_attente
$featured = null;
foreach ($confirmed as $r) {
    if ($r['paiement'] === 'non_paye') { $featured = $r; break; }
}
if (!$featured && !empty($confirmed)) {
    $featured = $confirmed[0];
}
if (!$featured) {
    $featured = $pending[0] ?? null;
}

// Available cars (exclude any car already reserved/confirmed by this client)
$carsResult = mysqli_query($conn, "
    SELECT c.*, u.nom AS agence_nom
    FROM cars c
    INNER JOIN users u ON c.agence_id = u.id
    WHERE c.disponible = 1
      AND c.id NOT IN (
          SELECT car_id FROM reservations
          WHERE client_id = $client_id AND statut IN ('en_attente','acceptee')
      )
    ORDER BY c.id DESC
");
$availableCars = [];
while ($row = mysqli_fetch_assoc($carsResult)) {
    $availableCars[] = $row;
}

include "../includes/header.php";
?>

<?php include "../admin/admin_style.php"; ?>

<style>
/* ── Hero car thumbnail ─────────────────────────────── */
.hero-car-card{
    flex-shrink:0;
    width:240px;
    height:150px;
    border-radius:18px;
    overflow:hidden;
    border:3px solid rgba(255,255,255,.28);
    box-shadow:0 16px 40px rgba(0,0,0,.35);
}
.hero-car-card img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

/* ── Status pills ────────────────────────────────────── */
.hero-status-pill{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:6px 16px;
    border-radius:999px;
    font-size:13px;
    font-weight:800;
    background:rgba(255,255,255,.18);
    border:1px solid rgba(255,255,255,.32);
    color:white;
    backdrop-filter:blur(4px);
}
.hero-status-pill::before{
    content:"";
    width:8px; height:8px;
    border-radius:50%;
    background:#fbbf24; /* default: yellow for en_attente */
    display:inline-block;
}
.hero-status-pill.pill-confirmed::before { background:#f97316; } /* orange */
.hero-status-pill.pill-active::before    { background:#22c55e; } /* green  */

/* ── Hero actions row (pill + button) ───────────────── */
.hero-actions{
    display:flex;
    align-items:center;
    gap:14px;
    margin-top:14px;
    flex-wrap:wrap;
}

/* ── Pay button ──────────────────────────────────────── */
.btn-pay{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 22px;
    border-radius:12px;
    font-size:14px;
    font-weight:800;
    color:#92400e;
    background:#fbbf24;
    border:none;
    cursor:pointer;
    box-shadow:0 8px 20px rgba(251,191,36,.45);
    transition:.18s ease;
}
.btn-pay:hover{
    background:#f59e0b;
    transform:translateY(-2px);
}
.btn-pay svg{ flex-shrink:0; }

/* ── Remaining-days timer ────────────────────────────── */
.hero-timer{
    display:inline-flex;
    align-items:baseline;
    gap:6px;
    padding:6px 18px;
    border-radius:12px;
    background:rgba(34,197,94,.22);
    border:1px solid rgba(34,197,94,.4);
    backdrop-filter:blur(4px);
}
.timer-number{
    font-size:22px;
    font-weight:900;
    color:white;
    line-height:1;
}
.timer-label{
    font-size:13px;
    font-weight:700;
    color:rgba(255,255,255,.85);
}

/* ── Card grid ───────────────────────────────────────── */
.dashboard-section-title{
    font-size:20px;
    font-weight:800;
    color:#0f172a;
    margin:0 0 16px;
}
.res-cards-grid{
    display:grid;
    grid-template-columns:repeat(3,minmax(0,1fr));
    gap:20px;
    margin-bottom:32px;
}
.res-card{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:20px;
    box-shadow:0 14px 34px rgba(15,23,42,.08);
    overflow:hidden;
    transition:.22s ease;
}
.res-card:hover{
    transform:translateY(-4px);
    box-shadow:0 22px 48px rgba(15,23,42,.13);
}
.res-card-img img{
    width:100%;
    height:180px;
    object-fit:cover;
    display:block;
}
.res-card-body{ padding:20px; }
.res-card-body h3{ font-size:18px; margin:0 0 4px; }
.res-agence{ color:#6b7280; font-size:13px; margin-bottom:12px; }

/* notice banners inside cards */
.res-pending-notice,
.res-topay-notice,
.res-confirmed-notice{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:13px;
    font-weight:800;
    border-radius:10px;
    padding:9px 13px;
    margin-bottom:12px;
}
.res-pending-notice{
    color:#92400e; background:#fef3c7; border:1px solid #fde68a;
}
.res-pending-notice::before{
    content:""; flex-shrink:0; width:8px; height:8px;
    border-radius:50%; background:#f59e0b;
}
.res-topay-notice{
    color:#9a3412; background:#ffedd5; border:1px solid #fed7aa;
}
.res-topay-notice::before{
    content:""; flex-shrink:0; width:8px; height:8px;
    border-radius:50%; background:#f97316;
}
.res-confirmed-notice{
    color:#166534; background:#dcfce7; border:1px solid #bbf7d0;
}
.res-confirmed-notice::before{
    content:""; flex-shrink:0; width:8px; height:8px;
    border-radius:50%; background:#22c55e;
}

.res-dates{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
    font-size:13px;
    font-weight:700;
    color:#374151;
    padding:10px 12px;
    background:#f8fafc;
    border-radius:10px;
    margin-bottom:14px;
    border:1px solid #eaf0f7;
}
.res-footer{
    display:flex;
    align-items:center;
    justify-content:space-between;
    flex-wrap:wrap;
    gap:8px;
}
.res-price, .res-car-price{
    font-size:14px;
    font-weight:800;
    color:#0f172a;
    margin-bottom:16px;
}

/* ── Payment Modal ───────────────────────────────────── */
.pay-overlay{
    display:none;
    position:fixed;
    inset:0;
    z-index:9000;
    background:rgba(15,23,42,.62);
    backdrop-filter:blur(6px);
    align-items:center;
    justify-content:center;
    padding:20px;
}
.pay-overlay.open{ display:flex; }
.pay-modal{
    width:100%;
    max-width:440px;
    background:white;
    border-radius:24px;
    box-shadow:0 32px 80px rgba(15,23,42,.28);
    overflow:hidden;
    animation:slideUp .28s ease;
}
@keyframes slideUp{
    from{ opacity:0; transform:translateY(28px); }
    to  { opacity:1; transform:translateY(0);    }
}
.pay-modal-header{
    padding:28px 28px 0;
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:12px;
}
.pay-modal-header h2{
    font-size:22px;
    color:#0f172a;
    margin:0;
}
.pay-modal-header p{
    font-size:14px;
    color:#64748b;
    margin:4px 0 0;
}
.pay-modal-close{
    flex-shrink:0;
    width:36px; height:36px;
    border-radius:50%;
    background:#f1f5f9;
    border:none;
    cursor:pointer;
    display:grid;
    place-items:center;
    font-size:18px;
    color:#475569;
    transition:.15s;
}
.pay-modal-close:hover{ background:#e2e8f0; }

/* card visual */
.pay-card-visual{
    margin:22px 28px 0;
    height:120px;
    border-radius:16px;
    background:linear-gradient(135deg,#1e3a8a,#2563eb 60%,#3b82f6);
    padding:18px 20px;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
    color:white;
    position:relative;
    overflow:hidden;
}
.pay-card-visual::after{
    content:"";
    position:absolute;
    right:-30px; top:-30px;
    width:140px; height:140px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
}
.pay-card-visual::before{
    content:"";
    position:absolute;
    right:30px; top:30px;
    width:90px; height:90px;
    border-radius:50%;
    background:rgba(255,255,255,.06);
}
.pay-card-num{
    font-size:17px;
    font-weight:700;
    letter-spacing:.14em;
    position:relative;
}
.pay-card-meta{
    display:flex;
    justify-content:space-between;
    font-size:12px;
    font-weight:700;
    opacity:.85;
    position:relative;
}

/* form inside modal */
.pay-form{ padding:22px 28px 28px; }
.pay-form-group{ margin-bottom:16px; }
.pay-form-group label{
    display:block;
    font-size:12px;
    font-weight:800;
    color:#475569;
    text-transform:uppercase;
    letter-spacing:.06em;
    margin-bottom:6px;
}
.pay-form-group input{
    width:100%;
    padding:12px 14px;
    border:1.5px solid #e2e8f0;
    border-radius:12px;
    font-size:15px;
    font-weight:600;
    color:#0f172a;
    background:#f8fafc;
    box-sizing:border-box;
    transition:.15s;
}
.pay-form-group input:focus{
    outline:none;
    border-color:#93c5fd;
    box-shadow:0 0 0 4px rgba(37,99,235,.1);
    background:white;
}
.pay-form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
}
.pay-total-box{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:14px 16px;
    background:#f0f9ff;
    border:1px solid #bae6fd;
    border-radius:12px;
    margin-bottom:20px;
}
.pay-total-box span{ font-size:14px; font-weight:700; color:#0369a1; }
.pay-total-box strong{ font-size:20px; font-weight:900; color:#0c4a6e; }
.pay-submit{
    width:100%;
    padding:14px;
    border-radius:14px;
    border:none;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    font-size:16px;
    font-weight:800;
    cursor:pointer;
    box-shadow:0 8px 22px rgba(37,99,235,.35);
    transition:.18s ease;
}
.pay-submit:hover{
    background:linear-gradient(135deg,#1d4ed8,#1e40af);
    transform:translateY(-1px);
}

@media(max-width:992px){ .res-cards-grid{ grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media(max-width:700px){
    .hero-car-card{ width:100%; height:160px; }
    .res-cards-grid{ grid-template-columns:1fr; }
    .pay-form-row{ grid-template-columns:1fr; }
}
</style>

<div class="container admin-dashboard">

    <?php
    /* ────── Shared hero calc ────── */
    if ($featured) {
        $hDays  = max(1, (int)((strtotime($featured['date_fin']) - strtotime($featured['date_debut'])) / 86400));
        $hTotal = $hDays * $featured['prix_jour'];
    }
    ?>

    <!-- ══ HERO ══════════════════════════════════════════════════ -->
    <?php if (!$featured): ?>

        <section class="admin-hero">
            <div>
                <span class="admin-kicker">Espace Client</span>
                <h1>Mes Réservations</h1>
                <p>Suivez l'état de toutes vos demandes de réservation en temps réel.</p>
            </div>
            <a class="btn btn-primary" href="cars.php">Réserver une voiture</a>
        </section>

    <?php elseif ($featured['statut'] === 'en_attente'): ?>

        <!-- Pending → yellow pill -->
        <section class="admin-hero">
            <div>
                <span class="admin-kicker">Espace Client</span>
                <h1><?= htmlspecialchars($featured['marque'] . ' ' . $featured['modele']) ?></h1>
                <p>
                    Du <?= htmlspecialchars($featured['date_debut']) ?>
                    au <?= htmlspecialchars($featured['date_fin']) ?>
                    &mdash; <?= $hDays ?> jour<?= $hDays > 1 ? 's' : '' ?>
                    (<?= number_format($hTotal, 2) ?> DT)
                </p>
                <div class="hero-actions">
                    <span class="hero-status-pill">En attente de confirmation</span>
                </div>
            </div>
            <div class="hero-car-card">
                <img src="<?= htmlspecialchars($featured['image']) ?>" alt="voiture">
            </div>
        </section>

    <?php elseif ($featured['paiement'] === 'non_paye'): ?>

        <!-- Confirmed, payment required → orange pill + Pay button -->
        <section class="admin-hero">
            <div>
                <span class="admin-kicker">Espace Client</span>
                <h1><?= htmlspecialchars($featured['marque'] . ' ' . $featured['modele']) ?></h1>
                <p>
                    Du <?= htmlspecialchars($featured['date_debut']) ?>
                    au <?= htmlspecialchars($featured['date_fin']) ?>
                    &mdash; <?= $hDays ?> jour<?= $hDays > 1 ? 's' : '' ?>
                    (<?= number_format($hTotal, 2) ?> DT)
                </p>
                <div class="hero-actions">
                    <span class="hero-status-pill pill-confirmed">Réservation confirmée</span>
                    <button class="btn-pay" onclick="openPayModal(
                        <?= $featured['id'] ?>,
                        '<?= number_format($hTotal, 2) ?>',
                        '<?= htmlspecialchars($featured['marque'] . ' ' . $featured['modele'], ENT_QUOTES) ?>'
                    )">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                            <line x1="1" y1="10" x2="23" y2="10"/>
                        </svg>
                        Payer maintenant
                    </button>
                </div>
            </div>
            <div class="hero-car-card">
                <img src="<?= htmlspecialchars($featured['image']) ?>" alt="voiture">
            </div>
        </section>

    <?php else: ?>

        <!-- Active rental (acceptee + paye) → green pill + countdown -->
        <?php
        $now       = strtotime(date('Y-m-d'));
        $fin       = strtotime($featured['date_fin']);
        $remaining = max(0, (int)(($fin - $now) / 86400));
        ?>
        <section class="admin-hero">
            <div>
                <span class="admin-kicker">Espace Client</span>
                <h1><?= htmlspecialchars($featured['marque'] . ' ' . $featured['modele']) ?></h1>
                <p>
                    Du <?= htmlspecialchars($featured['date_debut']) ?>
                    au <?= htmlspecialchars($featured['date_fin']) ?>
                    &mdash; <?= $hDays ?> jour<?= $hDays > 1 ? 's' : '' ?>
                    (<?= number_format($hTotal, 2) ?> DT)
                </p>
                <div class="hero-actions">
                    <span class="hero-status-pill pill-active">Location en cours</span>
                    <div class="hero-timer">
                        <?php if ($remaining > 0): ?>
                            <span class="timer-number"><?= $remaining ?></span>
                            <span class="timer-label">jour<?= $remaining > 1 ? 's' : '' ?> restant<?= $remaining > 1 ? 's' : '' ?></span>
                        <?php else: ?>
                            <span class="timer-number">Dernier</span>
                            <span class="timer-label">jour de location</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="hero-car-card">
                <img src="<?= htmlspecialchars($featured['image']) ?>" alt="voiture">
            </div>
        </section>

    <?php endif; ?>


    <!-- ══ CARD GRID ═════════════════════════════════════════════ -->
    <?php if (!empty($confirmed) || !empty($pending) || !empty($availableCars)): ?>
        <p class="dashboard-section-title">Mes réservations &amp; voitures disponibles</p>
        <div class="res-cards-grid">

            <!-- ① Confirmed reservations -->
            <?php foreach ($confirmed as $r):
                $days  = max(1, (int)((strtotime($r['date_fin']) - strtotime($r['date_debut'])) / 86400));
                $total = $days * $r['prix_jour'];
                $now   = strtotime(date('Y-m-d'));
                $rem   = max(0, (int)((strtotime($r['date_fin']) - $now) / 86400));
            ?>
            <div class="res-card">
                <div class="res-card-img">
                    <img src="<?= htmlspecialchars($r['image']) ?>" alt="voiture">
                </div>
                <div class="res-card-body">
                    <h3><?= htmlspecialchars($r['marque'] . ' ' . $r['modele']) ?></h3>
                    <p class="res-agence"><?= htmlspecialchars($r['agence_nom']) ?></p>

                    <?php if ($r['paiement'] === 'non_paye'): ?>
                        <div class="res-topay-notice">Confirmée — paiement requis</div>
                    <?php else: ?>
                        <div class="res-confirmed-notice">
                            En cours &mdash;
                            <?= $rem > 0 ? "$rem jour" . ($rem > 1 ? 's' : '') . " restant" . ($rem > 1 ? 's' : '') : 'dernier jour' ?>
                        </div>
                    <?php endif; ?>

                    <div class="res-dates">
                        <span>Du <?= htmlspecialchars($r['date_debut']) ?></span>
                        <span>·</span>
                        <span>au <?= htmlspecialchars($r['date_fin']) ?></span>
                    </div>
                    <div class="res-footer">
                        <span class="res-price">
                            <?= $days ?> jour<?= $days > 1 ? 's' : '' ?>
                            &mdash; <?= number_format($total, 2) ?> DT
                        </span>
                        <span class="badge-admin <?= $r['paiement'] === 'paye' ? 'badge-paid' : 'badge-unpaid' ?>">
                            <?= $r['paiement'] === 'paye' ? 'Payée' : 'Non payée' ?>
                        </span>
                    </div>

                    <?php if ($r['paiement'] === 'non_paye'): ?>
                    <button
                        class="btn-pay"
                        style="width:100%;margin-top:12px;justify-content:center;"
                        onclick="openPayModal(
                            <?= $r['id'] ?>,
                            '<?= number_format($total, 2) ?>',
                            '<?= htmlspecialchars($r['marque'] . ' ' . $r['modele'], ENT_QUOTES) ?>'
                        )">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <rect x="1" y="4" width="22" height="16" rx="2" ry="2"/>
                            <line x1="1" y1="10" x2="23" y2="10"/>
                        </svg>
                        Payer cette réservation
                    </button>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- ② Pending reservations (cancel button) -->
            <?php foreach ($pending as $r):
                $days  = max(1, (int)((strtotime($r['date_fin']) - strtotime($r['date_debut'])) / 86400));
                $total = $days * $r['prix_jour'];
            ?>
            <div class="res-card">
                <div class="res-card-img">
                    <img src="<?= htmlspecialchars($r['image']) ?>" alt="voiture">
                </div>
                <div class="res-card-body">
                    <h3><?= htmlspecialchars($r['marque'] . ' ' . $r['modele']) ?></h3>
                    <p class="res-agence"><?= htmlspecialchars($r['agence_nom']) ?></p>
                    <div class="res-pending-notice">En attente de confirmation</div>
                    <div class="res-dates">
                        <span>Du <?= htmlspecialchars($r['date_debut']) ?></span>
                        <span>·</span>
                        <span>au <?= htmlspecialchars($r['date_fin']) ?></span>
                    </div>
                    <div class="res-footer">
                        <span class="res-price">
                            <?= $days ?> jour<?= $days > 1 ? 's' : '' ?>
                            &mdash; <?= number_format($total, 2) ?> DT
                        </span>
                        <span class="badge-admin badge-unpaid">Non payée</span>
                    </div>
                    <form method="POST" style="margin-top:12px;">
                        <input type="hidden" name="reservation_id" value="<?= $r['id'] ?>">
                        <button
                            type="submit"
                            name="cancel_reservation"
                            class="btn btn-danger"
                            style="width:100%;"
                            onclick="return confirm('Annuler cette demande ?')">
                            Annuler la demande
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>

            <!-- ③ Available cars -->
            <?php foreach ($availableCars as $car): ?>
            <div class="res-card">
                <div class="res-card-img">
                    <img src="<?= htmlspecialchars($car['image']) ?>" alt="voiture">
                </div>
                <div class="res-card-body">
                    <h3><?= htmlspecialchars($car['marque'] . ' ' . $car['modele']) ?></h3>
                    <p class="res-agence"><?= htmlspecialchars($car['agence_nom']) ?></p>
                    <p class="res-car-price"><?= htmlspecialchars($car['prix_jour']) ?> DT / jour</p>
                    <a class="btn btn-primary" href="reserve.php?car_id=<?= $car['id'] ?>">Réserver</a>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    <?php else: ?>
        <div class="admin-panel" style="text-align:center;padding:50px 30px;">
            <p style="color:#6b7280;font-size:18px;margin-bottom:20px;">Aucune voiture disponible pour le moment.</p>
        </div>
    <?php endif; ?>

</div>


<!-- ══ PAYMENT MODAL ══════════════════════════════════════════════ -->
<div class="pay-overlay" id="payModal" onclick="closePayModalOutside(event)">
    <div class="pay-modal" role="dialog" aria-modal="true" aria-labelledby="payModalTitle">

        <div class="pay-modal-header">
            <div>
                <h2 id="payModalTitle">Paiement sécurisé</h2>
                <p id="payModalCar">Réservation</p>
            </div>
            <button class="pay-modal-close" onclick="closePayModal()" aria-label="Fermer">&times;</button>
        </div>

        <!-- Card visual preview -->
        <div class="pay-card-visual">
            <div class="pay-card-num" id="cardPreviewNum">•••• •••• •••• ••••</div>
            <div class="pay-card-meta">
                <span id="cardPreviewName">NOM PRÉNOM</span>
                <span id="cardPreviewExp">MM/AA</span>
            </div>
        </div>

        <!-- Payment form (fictive — card data not stored) -->
        <form class="pay-form" method="POST" onsubmit="return validatePayForm()">
            <input type="hidden" name="reservation_id" id="pay_res_id" value="">
            <input type="hidden" name="pay_reservation" value="1">

            <div class="pay-form-group">
                <label>Numéro de carte</label>
                <input
                    type="text"
                    id="cardNumber"
                    name="card_number_display"
                    placeholder="1234 5678 9012 3456"
                    maxlength="19"
                    inputmode="numeric"
                    autocomplete="cc-number"
                    oninput="formatCardNumber(this)">
            </div>

            <div class="pay-form-group">
                <label>Titulaire de la carte</label>
                <input
                    type="text"
                    id="cardName"
                    name="card_holder_display"
                    placeholder="Ahmed Ben Ali"
                    autocomplete="cc-name"
                    oninput="updateCardName(this)">
            </div>

            <div class="pay-form-row">
                <div class="pay-form-group">
                    <label>Date d'expiration</label>
                    <input
                        type="text"
                        id="cardExpiry"
                        name="card_expiry_display"
                        placeholder="MM/AA"
                        maxlength="5"
                        inputmode="numeric"
                        autocomplete="cc-exp"
                        oninput="formatExpiry(this)">
                </div>
                <div class="pay-form-group">
                    <label>CVV</label>
                    <input
                        type="password"
                        id="cardCvv"
                        name="card_cvv_display"
                        placeholder="•••"
                        maxlength="4"
                        inputmode="numeric"
                        autocomplete="cc-csc">
                </div>
            </div>

            <div class="pay-total-box">
                <span>Montant total</span>
                <strong id="payTotalDisplay">0.00 DT</strong>
            </div>

            <button type="submit" class="pay-submit">Confirmer le paiement</button>
        </form>
    </div>
</div>

<script>
function openPayModal(resId, total, carName) {
    document.getElementById('pay_res_id').value      = resId;
    document.getElementById('payTotalDisplay').textContent = total + ' DT';
    document.getElementById('payModalCar').textContent     = carName;
    document.getElementById('payModal').classList.add('open');
    document.body.style.overflow = 'hidden';
    // reset form fields & preview
    ['cardNumber','cardName','cardExpiry','cardCvv'].forEach(function(id){
        document.getElementById(id).value = '';
    });
    document.getElementById('cardPreviewNum').textContent  = '•••• •••• •••• ••••';
    document.getElementById('cardPreviewName').textContent = 'NOM PRÉNOM';
    document.getElementById('cardPreviewExp').textContent  = 'MM/AA';
}

function closePayModal() {
    document.getElementById('payModal').classList.remove('open');
    document.body.style.overflow = '';
}

function closePayModalOutside(e) {
    if (e.target === document.getElementById('payModal')) closePayModal();
}

function formatCardNumber(input) {
    var v = input.value.replace(/\D/g, '').substring(0, 16);
    input.value = v.replace(/(.{4})/g, '$1 ').trim();
    document.getElementById('cardPreviewNum').textContent =
        (v + '................').substring(0, 16)
            .replace(/(.{4})/g, '$1 ').trim().replace(/[^• ]/g, function(c, i) {
                return i < v.length ? c : '•';
            }) || '•••• •••• •••• ••••';
    // simpler preview: show actual digits
    var disp = input.value || '•••• •••• •••• ••••';
    if (v.length < 16) {
        var padded = (v + '0000000000000000').substring(0, 16);
        disp = padded.replace(/(.{4})/g, '$1 ').trim();
        disp = disp.substring(0, v + Math.floor(v.length / 4)).replace(/\d(?= *\d{0,}$)/g, function(c, i) {
            return i >= v.length + Math.floor(v.length / 4) ? '•' : c;
        });
    }
    document.getElementById('cardPreviewNum').textContent = input.value || '•••• •••• •••• ••••';
}

function updateCardName(input) {
    document.getElementById('cardPreviewName').textContent =
        input.value.toUpperCase() || 'NOM PRÉNOM';
}

function formatExpiry(input) {
    var v = input.value.replace(/\D/g, '').substring(0, 4);
    if (v.length >= 3) {
        input.value = v.substring(0, 2) + '/' + v.substring(2);
    } else {
        input.value = v;
    }
    document.getElementById('cardPreviewExp').textContent = input.value || 'MM/AA';
}

function validatePayForm() {
    var num    = document.getElementById('cardNumber').value.replace(/\s/g, '');
    var name   = document.getElementById('cardName').value.trim();
    var expiry = document.getElementById('cardExpiry').value;
    var cvv    = document.getElementById('cardCvv').value;

    if (num.length !== 16) {
        alert('Numéro de carte invalide (16 chiffres requis).');
        return false;
    }
    if (!name) {
        alert('Veuillez saisir le nom du titulaire.');
        return false;
    }
    if (!/^\d{2}\/\d{2}$/.test(expiry)) {
        alert('Date d\'expiration invalide (MM/AA).');
        return false;
    }
    if (cvv.length < 3) {
        alert('CVV invalide.');
        return false;
    }
    return true;
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closePayModal();
});
</script>

<?php include "../includes/footer.php"; ?>
