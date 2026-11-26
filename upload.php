<?php
declare(strict_types=1);

// --- Configuration ---------------------------------------------------------
const UPLOAD_DIR = __DIR__ . '/uploads/';
const MAX_SIZE   = 2 * 1024 * 1024; // 2 Mo

// extension autorisée => types MIME réels acceptés
const ALLOWED = [
    'jpg'  => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'png'  => ['image/png'],
    'pdf'  => ['application/pdf'],
    'txt'  => ['text/plain'],
];

$errors  = [];
$success = null;

// Accès direct à la page sans formulaire -> retour à l'accueil
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// --- Validation ------------------------------------------------------------
if (!isset($_FILES['fichier']) || $_FILES['fichier']['error'] === UPLOAD_ERR_NO_FILE) {
    $errors[] = "Aucun fichier sélectionné.";
} elseif ($_FILES['fichier']['error'] === UPLOAD_ERR_INI_SIZE
       || $_FILES['fichier']['error'] === UPLOAD_ERR_FORM_SIZE) {
    $errors[] = "Le fichier est trop volumineux.";
} elseif ($_FILES['fichier']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = "Erreur lors de l'envoi (code " . (int) $_FILES['fichier']['error'] . ").";
} else {
    $file = $_FILES['fichier'];

    // 1. Taille
    if ($file['size'] > MAX_SIZE) {
        $errors[] = "Le fichier dépasse 2 Mo.";
    }

    // 2. Extension
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!array_key_exists($ext, ALLOWED)) {
        $errors[] = "Format non autorisé. Formats acceptés : " . implode(', ', array_keys(ALLOWED)) . ".";
    } else {
        // 3. Type MIME réel (lu dans le contenu, pas fourni par le navigateur)
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($file['tmp_name']);
        if (!in_array($mime, ALLOWED[$ext], true)) {
            $errors[] = "Le contenu du fichier ne correspond pas à son extension.";
        }
    }

    // --- Dépôt sur le serveur ----------------------------------------------
    if (empty($errors)) {
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }

        // Nom aléatoire : évite les collisions et les noms malveillants
        $newName = bin2hex(random_bytes(8)) . '.' . $ext;

        if (move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $newName)) {
            $success = "Fichier « " . htmlspecialchars($file['name'], ENT_QUOTES, 'UTF-8')
                     . " » envoyé avec succès.";
        } else {
            $errors[] = "Impossible d'enregistrer le fichier sur le serveur.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Résultat de l'envoi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Résultat de l'envoi</h1>

        <?php if ($success): ?>
            <p class="ok"><?= $success ?></p>
        <?php else: ?>
            <ul class="erreurs">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>

        <p><a href="index.php">← Envoyer un autre fichier</a></p>
    </main>
</body>
</html>