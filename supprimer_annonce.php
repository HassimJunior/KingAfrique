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


$stmt = $pdo->prepare("SELECT * FROM images_annonces WHERE id_annonce = ?");
$stmt->execute([$id]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($images as $img) {
    $chemin = __DIR__ . '/assets/uploads/' . $img['nom_fichier'];
    if (file_exists($chemin)) {
        unlink($chemin);
    }
}

$stmt = $pdo->prepare("DELETE FROM annonces WHERE id = ?");
$stmt->execute([$id]);

$_SESSION['message'] = ['type' => 'succes', 'texte' => 'Annonce supprimée avec succès.'];
header('Location: index.php');
exit;
