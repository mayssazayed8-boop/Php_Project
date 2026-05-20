<?php

include "includes/db.php";

if(isset($_POST['register'])){

    $nom      = $_POST['nom'];
    $email    = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    $permis = "";

    if($role == "client"){

        $filename = $_FILES['permis']['name'];
        $tmp      = $_FILES['permis']['tmp_name'];

        move_uploaded_file($tmp, "uploads/permis/" . $filename);

        $permis = $filename;
    }

    $sql = "INSERT INTO users(nom,email,password,role,permis_photo)
            VALUES('$nom','$email','$password','$role','$permis')";

    mysqli_query($conn, $sql);

    header("Location: login.php");
}

?>

<?php include "includes/header.php"; ?>

<div class="auth-bg"></div>
<div class="auth-bg-overlay"></div>

<div class="auth-container">
    <form method="POST" enctype="multipart/form-data" class="auth-form">

        <div class="auth-logo">Car Rental</div>

        <h2>Inscription</h2>
        <p class="auth-subtitle">Créez votre compte gratuitement</p>

        <div class="form-group">
            <label for="nom">Nom complet</label>
            <input type="text" id="nom" name="nom" placeholder="Jean Dupont" required>
        </div>

        <div class="form-group">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" placeholder="vous@exemple.com" required>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>

        <div class="form-group">
            <label for="role">Vous êtes</label>
            <select name="role" id="role">
                <option value="client">Client</option>
                <option value="agence">Agence</option>
            </select>
        </div>

        <div class="form-group" id="permis-group">
            <label for="permis">Photo du permis de conduire</label>
            <input type="file" id="permis" name="permis" accept="image/*">
        </div>

        <button type="submit" name="register" class="btn btn-full">S'inscrire</button>

        <p class="auth-link">Déjà un compte ? <a href="login.php">Se connecter</a></p>

    </form>
</div>

<?php include "includes/footer.php"; ?>
