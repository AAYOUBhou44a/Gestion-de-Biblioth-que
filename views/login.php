<?php
require_once __DIR__ . "/../validation/loginValidation.php";
?>

<h6 class="text-red-500 text-sm"><?php echo $erreur["erreurDB"] ?? ""; ?></h6>
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Connexion</h3>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Adresse Email</label>
                        <input type="email" name="email" class="form-control" required>
                        <h6 class="text-red-500 text-[10px]"><?php echo $erreur["erreurEmail"] ?? "" ?></h6>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control" required>
                        <h6 class="text-red-500 text-[10px]"><?php echo $erreur["erreurPassword"] ?? "" ?></h6>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">Entrer</button>
                </form>
            </div>
        </div>
    </div>
</div>