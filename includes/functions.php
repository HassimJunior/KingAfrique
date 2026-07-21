<?php
session_start();
require_once __DIR__ . '/../config/db.php';


function estConnecte() {
    return isset($_SESSION['id_utilisateur']);
}


function requiereConnexion() {
    if (!estConnecte()) {
        header('Location: connexion.php');
        exit;
    }
}

function nettoyer($valeur) {
    return htmlspecialchars(trim($valeur), ENT_QUOTES, 'UTF-8');
}

function uploaderImage($fichier, &$erreurs) {
    if (empty($fichier['name'])) {
        return null;
    }

    $extensionsAutorisees = ['jpg', 'jpeg', 'png', 'webp'];
    $extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));

    if (!in_array($extension, $extensionsAutorisees)) {
        $erreurs[] = "Format d'image non autorisé (jpg, jpeg, png, webp uniquement).";
        return null;
    }

    if ($fichier['size'] > 5 * 1024 * 1024) {
        $erreurs[] = "Chaque image ne doit pas dépasser 5 Mo.";
        return null;
    }

    $nomImage = uniqid('annonce_') . '.' . $extension;
    $cheminDestination = __DIR__ . '/../assets/uploads/' . $nomImage;

    if (!move_uploaded_file($fichier['tmp_name'], $cheminDestination)) {
        $erreurs[] = "Erreur lors de l'envoi d'une image.";
        return null;
    }

    return $nomImage;
}


function nettoyerTelephone($telephone) {
    return preg_replace('/[^0-9+]/', '', $telephone);
}

function lienWhatsApp($telephone, $titreAnnonce) {
    $numero = ltrim(nettoyerTelephone($telephone), '+');
    $message = "Bonjour, je suis intéressé par votre annonce sur le site KingAfrique : " . $titreAnnonce;
    return "https://wa.me/{$numero}?text=" . rawurlencode($message);
}

function lienSMS($telephone, $titreAnnonce) {
    $numero = nettoyerTelephone($telephone);
    $message = "Bonjour, je suis intéressé par votre annonce sur le site KingAfrique : " . $titreAnnonce;
    return "sms:{$numero}?&body=" . rawurlencode($message);
}


function lienAppel($telephone) {
    return "tel:" . nettoyerTelephone($telephone);
}
