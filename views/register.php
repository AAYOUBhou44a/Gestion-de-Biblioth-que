<?php
require_once __DIR__ . "/../validation/registerValidation.php";
?>

<h6 class="text-red-500"><?php echo $erreur["erreurDB"] ?? "" ?></h6>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Créer un compte</h3>
                <form action="register.php" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Prénom</label>
                            <input type="text" name="firstName" class="form-control" required>
                            <h6 class="text-red-500 text-[10px] "><?php echo $erreur["erreurFirstName"] ?? "" ?></h6>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nom</label>
                            <input type="text" name="lastName" class="form-control" required>
                            <h6 class="text-red-500 text-[10px]"><?php echo $erreur["erreurLastName"] ?? "" ?></h6>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                        <h6 class="text-red-500 text-[10px]"><?php echo $erreur["erreurEmail"] ?? "" ?></h6>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                        <h6 class="text-red-500 text-[10px]"><?php echo $erreur["erreurPassword"] ?? "" ?></h6>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2">S'inscrire</button>
                </form>
                <div class="text-center mt-3">
                    <small>Déjà membre ? <a href="views/login.php">Se connecter</a></small>
                </div>
            </div>
        </div>
    </div>
</div>