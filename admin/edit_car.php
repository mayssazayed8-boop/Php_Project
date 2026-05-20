<?php
include("../includes/role_guard.php");
requireRole("admin");

include("../includes/db.php");

$id = (int) ($_GET['id'] ?? 0);

$carResult = mysqli_query($conn, "SELECT * FROM cars WHERE id = $id");
$car = mysqli_fetch_assoc($carResult);

if(!$car){
    die("Voiture introuvable");
}

$agences = mysqli_query($conn, "SELECT id, nom FROM users WHERE role='agence' ORDER BY nom ASC");

if(isset($_POST['save'])){
    $agence_id = (int) $_POST['agence_id'];
    $marque = mysqli_real_escape_string($conn, $_POST['marque']);
    $modele = mysqli_real_escape_string($conn, $_POST['modele']);
    $prix = mysqli_real_escape_string($conn, $_POST['prix_jour']);
    $image = mysqli_real_escape_string($conn, $_POST['image']);
    $disponible = (int) $_POST['disponible'];

    mysqli_query($conn, "
        UPDATE cars
        SET agence_id = $agence_id,
            marque = '$marque',
            modele = '$modele',
            prix_jour = '$prix',
            image = '$image',
            disponible = $disponible
        WHERE id = $id
    ");

    header("Location: cars.php");
    exit();
}

include("../includes/header.php");
include("admin_style.php");
?>

<div class="container admin-edit">
    <form method="POST">
        <h2>Modifier voiture</h2>
        <p class="admin-edit-subtitle">Mettez a jour les informations de la voiture selectionnee.</p>

        <div class="form-group">
            <label>Agence</label>
            <select name="agence_id" required>
                <?php while($agence = mysqli_fetch_assoc($agences)): ?>
                    <option value="<?= $agence['id'] ?>" <?= $car['agence_id'] == $agence['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($agence['nom']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Marque</label>
            <input type="text" name="marque" value="<?= htmlspecialchars($car['marque']) ?>" required>
        </div>

        <div class="form-group">
            <label>Modele</label>
            <input type="text" name="modele" value="<?= htmlspecialchars($car['modele']) ?>" required>
        </div>

        <div class="form-group">
            <label>Prix par jour</label>
            <input type="number" step="0.01" name="prix_jour" value="<?= htmlspecialchars($car['prix_jour']) ?>" required>
        </div>

        <div class="form-group">
            <label>Image URL</label>
            <input type="url" name="image" value="<?= htmlspecialchars($car['image']) ?>" required>
        </div>

        <div class="form-group">
            <label>Apercu image</label>
            <img class="licence-preview" src="<?= htmlspecialchars($car['image']) ?>" alt="Voiture">
        </div>

        <div class="form-group">
            <label>Disponibilite</label>
            <select name="disponible" required>
                <option value="1" <?= $car['disponible'] == 1 ? 'selected' : '' ?>>Disponible</option>
                <option value="0" <?= $car['disponible'] == 0 ? 'selected' : '' ?>>Non disponible</option>
            </select>
        </div>

        <div class="admin-edit-actions">
            <button type="submit" name="save" class="btn btn-primary">Save changes</button>
            <a class="btn btn-danger" href="cars.php">Annuler</a>
        </div>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
