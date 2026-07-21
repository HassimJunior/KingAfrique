<?php
require_once 'includes/functions.php';

$categories = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);

$recherche = isset($_GET['recherche']) ? trim($_GET['recherche']) : '';
$idCategorie = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;

$parPage = 9;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$decalage = ($page - 1) * $parPage;

$conditions = "WHERE 1=1";
$params = [];

if ($recherche !== '') {
    $conditions .= " AND (annonces.titre LIKE ? OR annonces.description LIKE ?)";
    $params[] = "%$recherche%";
    $params[] = "%$recherche%";
}

if ($idCategorie > 0) {
    $conditions .= " AND annonces.id_categorie = ?";
    $params[] = $idCategorie;
}

$stmtCompte = $pdo->prepare("SELECT COUNT(*) FROM annonces $conditions");
$stmtCompte->execute($params);
$totalAnnonces = (int)$stmtCompte->fetchColumn();
$totalPages = max(1, (int)ceil($totalAnnonces / $parPage));

$sql = "SELECT annonces.*, categories.nom AS nom_categorie,
               (SELECT nom_fichier FROM images_annonces WHERE id_annonce = annonces.id ORDER BY ordre ASC LIMIT 1) AS vignette
        FROM annonces
        JOIN categories ON annonces.id_categorie = categories.id
        $conditions
        ORDER BY annonces.date_publication DESC
        LIMIT $parPage OFFSET $decalage";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$annonces = $stmt->fetchAll(PDO::FETCH_ASSOC);

function urlPage($numeroPage, $recherche, $idCategorie) {
    $params = ['page' => $numeroPage];
    if ($recherche !== '') $params['recherche'] = $recherche;
    if ($idCategorie > 0) $params['categorie'] = $idCategorie;
    return 'index.php?' . http_build_query($params);
}

$titrePage = "Accueil";
include 'includes/header.php';
?>

<h1 class="fw-bold mb-4">Toutes les annonces</h1>

<form method="GET" action="index.php" class="row g-2 mb-4">
    <div class="col-md-7">
        <input type="text" name="recherche" class="form-control" placeholder="Rechercher une annonce..." value="<?php echo nettoyer($recherche); ?>">
    </div>
    <div class="col-md-3">
        <select name="categorie" class="form-select">
            <option value="0">Toutes les catégories</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat['id']; ?>" <?php echo $idCategorie === (int)$cat['id'] ? 'selected' : ''; ?>>
                    <?php echo nettoyer($cat['nom']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-2 d-grid">
        <button type="submit" class="btn btn-warning text-white"><i class="bi bi-search me-1"></i>Filtrer</button>
    </div>
</form>

<div class="row g-4">
    <?php if (empty($annonces)): ?>
        <p class="text-muted">Aucune annonce trouvée.</p>
    <?php else: ?>
        <?php foreach ($annonces as $annonce): ?>
            <div class="col-sm-6 col-lg-4">
                <a href="annonce.php?id=<?php echo $annonce['id']; ?>" class="card h-100 text-decoration-none text-dark shadow-sm border-0">
                    <?php if (!empty($annonce['vignette'])): ?>
                        <img src="assets/uploads/<?php echo nettoyer($annonce['vignette']); ?>" class="card-img-top" style="height:180px; object-fit:cover;" alt="<?php echo nettoyer($annonce['titre']); ?>">
                    <?php else: ?>
                        <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height:180px;">Pas d'image</div>
                    <?php endif; ?>
                    <div class="card-body">
                        <h3 class="h6 fw-semibold mb-1"><?php echo nettoyer($annonce['titre']); ?></h3>
                        <p class="fw-bold text-warning mb-1"><?php echo number_format($annonce['prix'], 0, ',', ' '); ?> FCFA</p>
                        <span class="badge bg-light text-dark border mb-1"><?php echo nettoyer($annonce['nom_categorie']); ?></span>
                        <?php if (!empty($annonce['ville'])): ?>
                            <p class="text-muted small mb-0"><i class="bi bi-geo-alt"></i> <?php echo nettoyer($annonce['ville']); ?></p>
                        <?php endif; ?>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php if ($totalPages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center">
            <?php if ($page > 1): ?>
                <li class="page-item"><a class="page-link" href="<?php echo urlPage($page - 1, $recherche, $idCategorie); ?>">&laquo;</a></li>
            <?php endif; ?>
            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                <li class="page-item <?php echo $p === $page ? 'active' : ''; ?>">
                    <a class="page-link" href="<?php echo urlPage($p, $recherche, $idCategorie); ?>"><?php echo $p; ?></a>
                </li>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <li class="page-item"><a class="page-link" href="<?php echo urlPage($page + 1, $recherche, $idCategorie); ?>">&raquo;</a></li>
            <?php endif; ?>
        </ul>
    </nav>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
