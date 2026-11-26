<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Upload de fichier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main>
        <h1>Envoyer un fichier</h1>
        <p>Formats acceptés : JPG, PNG, PDF, TXT — 2 Mo maximum.</p>

        <form action="upload.php" method="post" enctype="multipart/form-data">
            <label for="fichier">Parcourir mes documents</label>
            <input type="file" id="fichier" name="fichier"
                   accept=".jpg,.jpeg,.png,.pdf,.txt" required>

            <button type="submit">Envoyer</button>
        </form>
    </main>
</body>
</html>