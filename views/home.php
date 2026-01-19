<div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
    <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold text-primary">Bienvenue <?php echo $_SESSION["user_firstName"] ?? "***" ?> à BiblioTech</h1>
        <p class="col-md-8 fs-4">Gérez vos lectures, empruntez vos livres préférés et explorez notre catalogue en quelques clics.</p>
        <hr class="my-4">
        <?php if(!isset($_SESSION['user'])): ?>
            <p>Prêt à commencer l'aventure ?</p>
            <a href="/library/views/register" class="btn btn-primary btn-lg">Créer un compte lecteur</a>
            <a href="/library/views/login" class="btn btn-outline-secondary btn-lg">Se connecter</a>
        <?php else: ?>
            <p>Heureux de vous revoir, <?= $_SESSION['user_firstName'] ?> !</p>
            <a href="/library/views/books_list" class="btn btn-primary btn-lg">Voir le catalogue</a>
        <?php endif; ?>
    </div>
</div>