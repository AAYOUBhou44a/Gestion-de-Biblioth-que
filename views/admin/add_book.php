<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Ajouter un nouveau livre</h4>
            </div>
            <div class="card-body">
                <form action="index.php?action=add-book" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Titre de l'ouvrage</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nom de l'auteur</label>
                        <input type="text" name="author" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Année de publication</label>
                            <input type="number" name="year" class="form-control" value="<?= date('Y') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Statut initial</label>
                            <select name="status" class="form-select">
                                <option value="available">Disponible</option>
                                <option value="borrowed">Déjà emprunté</option>
                            </select>
                        </div>
                    </div>
                    <div class="text-end">
                        <a href="index.php?page=admin-dashboard" class="btn btn-secondary me-2">Annuler</a>
                        <button type="submit" class="btn btn-primary">Enregistrer le livre</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>