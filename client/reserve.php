<?php
include("../includes/role_guard.php");
requireRole("client");

include("../includes/db.php");
include("../includes/reservation_helper.php");

$client_id = $_SESSION['user']['id'];
$car_id    = (int)($_GET['car_id'] ?? 0);

if (!$car_id) {
    header("Location: cars.php");
    exit();
}

$carQuery = mysqli_query($conn, "
    SELECT c.*, u.nom AS agence_nom
    FROM cars c
    INNER JOIN users u ON c.agence_id = u.id
    WHERE c.id = $car_id AND c.disponible = 1
");
$car = mysqli_fetch_assoc($carQuery);

if (!$car) {
    header("Location: cars.php");
    exit();
}

$error = null;

if (isset($_POST['reserve'])) {
    $date_debut = $_POST['date_debut'] ?? '';
    $date_fin   = $_POST['date_fin']   ?? '';

    if (!$date_debut || !$date_fin) {
        $error = "Veuillez sélectionner les deux dates.";
    } elseif ($date_fin <= $date_debut) {
        $error = "La date de fin doit être postérieure à la date de début.";
    } elseif (!isCarAvailable($conn, $car_id, $date_debut, $date_fin)) {
        $error = "Ce véhicule n'est pas disponible pour les dates sélectionnées.";
    } else {
        $deb = mysqli_real_escape_string($conn, $date_debut);
        $fin = mysqli_real_escape_string($conn, $date_fin);
        mysqli_query($conn, "
            INSERT INTO reservations (client_id, car_id, date_debut, date_fin, statut)
            VALUES ($client_id, $car_id, '$deb', '$fin', 'en_attente')
        ");
        mysqli_query($conn, "UPDATE cars SET disponible = 0 WHERE id = $car_id");
        header("Location: dashboard.php");
        exit();
    }
}

$today = date('Y-m-d');
include("../includes/header.php");
?>

<?php include "../admin/admin_style.php"; ?>

<style>
/* ── Page layout ────────────────────────────────────── */
.reserve-layout{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:24px;
    align-items:start;
}

/* ── Car preview panel ──────────────────────────────── */
.car-panel{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:24px;
    overflow:hidden;
    box-shadow:0 14px 34px rgba(15,23,42,.08);
}
.car-panel-img{
    width:100%;
    height:240px;
    object-fit:cover;
    display:block;
}
.car-panel-body{ padding:24px; }
.car-panel-body h2{
    font-size:26px;
    color:#0f172a;
    margin:0 0 6px;
}
.car-panel-agence{
    font-size:14px;
    color:#64748b;
    font-weight:700;
    margin:0 0 20px;
}
.car-specs{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
    margin-bottom:20px;
}
.car-spec-item{
    padding:14px 16px;
    background:#f8fafc;
    border:1px solid #eaf0f7;
    border-radius:14px;
}
.car-spec-item span{
    display:block;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.06em;
    color:#94a3b8;
    margin-bottom:4px;
}
.car-spec-item strong{
    font-size:18px;
    font-weight:900;
    color:#0f172a;
}
.car-spec-item.highlight{
    background:linear-gradient(135deg,#eff6ff,#dbeafe);
    border-color:#bfdbfe;
}
.car-spec-item.highlight strong{ color:#1d4ed8; }

/* ── Form panel ─────────────────────────────────────── */
.form-panel{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:24px;
    padding:32px;
    box-shadow:0 14px 34px rgba(15,23,42,.08);
}
.form-panel-title{
    font-size:20px;
    font-weight:800;
    color:#0f172a;
    margin:0 0 6px;
}
.form-panel-sub{
    font-size:14px;
    color:#64748b;
    margin:0 0 28px;
}
.form-group{ margin-bottom:20px; }
.form-group label{
    display:block;
    font-size:12px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.06em;
    color:#475569;
    margin-bottom:8px;
}
.form-group input[type="date"]{
    width:100%;
    padding:13px 16px;
    border:1.5px solid #e2e8f0;
    border-radius:14px;
    font-size:15px;
    font-weight:600;
    color:#0f172a;
    background:#f8fafc;
    box-sizing:border-box;
    transition:.15s;
    appearance:none;
    cursor:pointer;
}
.form-group input[type="date"]:focus{
    outline:none;
    border-color:#93c5fd;
    box-shadow:0 0 0 4px rgba(37,99,235,.1);
    background:white;
}

/* ── Price preview ──────────────────────────────────── */
.price-preview{
    display:none;
    flex-direction:column;
    gap:10px;
    padding:18px;
    background:linear-gradient(135deg,#eff6ff,#dbeafe);
    border:1px solid #bfdbfe;
    border-radius:16px;
    margin-bottom:24px;
}
.price-row{
    display:flex;
    justify-content:space-between;
    align-items:center;
    font-size:14px;
    color:#334155;
    font-weight:700;
}
.price-row.total{
    padding-top:10px;
    border-top:1px solid #bfdbfe;
    font-size:16px;
    color:#1d4ed8;
    font-weight:900;
}
.price-row.total strong{ font-size:22px; }

/* ── Reserve button ─────────────────────────────────── */
.btn-reserve{
    width:100%;
    padding:15px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    font-size:16px;
    font-weight:800;
    cursor:pointer;
    box-shadow:0 8px 22px rgba(37,99,235,.35);
    transition:.18s ease;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
}
.btn-reserve:hover{
    background:linear-gradient(135deg,#1d4ed8,#1e40af);
    transform:translateY(-2px);
    box-shadow:0 12px 28px rgba(37,99,235,.42);
}
.btn-reserve svg{ flex-shrink:0; }

/* ── Error alert ────────────────────────────────────── */
.reserve-alert{
    display:flex;
    align-items:center;
    gap:10px;
    padding:13px 16px;
    border-radius:12px;
    font-size:14px;
    font-weight:700;
    margin-bottom:20px;
    background:#fee2e2;
    border:1px solid #fecaca;
    color:#991b1b;
}
.reserve-alert::before{
    content:"";
    flex-shrink:0;
    width:8px; height:8px;
    border-radius:50%;
    background:#ef4444;
}

/* ── Notice at bottom ───────────────────────────────── */
.reserve-notice{
    display:flex;
    align-items:flex-start;
    gap:10px;
    padding:14px 16px;
    background:#f0fdf4;
    border:1px solid #bbf7d0;
    border-radius:12px;
    margin-top:16px;
    font-size:13px;
    color:#166534;
    font-weight:600;
    line-height:1.5;
}

@media(max-width:900px){
    .reserve-layout{ grid-template-columns:1fr; }
    .car-panel-img{ height:200px; }
}
</style>

<div class="container admin-dashboard">

    <!-- Page header -->
    <div class="admin-page-header">
        <div>
            <span class="admin-kicker">Espace Client</span>
            <h1>Réserver un véhicule</h1>
            <p><?= htmlspecialchars($car['marque'] . ' ' . $car['modele']) ?> &mdash; <?= htmlspecialchars($car['agence_nom']) ?></p>
        </div>
        <a href="dashboard.php" class="btn" style="background:#f1f5f9;color:#0f172a;box-shadow:none;">
            ← Retour
        </a>
    </div>

    <div class="reserve-layout">

        <!-- ① Car preview -->
        <div class="car-panel">
            <img class="car-panel-img"
                 src="<?= htmlspecialchars($car['image']) ?>"
                 alt="<?= htmlspecialchars($car['marque'] . ' ' . $car['modele']) ?>">
            <div class="car-panel-body">
                <h2><?= htmlspecialchars($car['marque'] . ' ' . $car['modele']) ?></h2>
                <p class="car-panel-agence"><?= htmlspecialchars($car['agence_nom']) ?></p>
                <div class="car-specs">
                    <div class="car-spec-item highlight">
                        <span>Prix / jour</span>
                        <strong><?= number_format($car['prix_jour'], 2) ?> DT</strong>
                    </div>
                    <div class="car-spec-item">
                        <span>Disponibilité</span>
                        <strong style="color:#16a34a;font-size:14px;">Disponible</strong>
                    </div>
                </div>
                <span class="badge-admin badge-accepted" style="font-size:13px;padding:8px 16px;border-radius:999px;">
                    Prête à réserver
                </span>
            </div>
        </div>

        <!-- ② Reservation form -->
        <div class="form-panel">
            <p class="form-panel-title">Choisir les dates</p>
            <p class="form-panel-sub">Sélectionnez votre période de location et confirmez la réservation.</p>

            <?php if ($error): ?>
            <div class="reserve-alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" onsubmit="return validateDates()">

                <div class="form-group">
                    <label for="date_debut">Date de début</label>
                    <input
                        type="date"
                        id="date_debut"
                        name="date_debut"
                        min="<?= $today ?>"
                        value="<?= htmlspecialchars($_POST['date_debut'] ?? '') ?>"
                        required
                        onchange="updatePrice()">
                </div>

                <div class="form-group">
                    <label for="date_fin">Date de fin</label>
                    <input
                        type="date"
                        id="date_fin"
                        name="date_fin"
                        min="<?= $today ?>"
                        value="<?= htmlspecialchars($_POST['date_fin'] ?? '') ?>"
                        required
                        onchange="updatePrice()">
                </div>

                <!-- Live price summary -->
                <div class="price-preview" id="price-preview">
                    <div class="price-row">
                        <span>Durée</span>
                        <span><strong id="days-count">0</strong> jour<span id="days-plural"></span></span>
                    </div>
                    <div class="price-row">
                        <span>Tarif journalier</span>
                        <span><strong id="price-per-day">0</strong> DT</span>
                    </div>
                    <div class="price-row total">
                        <span>Total estimé</span>
                        <strong id="total-price">0</strong>&nbsp;DT
                    </div>
                </div>

                <button type="submit" name="reserve" class="btn-reserve">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M9 12l2 2 4-4"/>
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    Confirmer la réservation
                </button>

            </form>

            <div class="reserve-notice">
                Votre demande sera soumise à l'agence pour confirmation. Vous serez notifié depuis votre tableau de bord.
            </div>
        </div>

    </div>
</div>

<script>
var prixJour = <?= (float)$car['prix_jour'] ?>;

function updatePrice() {
    var debut = document.getElementById('date_debut').value;
    var fin   = document.getElementById('date_fin').value;
    var preview = document.getElementById('price-preview');

    // Keep fin min = debut + 1 day
    if (debut) {
        var next = new Date(debut);
        next.setDate(next.getDate() + 1);
        document.getElementById('date_fin').min = next.toISOString().split('T')[0];
    }

    if (!debut || !fin) { preview.style.display = 'none'; return; }

    var ms   = new Date(fin) - new Date(debut);
    var days = Math.round(ms / 86400000);

    if (days <= 0) { preview.style.display = 'none'; return; }

    var total = days * prixJour;
    document.getElementById('days-count').textContent    = days;
    document.getElementById('days-plural').textContent   = days > 1 ? 's' : '';
    document.getElementById('price-per-day').textContent = prixJour.toFixed(2);
    document.getElementById('total-price').textContent   = total.toFixed(2);
    preview.style.display = 'flex';
}

function validateDates() {
    var debut = document.getElementById('date_debut').value;
    var fin   = document.getElementById('date_fin').value;
    if (fin <= debut) {
        alert('La date de fin doit être postérieure à la date de début.');
        return false;
    }
    return true;
}

// Init on load (in case of POST error repopulation)
updatePrice();
</script>

<?php include("../includes/footer.php"); ?>
