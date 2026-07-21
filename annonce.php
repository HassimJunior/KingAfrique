<?php
require_once 'includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT annonces.*, categories.nom AS nom_categorie, utilisateurs.nom AS nom_vendeur, utilisateurs.telephone
                       FROM annonces
                       JOIN categories ON annonces.id_categorie = categories.id
                       JOIN utilisateurs ON annonces.id_utilisateur = utilisateurs.id
                       WHERE annonces.id = ?");
$stmt->execute([$id]);
$annonce = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$annonce) {
    $_SESSION['message'] = ['type' => 'erreur', 'texte' => "Cette annonce n'existe pas."];
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM images_annonces WHERE id_annonce = ? ORDER BY ordre ASC");
$stmt->execute([$id]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

$estProprietaire = estConnecte() && $_SESSION['id_utilisateur'] == $annonce['id_utilisateur'];

$titrePage = $annonce['titre'];
include 'includes/header.php';
?>

<div class="row g-4">
    <div class="col-md-6">
        <?php if (!empty($images)): ?>
            <img src="assets/uploads/<?php echo nettoyer($images[0]['nom_fichier']); ?>"
                 alt="<?php echo nettoyer($annonce['titre']); ?>"
                 class="img-fluid rounded shadow-sm"
                 style="cursor:pointer; width:100%; height:400px; object-fit:cover;"
                 <?php if (count($images) > 1): ?>data-bs-toggle="modal" data-bs-target="#modaleGalerie"<?php endif; ?>>
            <?php if (count($images) > 1): ?>
                <p class="text-muted small mt-2 text-center"><i class="bi bi-camera"></i> Cliquez sur l'image pour voir les <?php echo count($images); ?> photos</p>
            <?php endif; ?>
        <?php else: ?>
            <div class="bg-light d-flex align-items-center justify-content-center text-muted rounded" style="height:400px;">Pas d'image</div>
        <?php endif; ?>
    </div>

    <div class="col-md-6">
        <h1 class="fw-bold"><?php echo nettoyer($annonce['titre']); ?></h1>
        <p class="fs-3 fw-bold text-warning mb-2"><?php echo number_format($annonce['prix'], 0, ',', ' '); ?> FCFA</p>
        <span class="badge bg-light text-dark border mb-2"><?php echo nettoyer($annonce['nom_categorie']); ?></span>

        <?php if (!empty($annonce['ville'])): ?>
            <p class="mb-1"><i class="bi bi-geo-alt text-warning"></i> <strong>Ville :</strong> <?php echo nettoyer($annonce['ville']); ?></p>
        <?php endif; ?>

        <p class="mb-1 mt-3"><strong>Description :</strong></p>
        <p><?php echo nl2br(nettoyer($annonce['description'])); ?></p>

        <hr>

        <p class="mb-2"><i class="bi bi-person-circle"></i> <strong>Vendeur :</strong> <?php echo nettoyer($annonce['nom_vendeur']); ?></p>

        <?php if (!empty($annonce['telephone'])): ?>
            <div class="d-flex flex-wrap gap-2 my-3">
                <a href="<?php echo lienWhatsApp($annonce['telephone'], $annonce['titre']); ?>" target="_blank" class="btn btn-success">
                    <i class="bi bi-whatsapp me-1"></i>WhatsApp
                </a>
                <a href="<?php echo lienAppel($annonce['telephone']); ?>" class="btn btn-primary">
                    <i class="bi bi-telephone-fill me-1"></i>Appeler
                </a>
                <a href="<?php echo lienSMS($annonce['telephone'], $annonce['titre']); ?>" class="btn btn-secondary">
                    <i class="bi bi-chat-dots-fill me-1"></i>SMS
                </a>
            </div>
        <?php endif; ?>

        <p class="text-muted small">Publiée le <?php echo date('d/m/Y', strtotime($annonce['date_publication'])); ?></p>

        <?php if ($estProprietaire): ?>
            <div class="d-flex gap-2 mt-3">
                <a href="modifier_annonce.php?id=<?php echo $annonce['id']; ?>" class="btn btn-outline-secondary"><i class="bi bi-pencil me-1"></i>Modifier</a>
                <a href="supprimer_annonce.php?id=<?php echo $annonce['id']; ?>" class="btn btn-outline-danger" onclick="return confirm('Supprimer cette annonce ?');"><i class="bi bi-trash me-1"></i>Supprimer</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (count($images) > 1): ?>
<div class="modal fade" id="modaleGalerie" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
            <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="imageGalerieActuelle" src="" alt="Photo de l'annonce" class="img-fluid rounded mb-3" style="max-height:60vh;">
                <div class="d-flex justify-content-center gap-2">
                    <?php foreach ($images as $index => $img): ?>
                        <img src="assets/uploads/<?php echo nettoyer($img['nom_fichier']); ?>"
                             class="rounded"
                             style="width:70px; height:70px; object-fit:cover; cursor:pointer; opacity:0.7;"
                             onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.7"
                             onclick="afficherImage(<?php echo $index; ?>)">
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const imagesAnnonce = [
        <?php foreach ($images as $img): ?>
            "assets/uploads/<?php echo addslashes(nettoyer($img['nom_fichier'])); ?>",
        <?php endforeach; ?>
    ];

    function afficherImage(index) {
        document.getElementById('imageGalerieActuelle').src = imagesAnnonce[index];
    }

    document.getElementById('modaleGalerie').addEventListener('show.bs.modal', function () {
        afficherImage(0);
    });
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
