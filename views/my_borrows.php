<?php require_once __DIR__ . "/../Controller/borrows.php" ?>
<h2 class="mb-4">Mes lectures en cours</h2>
<?php foreach($borrows as $borrow): ?>
<div class="card shadow-sm border-0 mb-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th><?= $borrow["title"] ?></th>
                    <th>Date d'emprunt</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="fw-bold"><?= $borrow["year"] ?></div>
                        <div class="small text-muted"><?= $borrow["author"] ?></div>
                    </td>
                    <td><?=  date("d/m/Y", strtotime($borrow["borrowDate"]))  ?></td>
                    <td>
                        <button class="btn btn-outline-danger btn-sm">Rendre le livre</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php endforeach; ?>