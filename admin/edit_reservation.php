<?php
include("../includes/role_guard.php");
requireRole("admin");

include("../includes/db.php");

$id = (int) ($_GET['id'] ?? 0);

$result = mysqli_query($conn, "
    SELECT
        r.*,
        client.nom AS client_nom,
        c.marque,
        c.modele
    FROM reservations r
    INNER JOIN users client ON r.client_id = client.id
    INNER JOIN cars c ON r.car_id = c.id
    WHERE r.id = $id
");

$reservation = mysqli_fetch_assoc($result);

if(!$reservation){
    die("Reservation introuvable");
}

if(isset($_POST['save'])){
    $date_debut = mysqli_real_escape_string($conn, $_POST['date_debut']);
    $date_fin = mysqli_real_escape_string($conn, $_POST['date_fin']);
    $statut = mysqli_real_escape_string($conn, $_POST['statut']);
    $paiement = mysqli_real_escape_string($conn, $_POST['paiement']);

    mysqli_query($conn, "
        UPDATE reservations
        SET date_debut = '$date_debut',
            date_fin = '$date_fin',
            statut = '$statut',
            paiement = '$paiement'
        WHERE id = $id
    ");

    header("Location: reservations.php");
    exit();
}

include("../includes/header.php");
?>

<?php include("admin_style.php"); ?>

<div class="container admin-edit">
    <form method="POST">
        <h2>Modifier reservation</h2>
        <p class="admin-edit-subtitle">Ajustez les dates, le statut et le paiement.</p>

        <p><strong>Client:</strong> <?= htmlspecialchars($reservation['client_nom']) ?></p>
        <p><strong>Voiture:</strong> <?= htmlspecialchars($reservation['marque']." ".$reservation['modele']) ?></p>

        <br>

        <div class="form-group">
            <label>Date debut</label>
            <input type="date" name="date_debut" value="<?= htmlspecialchars($reservation['date_debut']) ?>" required>
        </div>

        <div class="form-group">
            <label>Date fin</label>
            <input type="date" name="date_fin" value="<?= htmlspecialchars($reservation['date_fin']) ?>" required>
        </div>

        <div class="form-group">
            <label>Statut</label>
            <select name="statut" required>
                <option value="en_attente" <?= $reservation['statut'] === 'en_attente' ? 'selected' : '' ?>>En attente</option>
                <option value="acceptee" <?= $reservation['statut'] === 'acceptee' ? 'selected' : '' ?>>Acceptee</option>
                <option value="refusee" <?= $reservation['statut'] === 'refusee' ? 'selected' : '' ?>>Refusee</option>
                <option value="annulee" <?= $reservation['statut'] === 'annulee' ? 'selected' : '' ?>>Annulee</option>
            </select>
        </div>

        <div class="form-group">
            <label>Paiement</label>
            <select name="paiement" required>
                <option value="non_paye" <?= $reservation['paiement'] === 'non_paye' ? 'selected' : '' ?>>Non paye</option>
                <option value="paye" <?= $reservation['paiement'] === 'paye' ? 'selected' : '' ?>>Paye</option>
            </select>
        </div>

        <div class="admin-edit-actions">
            <button type="submit" name="save" class="btn btn-primary">Save changes</button>
            <a class="btn btn-danger" href="reservations.php">Annuler</a>
        </div>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
