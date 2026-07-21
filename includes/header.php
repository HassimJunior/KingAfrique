<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titrePage) ? nettoyer($titrePage) . ' - KingAfrique' : 'KingAfrique'; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css?v=<?php echo time(); ?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a href="index.php" class="navbar-brand fw-bold fs-4">King<span class="text-warning">Afrique</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav gap-lg-2">
                    <li class="nav-item">
                        <a href="index.php" class="nav-link"><i class="bi bi-house-door me-1"></i>Accueil</a>
                    </li>
                    <?php if (estConnecte()): ?>
                        <li class="nav-item">
                            <a href="ajouter_annonce.php" class="nav-link"><i class="bi bi-plus-circle me-1"></i>Publier une annonce</a>
                        </li>
                        <li class="nav-item">
                            <a href="mes_annonces.php" class="nav-link"><i class="bi bi-grid me-1"></i>Mes annonces</a>
                        </li>
                        <li class="nav-item">
                            <a href="deconnexion.php" class="nav-link"><i class="bi bi-box-arrow-right me-1"></i>Déconnexion (<?php echo nettoyer($_SESSION['nom_utilisateur']); ?>)</a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a href="connexion.php" class="nav-link"><i class="bi bi-box-arrow-in-right me-1"></i>Connexion</a>
                        </li>
                        <li class="nav-item">
                            <a href="inscription.php" class="btn btn-warning text-white ms-lg-2"><i class="bi bi-person-plus me-1"></i>Inscription</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <?php if (!empty($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message']['type'] === 'succes' ? 'success' : 'danger'; ?> alert-dismissible fade show" role="alert">
                <?php echo nettoyer($_SESSION['message']['texte']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
