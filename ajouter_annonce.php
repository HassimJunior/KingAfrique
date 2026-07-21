<?php
require_once 'includes/functions.php';
requiereConnexion();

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
    if (empty($_FILES['image1']['name'])) {
        $erreurs[] = "L'image principale est obligatoire.";
    }


    $nomsImages = [];
    if (empty($erreurs)) {
        $nomsImages[] = uploaderImage($_FILES['image1'], $erreurs);
        $nomsImages[] = uploaderImage($_FILES['image2'], $erreurs);
        $nomsImages[] = uploaderImage($_FILES['image3'], $erreurs);
    }

    if (empty($erreurs)) {
        $stmt = $pdo->prepare("INSERT INTO annonces (titre, description, prix, ville, id_utilisateur, id_categorie)
                               VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$titre, $description, $prix, $ville, $_SESSION['id_utilisateur'], $idCategorie]);
        $idAnnonce = $pdo->lastInsertId();

        $ordre = 1;
        $stmtImage = $pdo->prepare("INSERT INTO images_annonces (id_annonce, nom_fichier, ordre) VALUES (?, ?, ?)");
        foreach ($nomsImages as $nomImage) {
            if ($nomImage !== null) {
                $stmtImage->execute([$idAnnonce, $nomImage, $ordre]);
                $ordre++;
            }
        }

        $_SESSION['message'] = ['type' => 'succes', 'texte' => 'Annonce publiée avec succès !'];
        header('Location: index.php');
        exit;
    }
}

$titrePage = "Publier une annonce";
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0 p-4">
            <h1 class="h3 fw-bold mb-4 text-center">Publier une annonce</h1>

            <?php foreach ($erreurs as $erreur): ?>
                <div class="alert alert-danger"><?php echo nettoyer($erreur); ?></div>
            <?php endforeach; ?>

            <form method="POST" action="ajouter_annonce.php" enctype="multipart/form-data">
                <div class="mb-3">
                    <label for="titre" class="form-label fw-semibold">Titre *</label>
                    <input type="text" id="titre" name="titre" class="form-control" value="<?php echo isset($titre) ? nettoyer($titre) : ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="id_categorie" class="form-label fw-semibold">Catégorie *</label>
                    <select id="id_categorie" name="id_categorie" class="form-select" required>
                        <option value="">-- Choisir --</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>"><?php echo nettoyer($cat['nom']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="prix" class="form-label fw-semibold">Prix (FCFA) *</label>
                    <input type="number" step="0.01" id="prix" name="prix" class="form-control" value="<?php echo isset($prix) ? nettoyer($prix) : ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="ville" class="form-label fw-semibold">Ville</label>
                    <input type="text" id="ville" name="ville" class="form-control" value="<?php echo isset($ville) ? nettoyer($ville) : ''; ?>">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Description *</label>
                    <textarea id="description" name="description" class="form-control" rows="5" required><?php echo isset($description) ? nettoyer($description) : ''; ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="image1" class="form-label fw-semibold">Image principale * (obligatoire)</label>
                    <input type="file" id="image1" name="image1" class="form-control" accept=".jpg,.jpeg,.png,.webp" required>
                </div>

                <div class="mb-3">
                    <label for="image2" class="form-label fw-semibold">Image 2 (optionnelle)</label>
                    <input type="file" id="image2" name="image2" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <div class="mb-4">
                    <label for="image3" class="form-label fw-semibold">Image 3 (optionnelle)</label>
                    <input type="file" id="image3" name="image3" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <button type="submit" class="btn btn-warning text-white w-100 fw-semibold">Publier l'annonce</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
