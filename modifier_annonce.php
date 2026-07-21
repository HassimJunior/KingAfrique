<?php
require_once 'includes/functions.php';
requiereConnexion();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM annonces WHERE id = ?");
$stmt->execute([$id]);
$annonce = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$annonce || $annonce['id_utilisateur'] != $_SESSION['id_utilisateur']) {
    $_SESSION['message'] = ['type' => 'erreur', 'texte' => "Vous n'avez pas accès à cette annonce."];
    header('Location: index.php');
    exit;
}


$stmt = $pdo->prepare("SELECT * FROM images_annonces WHERE id_annonce = ? ORDER BY ordre ASC");
$stmt->execute([$id]);
$imagesActuelles = $stmt->fetchAll(PDO::FETCH_ASSOC);

$imagesParOrdre = [1 => null, 2 => null, 3 => null];
foreach ($imagesActuelles as $img) {
    $imagesParOrdre[$img['ordre']] = $img;
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY nom")->fetchAll(PDO::FETCH_ASSOC);
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $prix = trim($_POST['prix']);
    $ville = trim($_POST['ville']);
    $idCategorie = (int)$_POST['id_categorie'];

    if (empty($titre) || empty($description) || empty($prix) || $idCategorie <= 0) {
        $erreurs[] = "Merci de remplir tous les champs obligatoires.";
    }
    if (!is_numeric($prix) || $prix < 0) {
        $erreurs[] = "Le prix doit être un nombre valide.";
    }

    if (empty($erreurs)) {
        $stmt = $pdo->prepare("UPDATE annonces SET titre = ?, description = ?, prix = ?, ville = ?, id_categorie = ? WHERE id = ?");
        $stmt->execute([$titre, $description, $prix, $ville, $idCategorie, $id]);

     
        for ($ordre = 1; $ordre <= 3; $ordre++) {
            $champ = 'image' . $ordre;
            if (!empty($_FILES[$champ]['name'])) {
                $nouveauNom = uploaderImage($_FILES[$champ], $erreurs);
                if ($nouveauNom !== null) {
                    
                    if ($imagesParOrdre[$ordre] !== null) {
                        $ancienChemin = __DIR__ . '/assets/uploads/' . $imagesParOrdre[$ordre]['nom_fichier'];
                        if (file_exists($ancienChemin)) {
                            unlink($ancienChemin);
                        }
                        $stmtMaj = $pdo->prepare("UPDATE images_annonces SET nom_fichier = ? WHERE id = ?");
                        $stmtMaj->execute([$nouveauNom, $imagesParOrdre[$ordre]['id']]);
                    } else {
                        $stmtIns = $pdo->prepare("INSERT INTO images_annonces (id_annonce, nom_fichier, ordre) VALUES (?, ?, ?)");
                        $stmtIns->execute([$id, $nouveauNom, $ordre]);
                    }
                }
            }
        }

        if (empty($erreurs)) {
            $_SESSION['message'] = ['type' => 'succes', 'texte' => 'Annonce modifiée avec succès !'];
            header('Location: annonce.php?id=' . $id);
            exit;
        }
    }
} else {
   
    $titre = $annonce['titre'];
    $description = $annonce['description'];
    $prix = $annonce['prix'];
    $ville = $annonce['ville'];
    $idCategorie = $annonce['id_categorie'];
}

$titrePage = "Modifier l'annonce";
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0 p-4">
            <h1 class="h3 fw-bold mb-4 text-center">Modifier l'annonce</h1>

            <?php foreach ($erreurs as $erreur): ?>
                <div class="alert alert-danger"><?php echo nettoyer($erreur); ?></div>
            <?php endforeach; ?>

            <form method="POST" action="modifier_annonce.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="titre" class="form-label fw-semibold">Titre *</label>
                    <input type="text" id="titre" name="titre" class="form-control" value="<?php echo nettoyer($titre); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="id_categorie" class="form-label fw-semibold">Catégorie *</label>
                    <select id="id_categorie" name="id_categorie" class="form-select" required>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" <?php echo $idCategorie == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo nettoyer($cat['nom']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="prix" class="form-label fw-semibold">Prix (FCFA) *</label>
                    <input type="number" step="0.01" id="prix" name="prix" class="form-control" value="<?php echo nettoyer($prix); ?>" required>
                </div>

                <div class="mb-3">
                    <label for="ville" class="form-label fw-semibold">Ville</label>
                    <input type="text" id="ville" name="ville" class="form-control" value="<?php echo nettoyer($ville); ?>">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Description *</label>
                    <textarea id="description" name="description" class="form-control" rows="5" required><?php echo nettoyer($description); ?></textarea>
                </div>

                <?php for ($ordre = 1; $ordre <= 3; $ordre++): ?>
                    <div class="mb-3">
                        <?php if ($imagesParOrdre[$ordre] !== null): ?>
                            <p class="mb-1 small text-muted">Image <?php echo $ordre; ?> actuelle :</p>
                            <img src="assets/uploads/<?php echo nettoyer($imagesParOrdre[$ordre]['nom_fichier']); ?>" alt="Image <?php echo $ordre; ?>" class="rounded mb-2" style="max-width:150px;">
                        <?php endif; ?>
                        <label for="image<?php echo $ordre; ?>" class="form-label fw-semibold d-block">
                            <?php echo $imagesParOrdre[$ordre] !== null ? "Remplacer l'image $ordre (optionnel)" : "Ajouter une image $ordre (optionnel)"; ?>
                        </label>
                        <input type="file" id="image<?php echo $ordre; ?>" name="image<?php echo $ordre; ?>" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    </div>
                <?php endfor; ?>

                <button type="submit" class="btn btn-warning text-white w-100 fw-semibold mt-2">Enregistrer les modifications</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
