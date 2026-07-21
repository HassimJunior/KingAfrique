<?php
require_once 'includes/functions.php';

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $motDePasse = $_POST['mot_de_passe'];

    if (empty($email) || empty($motDePasse)) {
        $erreurs[] = "Merci de remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($utilisateur && password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            $_SESSION['id_utilisateur'] = $utilisateur['id'];
            $_SESSION['nom_utilisateur'] = $utilisateur['nom'];

            header('Location: index.php');
            exit;
        } else {
            $erreurs[] = "Email ou mot de passe incorrect.";
        }
    }
}

$titrePage = "Connexion";
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0 p-4">
            <h1 class="h3 fw-bold mb-4 text-center">Connexion</h1>

            <?php foreach ($erreurs as $erreur): ?>
                <div class="alert alert-danger"><?php echo nettoyer($erreur); ?></div>
            <?php endforeach; ?>

            <form method="POST" action="connexion.php">
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" id="email" name="email" class="form-control" required>
                </div>

                <div class="mb-4">
    <label for="mot_de_passe" class="form-label fw-semibold">Mot de passe</label>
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

                <button type="submit" class="btn btn-warning text-white w-100 fw-semibold">Se connecter</button>
            </form>

            <p class="text-center mt-3 mb-0">Pas encore de compte ? <a href="inscription.php" class="text-warning fw-semibold text-decoration-none">S'inscrire</a></p>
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
