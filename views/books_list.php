
<?php
require_once __DIR__ . "/../validation/addBookValidation.php";
require_once __DIR__ . "/../Controller/bookController.php";
require_once __DIR__ . "/../Controller/deleteBookController.php";
require_once __DIR__ . "/../Controller/borrowController.php";
require_once __DIR__ . "/../Controller/returnBookController.php";
?>



<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Livres disponibles</h2>
</div>

<!-- Carte livre -->
 <?php foreach($books as $book): ?>
<div class="container mb-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($book["title"]) ?></h5>

                    <p class="card-text mb-1">
                        <strong>Auteur :</strong> <?php echo htmlspecialchars($book["author"]) ?>
                    </p>
                    <p class="card-text mb-1">
                        <strong>Année :</strong> <?php echo htmlspecialchars($book["year"]) ?>
                    </p>
                    <p class="card-text">
                        <strong>Status :</strong>
                        <span class="text-success fw-semibold">
                            <?php echo htmlspecialchars($book["status"]) ?>
                        </span>
                    </p>

                    <div class="d-flex gap-2 mt-3 flex-wrap">
                        <!-- Reader -->
                         <?php if($book["status"] === 'available'): ?>
                         <form method="POST">
                            <input type="hidden" name="borrow_id" value="<?= $book["id"] ?>">
                             <button type="submit" class="btn btn-primary">
                                 <i class="bi bi-book"></i> Emprunter
                             </button>
                         </form>
                         <?php else: ?>
                        <form method="POST">
                            <input type="hidden" name="return_id" value="<?= $book["id"] ?>">
                            <button type="submit" class="btn btn-secondary btn-lg">
                                <i class="bi bi-arrow-return-left"></i> Retourner le livre
                            </button>
                        </form>
                        <?php endif; ?>

                        <!-- Admin -->
                        <?php if(isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin"): ?>
                         <form action="/library/views/updateBook" method="POST">
                            <input type="hidden" name="update_id" value="<?= $book["id"] ?>">
                            <button type="submit" class="btn btn-warning text-white">
                                <i class="bi bi-pencil-square"></i> Modifier
                            </button>
                         </form>

                        <form method="POST">
                            <input type="hidden" name="id_book" value="<?= $book['id'] ?>">
                            <button type="submit" name="btn_delete" class="btn btn-danger">
                                <i class="bi bi-trash"></i> Supprimer
                            </button>
                        </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; ?>

<?php  if(isset($_SESSION["user_role"]) && $_SESSION["user_role"] === "admin"):?>

    <!-- Ajouter un livre (Admin) -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-4">
                            <i class="bi bi-plus-circle"></i> Ajouter un livre
                        </h5>
    
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Titre du livre</label>
                                <input type="text" name="title" class="form-control" placeholder="Titre" required>
                            </div>
    
                            <div class="mb-3">
                                <label class="form-label">Auteur</label>
                                <input type="text" name="author" class="form-control" placeholder="Auteur" required>
                            </div>
    
                            <div class="mb-3">
                                <label class="form-label">Année de publication</label>
                                <input type="number" name="year" class="form-control" placeholder="Année" required>
                            </div>
    
                            <button type="submit" name="add_book" class="btn btn-success w-100">
                                <i class="bi bi-check-circle"></i> Ajouter
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php  endif; ?>