<?php
require_once 'includes/functions.php';

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $motDePasse = $_POST['mot_de_passe'];
    $confirmation = $_POST['confirmation'];

    if (empty($nom) || empty($email) || empty($motDePasse)) {
        $erreurs[] = "Merci de remplir tous les champs obligatoires.";
    }
    if ($motDePasse !== $confirmation) {
        $erreurs[] = "Les mots de passe ne correspondent pas.";
    }
    if (strlen($motDePasse) < 6) {
        $erreurs[] = "Le mot de passe doit contenir au moins 6 caractères.";
    }

    if (empty($erreurs)) {
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erreurs[] = "Cet email est déjà utilisé.";
        } else {
            $hash = password_hash($motDePasse, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe, telephone) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nom, $email, $hash, $telephone]);

            $_SESSION['message'] = ['type' => 'succes', 'texte' => 'Inscription réussie ! Vous pouvez vous connecter.'];
            header('Location: connexion.php');
            exit;
        }
    }
}

$titrePage = "Inscription";
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0 p-4">
            <h1 class="h3 fw-bold mb-4 text-center">Créer un compte</h1>

            <?php foreach ($erreurs as $erreur): ?>
                <div class="alert alert-danger"><?php echo nettoyer($erreur); ?></div>
            <?php endforeach; ?>

            <form method="POST" action="inscription.php">
                <div class="mb-3">
                    <label for="nom" class="form-label fw-semibold">Nom complet *</label>
                    <input type="text" id="nom" name="nom" class="form-control" value="<?php echo isset($nom) ? nettoyer($nom) : ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email *</label>
                    <input type="email" id="email" name="email" class="form-control" value="<?php echo isset($email) ? nettoyer($email) : ''; ?>" required>
                </div>

                <div class="mb-3">
                    <label for="telephone" class="form-label fw-semibold">Téléphone</label>
                    <input type="text" id="telephone" name="telephone" class="form-control" placeholder="Ex: +225 07 00 00 00 00" value="<?php echo isset($telephone) ? nettoyer($telephone) : ''; ?>">
                    <div class="form-text">Indique le code du pays (ex: +225) pour que le bouton WhatsApp fonctionne correctement.</div>
                </div>

               <div class="mb-3">
             <label for="mot_de_passe" class="form-label fw-semibold">Mot de passe *</label>
          <div class="position-relative">
          <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control pe-5" required
               oninput="toggleOeil('mot_de_passe', this)">
          <button type="button" id="oeil_mot_de_passe"
                class="btn btn-sm border-0 bg-transparent p-0 position-absolute top-50 end-0 translate-middle-y me-2 d-none"
                onclick="basculerMotDePasse('mot_de_passe', this)">
            <i class="bi bi-eye text-secondary"></i>
           </button>
    </div>
</div>

<div class="mb-4">
    <label for="confirmation" class="form-label fw-semibold">Confirmer le mot de passe *</label>
    <div class="position-relative">
        <input type="password" id="confirmation" name="confirmation" class="form-control pe-5" required
               oninput="toggleOeil('confirmation', this)">
        <button type="button" id="oeil_confirmation"
                class="btn btn-sm border-0 bg-transparent p-0 position-absolute top-50 end-0 translate-middle-y me-2 d-none"
                onclick="basculerMotDePasse('confirmation', this)">
            <i class="bi bi-eye text-secondary"></i>
        </button>
    </div>
</div>

                <button type="submit" class="btn btn-warning text-white w-100 fw-semibold">S'inscrire</button>
            </form>

            <p class="text-center mt-3 mb-0">Déjà un compte ? <a href="connexion.php" class="text-warning fw-semibold text-decoration-none">Se connecter</a></p>
        </div>
    </div>
</div>

<script>
    function toggleOeil(idChamp, input) {
        const bouton = document.getElementById('oeil_' + idChamp);
        bouton.classList.toggle('d-none', input.value.length === 0);
    }

    function basculerMotDePasse(idChamp, bouton) {
        const champ = document.getElementById(idChamp);
        const icone = bouton.querySelector('i');
        if (champ.type === 'password') {
            champ.type = 'text';
            icone.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            champ.type = 'password';
            icone.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>

<?php include 'includes/footer.php'; ?>
