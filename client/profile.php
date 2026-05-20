<?php
include "../includes/role_guard.php";
requireRole("client");

include "../includes/db.php";

$client_id = $_SESSION['user']['id'];

// Fresh user from DB
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $client_id"));

$errors  = [];
$success = false;

if (isset($_POST['save_profile'])) {
    $nom   = trim(mysqli_real_escape_string($conn, $_POST['nom']   ?? ''));
    $email = trim(mysqli_real_escape_string($conn, $_POST['email'] ?? ''));
    $pass  = $_POST['new_password']     ?? '';
    $pass2 = $_POST['confirm_password'] ?? '';

    if (!$nom)   $errors[] = "Le nom est obligatoire.";
    if (!$email) $errors[] = "L'adresse e-mail est obligatoire.";

    if ($email) {
        $dup = mysqli_fetch_assoc(mysqli_query($conn,
            "SELECT id FROM users WHERE email = '$email' AND id != $client_id"
        ));
        if ($dup) $errors[] = "Cette adresse e-mail est déjà utilisée par un autre compte.";
    }

    if ($pass && $pass !== $pass2)      $errors[] = "Les mots de passe ne correspondent pas.";
    if ($pass && strlen($pass) < 6)     $errors[] = "Le mot de passe doit contenir au moins 6 caractères.";

    // Permis photo upload
    $permis = $user['permis_photo'];
    if (isset($_FILES['permis']) && $_FILES['permis']['error'] === UPLOAD_ERR_OK) {
        $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
        $mime    = mime_content_type($_FILES['permis']['tmp_name']);
        if (!in_array($mime, $allowed)) {
            $errors[] = "Format non accepté (JPEG, PNG, WEBP ou GIF uniquement).";
        } else {
            $ext      = strtolower(pathinfo($_FILES['permis']['name'], PATHINFO_EXTENSION));
            $filename = 'permis_' . $client_id . '_' . time() . '.' . $ext;
            $uploadDir = "../uploads/permis/";
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            if (move_uploaded_file($_FILES['permis']['tmp_name'], $uploadDir . $filename)) {
                $permis = $filename;
            }
        }
    }

    if (empty($errors)) {
        $permisEsc = mysqli_real_escape_string($conn, $permis);
        if ($pass) {
            $hash = mysqli_real_escape_string($conn, password_hash($pass, PASSWORD_DEFAULT));
            mysqli_query($conn, "UPDATE users SET nom='$nom', email='$email', password='$hash', permis_photo='$permisEsc' WHERE id=$client_id");
        } else {
            mysqli_query($conn, "UPDATE users SET nom='$nom', email='$email', permis_photo='$permisEsc' WHERE id=$client_id");
        }
        $_SESSION['user']['nom']   = $_POST['nom'];
        $_SESSION['user']['email'] = $_POST['email'];
        $user    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $client_id"));
        $success = true;
    }
}

// Full reservation history (all statuses)
$histResult = mysqli_query($conn, "
    SELECT r.*, c.marque, c.modele, c.image, c.prix_jour, u.nom AS agence_nom
    FROM reservations r
    INNER JOIN cars c ON r.car_id = c.id
    INNER JOIN users u ON c.agence_id = u.id
    WHERE r.client_id = $client_id
    ORDER BY r.id DESC
");
$history  = [];
$statTotals   = 0;
$statAccepted = 0;
$statPending  = 0;
$statPaid     = 0;
while ($row = mysqli_fetch_assoc($histResult)) {
    $row['_days']  = max(1, (int)(( strtotime($row['date_fin']) - strtotime($row['date_debut']) ) / 86400));
    $row['_total'] = $row['_days'] * $row['prix_jour'];
    $history[]     = $row;
    $statTotals++;
    if ($row['statut']   === 'acceptee')   $statAccepted++;
    if ($row['statut']   === 'en_attente') $statPending++;
    if ($row['paiement'] === 'paye')       $statPaid++;
}

// Avatar initials
$initials = strtoupper(mb_substr($user['nom'], 0, 1));
if (strpos($user['nom'], ' ') !== false) {
    $parts     = explode(' ', $user['nom'], 2);
    $initials  = strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
}

$statutLabels = [
    'en_attente' => 'En attente',
    'acceptee'   => 'Confirmée',
    'refusee'    => 'Refusée',
    'annulee'    => 'Annulée',
];
$statutBadges = [
    'en_attente' => 'badge-pending',
    'acceptee'   => 'badge-accepted',
    'refusee'    => 'badge-refused',
    'annulee'    => 'badge-cancelled',
];

include "../includes/header.php";
?>

<?php include "../admin/admin_style.php"; ?>

<style>
/* ── Profile layout ─────────────────────────────────── */
.profile-layout{
    display:grid;
    grid-template-columns:1fr 340px;
    gap:24px;
    align-items:start;
    margin-bottom:24px;
}

/* ── Form panel ─────────────────────────────────────── */
.profile-form-panel{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:24px;
    padding:32px;
    box-shadow:0 14px 34px rgba(15,23,42,.08);
}
.profile-section-title{
    font-size:16px;
    font-weight:800;
    color:#0f172a;
    margin:0 0 18px;
    padding-bottom:14px;
    border-bottom:1px solid #f1f5f9;
}
.profile-section-title + .profile-section-title,
.pf-divider{
    margin-top:28px;
    padding-top:28px;
    border-top:1px solid #f1f5f9;
}
.pf-group{ margin-bottom:18px; }
.pf-group label{
    display:block;
    font-size:12px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.06em;
    color:#475569;
    margin-bottom:8px;
}
.pf-group input[type="text"],
.pf-group input[type="email"],
.pf-group input[type="password"]{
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
}
.pf-group input:focus{
    outline:none;
    border-color:#93c5fd;
    box-shadow:0 0 0 4px rgba(37,99,235,.1);
    background:white;
}
.pf-group input[type="file"]{
    width:100%;
    padding:10px 14px;
    border:1.5px dashed #cbd5e1;
    border-radius:14px;
    font-size:14px;
    color:#475569;
    background:#f8fafc;
    box-sizing:border-box;
    cursor:pointer;
}
.pf-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:14px;
}
.pf-hint{
    font-size:12px;
    color:#94a3b8;
    font-weight:600;
    margin-top:5px;
}
.pf-permis-preview{
    width:100%;
    max-height:160px;
    object-fit:contain;
    border-radius:14px;
    border:1px solid #e2e8f0;
    background:#f8fafc;
    margin-top:10px;
    display:block;
}
.pf-save-btn{
    width:100%;
    padding:14px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    color:white;
    font-size:15px;
    font-weight:800;
    cursor:pointer;
    box-shadow:0 8px 22px rgba(37,99,235,.32);
    transition:.18s ease;
    margin-top:8px;
}
.pf-save-btn:hover{
    background:linear-gradient(135deg,#1d4ed8,#1e40af);
    transform:translateY(-2px);
}

/* ── Right sidebar ──────────────────────────────────── */
.profile-sidebar{
    display:flex;
    flex-direction:column;
    gap:20px;
}
.profile-id-card{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:24px;
    padding:28px;
    box-shadow:0 14px 34px rgba(15,23,42,.08);
    text-align:center;
}
.profile-avatar{
    width:80px;
    height:80px;
    border-radius:50%;
    background:linear-gradient(135deg,#2563eb,#1d4ed8);
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:28px;
    font-weight:900;
    color:white;
    margin:0 auto 16px;
    box-shadow:0 10px 28px rgba(37,99,235,.35);
    letter-spacing:.02em;
}
.profile-id-name{
    font-size:20px;
    font-weight:800;
    color:#0f172a;
    margin:0 0 4px;
}
.profile-id-email{
    font-size:13px;
    color:#64748b;
    font-weight:600;
    margin:0 0 14px;
    word-break:break-all;
}
.profile-id-since{
    font-size:12px;
    color:#94a3b8;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.06em;
}

/* ── Stat mini cards ────────────────────────────────── */
.profile-stats{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:12px;
}
.profile-stat{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:18px;
    padding:18px 16px;
    box-shadow:0 8px 20px rgba(15,23,42,.06);
    text-align:center;
}
.profile-stat-num{
    display:block;
    font-size:30px;
    font-weight:900;
    color:#0f172a;
    line-height:1;
}
.profile-stat-label{
    display:block;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.06em;
    color:#94a3b8;
    margin-top:6px;
}
.profile-stat.stat-blue  .profile-stat-num{ color:#2563eb; }
.profile-stat.stat-green .profile-stat-num{ color:#16a34a; }
.profile-stat.stat-amber .profile-stat-num{ color:#d97706; }

/* ── Alerts ─────────────────────────────────────────── */
.pf-alert{
    display:flex;
    flex-direction:column;
    gap:6px;
    padding:14px 16px;
    border-radius:14px;
    font-size:14px;
    font-weight:700;
    margin-bottom:20px;
}
.pf-alert.error{
    background:#fee2e2;
    border:1px solid #fecaca;
    color:#991b1b;
}
.pf-alert.success{
    background:#dcfce7;
    border:1px solid #bbf7d0;
    color:#166534;
}
.pf-alert-row{
    display:flex;
    align-items:center;
    gap:8px;
}
.pf-alert-row::before{
    content:"";
    flex-shrink:0;
    width:7px; height:7px;
    border-radius:50%;
}
.pf-alert.error  .pf-alert-row::before{ background:#ef4444; }
.pf-alert.success .pf-alert-row::before{ background:#22c55e; }

/* ── History section ────────────────────────────────── */
.history-section{ margin-bottom:32px; }
.history-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:16px;
}
.history-title{
    font-size:20px;
    font-weight:800;
    color:#0f172a;
    margin:0;
}
.history-count{
    font-size:13px;
    font-weight:800;
    color:#64748b;
    background:#f1f5f9;
    border:1px solid #e2e8f0;
    border-radius:999px;
    padding:5px 14px;
}

/* ── History table ──────────────────────────────────── */
.history-table-wrap{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:22px;
    overflow:hidden;
    box-shadow:0 14px 34px rgba(15,23,42,.08);
}
.history-table-scroll{ overflow-x:auto; }
.history-table{
    width:100%;
    border-collapse:collapse;
    min-width:780px;
}
.history-table thead{
    background:#0f172a;
}
.history-table th{
    padding:16px 16px;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.07em;
    color:rgba(255,255,255,.72);
    text-align:left;
    white-space:nowrap;
}
.history-table td{
    padding:16px;
    vertical-align:middle;
    border-bottom:1px solid #f1f5f9;
    font-size:14px;
    color:#334155;
}
.history-table tbody tr:last-child td{ border-bottom:none; }
.history-table tbody tr:hover{ background:#f8fafc; }
.history-car-thumb{
    width:68px;
    height:44px;
    object-fit:cover;
    border-radius:10px;
    border:1px solid #e2e8f0;
    display:block;
}
.history-car-name{
    font-weight:800;
    color:#0f172a;
    white-space:nowrap;
}
.history-car-agence{
    font-size:12px;
    color:#94a3b8;
    font-weight:600;
    margin-top:2px;
}
.history-empty{
    text-align:center;
    padding:56px 30px;
    color:#94a3b8;
    font-size:16px;
    font-weight:700;
}

@media(max-width:1024px){ .profile-layout{ grid-template-columns:1fr; } }
@media(max-width:700px){
    .pf-row{ grid-template-columns:1fr; }
    .profile-stats{ grid-template-columns:1fr 1fr; }
}
</style>

<div class="container admin-dashboard">

    <!-- Page header -->
    <div class="admin-page-header">
        <div>
            <span class="admin-kicker">Espace Client</span>
            <h1>Mon Profil</h1>
            <p>Gérez vos informations personnelles et consultez vos locations.</p>
        </div>
        <a href="dashboard.php" class="btn" style="background:#f1f5f9;color:#0f172a;box-shadow:none;">
            ← Tableau de bord
        </a>
    </div>

    <div class="profile-layout">

        <!-- ① Edit form -->
        <div class="profile-form-panel">

            <?php if ($success): ?>
            <div class="pf-alert success">
                <div class="pf-alert-row">Profil mis à jour avec succès.</div>
            </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
            <div class="pf-alert error">
                <?php foreach ($errors as $e): ?>
                <div class="pf-alert-row"><?= htmlspecialchars($e) ?></div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <!-- Personal info -->
                <p class="profile-section-title">Informations personnelles</p>

                <div class="pf-group">
                    <label for="nom">Nom complet</label>
                    <input type="text" id="nom" name="nom"
                           value="<?= htmlspecialchars($user['nom']) ?>" required>
                </div>

                <div class="pf-group">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" id="email" name="email"
                           value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>

                <!-- Password change -->
                <div class="pf-divider"></div>
                <p class="profile-section-title" style="border:none;padding:0;margin-bottom:18px;">
                    Changer le mot de passe
                </p>

                <div class="pf-row">
                    <div class="pf-group">
                        <label for="new_password">Nouveau mot de passe</label>
                        <input type="password" id="new_password" name="new_password"
                               placeholder="Min. 6 caractères">
                        <p class="pf-hint">Laisser vide pour conserver l'actuel.</p>
                    </div>
                    <div class="pf-group">
                        <label for="confirm_password">Confirmer</label>
                        <input type="password" id="confirm_password" name="confirm_password"
                               placeholder="Répéter le mot de passe">
                    </div>
                </div>

                <!-- Permis photo -->
                <div class="pf-divider"></div>
                <p class="profile-section-title" style="border:none;padding:0;margin-bottom:18px;">
                    Photo de permis de conduire
                </p>

                <?php if (!empty($user['permis_photo'])): ?>
                <img class="pf-permis-preview"
                     src="../uploads/permis/<?= htmlspecialchars($user['permis_photo']) ?>"
                     alt="Permis actuel">
                <p class="pf-hint" style="margin-bottom:14px;">Permis actuel — choisissez un fichier pour le remplacer.</p>
                <?php else: ?>
                <p class="pf-hint" style="margin-bottom:14px;">Aucun permis enregistré.</p>
                <?php endif; ?>

                <div class="pf-group">
                    <label for="permis">Nouveau permis (JPEG, PNG, WEBP)</label>
                    <input type="file" id="permis" name="permis" accept="image/*">
                </div>

                <button type="submit" name="save_profile" class="pf-save-btn">
                    Enregistrer les modifications
                </button>

            </form>
        </div>

        <!-- ② Sidebar: identity card + stats -->
        <div class="profile-sidebar">

            <div class="profile-id-card">
                <div class="profile-avatar"><?= htmlspecialchars($initials) ?></div>
                <p class="profile-id-name"><?= htmlspecialchars($user['nom']) ?></p>
                <p class="profile-id-email"><?= htmlspecialchars($user['email']) ?></p>
                <p class="profile-id-since">
                    Membre depuis
                    <?= date('M Y', strtotime($user['created_at'])) ?>
                </p>
            </div>

            <div class="profile-stats">
                <div class="profile-stat stat-blue">
                    <span class="profile-stat-num"><?= $statTotals ?></span>
                    <span class="profile-stat-label">Total</span>
                </div>
                <div class="profile-stat stat-green">
                    <span class="profile-stat-num"><?= $statAccepted ?></span>
                    <span class="profile-stat-label">Confirmées</span>
                </div>
                <div class="profile-stat stat-amber">
                    <span class="profile-stat-num"><?= $statPending ?></span>
                    <span class="profile-stat-label">En attente</span>
                </div>
                <div class="profile-stat stat-green">
                    <span class="profile-stat-num"><?= $statPaid ?></span>
                    <span class="profile-stat-label">Payées</span>
                </div>
            </div>

        </div>
    </div>

    <!-- ③ Reservation history -->
    <div class="history-section">
        <div class="history-header">
            <p class="history-title">Historique des réservations</p>
            <span class="history-count"><?= $statTotals ?> réservation<?= $statTotals > 1 ? 's' : '' ?></span>
        </div>

        <div class="history-table-wrap">
            <?php if (empty($history)): ?>
            <p class="history-empty">Aucune réservation pour le moment.</p>
            <?php else: ?>
            <div class="history-table-scroll">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>Véhicule</th>
                            <th>Agence</th>
                            <th>Dates</th>
                            <th>Durée</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Paiement</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($history as $r): ?>
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:12px;">
                                    <img class="history-car-thumb"
                                         src="<?= htmlspecialchars($r['image']) ?>"
                                         alt="voiture">
                                    <div>
                                        <div class="history-car-name">
                                            <?= htmlspecialchars($r['marque'] . ' ' . $r['modele']) ?>
                                        </div>
                                        <div class="history-car-agence">
                                            <?= number_format($r['prix_jour'], 2) ?> DT/jour
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td style="font-weight:700;">
                                <?= htmlspecialchars($r['agence_nom']) ?>
                            </td>
                            <td style="white-space:nowrap;">
                                <span style="font-weight:700;"><?= htmlspecialchars($r['date_debut']) ?></span>
                                <br>
                                <span style="color:#94a3b8;font-size:12px;">→ <?= htmlspecialchars($r['date_fin']) ?></span>
                            </td>
                            <td style="font-weight:800;text-align:center;">
                                <?= $r['_days'] ?>
                                <span style="font-size:12px;color:#94a3b8;font-weight:600;">
                                    jour<?= $r['_days'] > 1 ? 's' : '' ?>
                                </span>
                            </td>
                            <td style="font-weight:900;color:#0f172a;white-space:nowrap;">
                                <?= number_format($r['_total'], 2) ?> DT
                            </td>
                            <td>
                                <span class="badge-admin <?= $statutBadges[$r['statut']] ?? 'badge-cancelled' ?>">
                                    <?= $statutLabels[$r['statut']] ?? $r['statut'] ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge-admin <?= $r['paiement'] === 'paye' ? 'badge-paid' : 'badge-unpaid' ?>">
                                    <?= $r['paiement'] === 'paye' ? 'Payée' : 'Non payée' ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php include "../includes/footer.php"; ?>
