<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include("../config/db.php");

if (!isset($_GET['token'])) {
    die("❌ Token manquant.");
}

$token = $_GET['token'];

// Vérifier le token
$sql = "SELECT id, email_verified FROM utilisateurs WHERE email_token = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("❌ Lien invalide ou déjà utilisé.");
}

$user = $result->fetch_assoc();

if ($user['email_verified'] == 1) {
    die("✅ Compte déjà activé.");
}

// Activer le compte
$update = "UPDATE utilisateurs 
           SET email_verified = 1, email_token = NULL 
           WHERE id = ?";
$stmt = $conn->prepare($update);
$stmt->bind_param("i", $user['id']);

if ($stmt->execute()) {
    echo "
        <h2>✅ Compte activé avec succès</h2>
        <p>Votre compte bancaire est maintenant actif.</p>
        <a href='login.php'>Se connecter</a>
    ";
} else {
    echo "❌ Erreur lors de l’activation.";
}
