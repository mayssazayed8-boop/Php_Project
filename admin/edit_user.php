<?php
include("../includes/role_guard.php");
requireRole("admin");

include("../includes/db.php");

$id = (int) ($_GET['id'] ?? 0);
$role = $_GET['role'] ?? 'client';
$allowedRoles = ['client', 'agence'];

if(!in_array($role, $allowedRoles)){
    header("Location: dashboard.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id AND role = '$role'");
$userToEdit = mysqli_fetch_assoc($result);

if(!$userToEdit){
    die("Utilisateur introuvable");
}

if(isset($_POST['save'])){
    $nom = mysqli_real_escape_string($conn, $_POST['nom']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $permis = $userToEdit['permis_photo'];

    if($role === 'client' && isset($_FILES['permis']) && $_FILES['permis']['error'] === UPLOAD_ERR_OK){
        $filename = basename($_FILES['permis']['name']);
        move_uploaded_file($_FILES['permis']['tmp_name'], "../uploads/permis/".$filename);
        $permis = $filename;
    }

    $permis = mysqli_real_escape_string($conn, $permis);

    if(!empty($password)){
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $hashedPassword = mysqli_real_escape_string($conn, $hashedPassword);

        mysqli_query($conn, "
            UPDATE users
            SET nom = '$nom', email = '$email', password = '$hashedPassword', permis_photo = '$permis'
            WHERE id = $id AND role = '$role'
        ");
    } else {
        mysqli_query($conn, "
            UPDATE users
            SET nom = '$nom', email = '$email', permis_photo = '$permis'
            WHERE id = $id AND role = '$role'
        ");
    }

    header("Location: ".($role === 'client' ? "clients.php" : "agences.php"));
    exit();
}

include("../includes/header.php");
?>

<?php include("admin_style.php"); ?>

<div class="container admin-edit">
    <form method="POST" enctype="multipart/form-data">
        <h2>Modifier <?= $role === 'client' ? 'client' : 'agence' ?></h2>
        <p class="admin-edit-subtitle">Mettez a jour les informations du compte selectionne.</p>

        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" value="<?= htmlspecialchars($userToEdit['nom']) ?>" required>
        </div>

        <div class="form-group">
            <label>Adresse mail</label>
            <input type="email" name="email" value="<?= htmlspecialchars($userToEdit['email']) ?>" required>
        </div>

        <div class="form-group">
            <label>Nouveau mot de passe</label>
            <input type="password" name="password" placeholder="Laisser vide pour garder l'ancien mot de passe">
        </div>

        <?php if($role === 'client'): ?>
            <div class="form-group">
                <label>Permis actuel</label>
                <?php if(!empty($userToEdit['permis_photo'])): ?>
                    <img class="licence-preview" src="../uploads/permis/<?= htmlspecialchars($userToEdit['permis_photo']) ?>" alt="Permis">
                <?php else: ?>
                    <p>Aucun permis</p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Changer le permis</label>
                <input type="file" name="permis">
            </div>
        <?php endif; ?>

        <div class="admin-edit-actions">
            <button type="submit" name="save" class="btn btn-primary">Save changes</button>
            <a class="btn btn-danger" href="<?= $role === 'client' ? 'clients.php' : 'agences.php' ?>">Annuler</a>
        </div>
    </form>
</div>

<?php include("../includes/footer.php"); ?>
