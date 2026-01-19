<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Library Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/library/views/home"><i class="bi bi-book-half me-2"></i>BiblioTech</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="/library/views/books_list">Catalogue</a></li>
                <?php if(isset($_SESSION["user_role"]) && $_SESSION["user_role"] === 'reader'): ?>
                    <li class="nav-item"><a class="nav-link" href="/library/views/my_borrows">Mes Emprunts</a></li>
                <?php endif; ?>

                <?php if(isset($_SESSION["user_role"]) && $_SESSION["user_role"] === 'admin'): ?>
                    <!-- <li class="nav-item"><a class="nav-link text-warning" href="/library/views/admin/dashboard">Dashboard Admin</a></li> -->
                <?php endif; ?>
            </ul>
            <div class="d-flex align-items-center">
                <?php if(!isset($_SESSION["user_role"])): ?>
                    <a href="/library/views/login" class="btn btn-outline-light me-2">Connexion</a>
                    <a href="/library/views/register" class="btn btn-primary">S'inscrire</a>
                <?php else: ?>
                    <span class="text-white me-3">Bonjour, <?=  $_SESSION["user_firstName"] ?></span>
                    <a href="/library/views/logout" class="btn btn-danger btn-sm">Déconnexion</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>