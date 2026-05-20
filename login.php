<?php

session_start();
include "includes/db.php";

$error = "";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn, $sql);
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password, $user['password'])){

        $_SESSION['user'] = $user;

        if($user['role'] == "client"){
            header("Location: client/dashboard.php");
            exit();
        }

        if($user['role'] == "agence"){
            header("Location: agence/dashboard.php");
            exit();
        }

        if($user['role'] == "admin"){
            header("Location: admin/dashboard.php");
            exit();
        }

    } else {
        $error = "Email ou mot de passe incorrect";
    }
}

?>

<?php include "includes/header.php"; ?>

<div class="auth-bg"></div>
<div class="auth-bg-overlay"></div>

<div class="auth-container">
    <form method="POST" class="auth-form">

        <div class="auth-logo">Car Rental</div>

        <h2>Connexion</h2>
        <p class="auth-subtitle">Accédez à votre espace personnel</p>

        <?php if($error != ""): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <div class="form-group">
            <label for="email">Adresse email</label>
            <input type="email" id="email" name="email" placeholder="vous@exemple.com" required>
        </div>

        <div class="form-group">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
        </div>

        <button type="submit" name="login" class="btn btn-full">Connexion</button>

        <p class="auth-link">Pas encore de compte ? <a href="register.php">S'inscrire</a></p>

    </form>
</div>

<?php include "includes/footer.php"; ?>
