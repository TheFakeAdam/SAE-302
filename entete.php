<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titrePage) ?></title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&display=swap">
    <link rel="stylesheet" href="css/style.css">
    <script src="js/site.js" defer></script>
</head>
<body>
    <header>
        <a class="nav-lien<?= (empty($pageGalerie) && empty($choisi)) ? " actif" : "" ?>" href="index.php">Accueil</a>
        <nav class="nav-consoles" aria-label="Choisir une console">
            <?php foreach ($consoles as $i => $c): ?>
                <a class="btn-console<?= (!empty($choisi) && $i === $id) ? " actif" : "" ?>" href="index.php?id=<?= $i ?>" data-id="<?= $i ?>" aria-label="<?= htmlspecialchars($c["nom"]) ?>">
                    <img src="<?= htmlspecialchars($c["mini"]) ?>" alt="<?= htmlspecialchars($c["nom"]) ?>">
                </a>
            <?php endforeach; ?>
        </nav>
        <a class="nav-lien<?= !(empty($pageGalerie) && empty($choisi)) ? " actif" : "" ?>" href="galerie.php">Galerie</a>
    </header>
    <main>
