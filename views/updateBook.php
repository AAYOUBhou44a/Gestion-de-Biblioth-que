    <!-- Modifier un livre (Admin) -->
     <?php require_once __DIR__ . "/../Controller/updateBookController.php" ?>
     <?php if(isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin" && isset($_POST["update_id"])):?>
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="bi bi-pencil-square"></i> Modifier le livre
                        </h5>
    
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Titre</label>
                                <input type="text" name="title" class="form-control" required>
                            </div>
    
                            <div class="mb-3">
                                <label class="form-label">Auteur</label>
                                <input type="text" name="author" class="form-control" required>
                            </div>
    
                            <div class="mb-3">
                                <label class="form-label">Année</label>
                                <input type="number" name="year" class="form-control" required>
                            </div>
    
                            <div class="d-flex gap-2">
                                <input type="hidden" name="update" value="true">
                                <input type="hidden" name="update_id" value="<?= $_POST["update_id"] ?>">
                                <button type="submit" class="btn btn-warning text-white">
                                    <i class="bi bi-check-circle"></i> Enregistrer
                                </button>
                                <button type="button" class="btn btn-secondary">
                                    Annuler
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>