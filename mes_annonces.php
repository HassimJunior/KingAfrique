<?php
require_once 'includes/functions.php';
requiereConnexion();

$stmt = $pdo->prepare("SELECT annonces.*, categories.nom AS nom_categorie,
                              (SELECT nom_fichier FROM images_annonces WHERE id_annonce = annonces.id ORDER BY ordre ASC LIMIT 1) AS vignette
                       FROM annonces
                       JOIN categories ON annonces.id_categorie = categories.id
                       WHERE annonces.id_utilisateur = ?
                       ORDER BY annonces.date_publication DESC");
$stmt->execute([$_SESSION['id_utilisateur']]);
$annonces = $stmt->fetchAll(PDO::FETCH_ASSOC);

$titrePage = "Mes annonces";
include 'includes/header.php';
?>

<h1 class="fw-bold mb-4">Mes annonces</h1>

<div class="row g-4">
    <?php if (empty($annonces)): ?>
        <p class="text-muted">Vous n'avez publié aucune annonce pour le moment. <a href="ajouter_annonce.php" class="text-warning fw-semibold">Publier une annonce</a></p>
    <?php else: ?>
        <?php foreach ($annonces as $annonce): ?>
            <div class="col-sm-6 col-lg-4">
                <div class="card h-100 shadow-sm border-0">
                    <a href="annonce.php?id=<?php echo $annonce['id']; ?>" class="text-decoration-none text-dark">
                        <?php if (!empty($annonce['vignette'])): ?>
                            <img src="assets/uploads/<?php echo nettoyer($annonce['vignette']); ?>" class="card-img-top" style="height:180px; object-fit:cover;" alt="<?php echo nettoyer($annonce['titre']); ?>">
                        <?php else: ?>
                            <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height:180px;">Pas d'image</div>
                        <?php endif; ?>
                        <div class="card-body pb-0">
                            <h3 class="h6 fw-semibold mb-1"><?php echo nettoyer($annonce['titre']); ?></h3>
                            <p class="fw-bold text-warning mb-1"><?php echo number_format($annonce['prix'], 0, ',', ' '); ?> FCFA</p>
                            <span class="badge bg-light text-dark border"><?php echo nettoyer($annonce['nom_categorie']); ?></span>
                        </div>
                    </a>
                    <div class="card-body pt-2 d-flex gap-2">
                        <a href="modifier_annonce.php?id=<?php echo $annonce['id']; ?>" class="btn btn-outline-secondary btn-sm flex-fill"><i class="bi bi-pencil me-1"></i>Modifier</a>
                        <a href="supprimer_annonce.php?id=<?php echo $annonce['id']; ?>" class="btn btn-outline-danger btn-sm flex-fill" onclick="return confirm('Supprimer cette annonce ?');"><i class="bi bi-trash me-1"></i>Supprimer</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
