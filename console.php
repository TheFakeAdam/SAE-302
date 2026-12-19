<?php
require "consoles.php";
$titrePage = $console["nom"] . " - Consoles de jeux rétro";
require "entete.php";
?>
        <div class="intro">
            <h1>Consoles de jeux rétro</h1>
            <p>Découvrez trois consoles qui ont marqué l'histoire du jeu vidéo : la NES, la Nintendo 64 et la PlayStation 3. Cliquez sur une console pour afficher sa fiche.</p>
        </div>
        <section class="galerie">
            <a class="fleche gauche" href="index.php?id=<?= $precedent ?>" aria-label="Console précédente"><img src="img/fleche.svg" alt=""></a>
            <a class="console" href="console.php?id=<?= $id ?>">
                <img src="<?= $console["image"] ?>" alt="<?= htmlspecialchars($console["nom"]) ?>">
            </a>
            <a class="fleche droite" href="index.php?id=<?= $suivant ?>" aria-label="Console suivante"><img src="img/fleche.svg" alt=""></a>
        </section>
        <section class="cadre-video">
            <video controls preload="metadata" src="video/video.mp4"></video>
        </section>
        <section class="cadre-sonore">
            <h2>PRODUCTION SONORE</h2>
        </section>
<?php require "pied.php"; ?>
    <a class="voile" href="index.php?id=<?= $id ?>" aria-label="Fermer l'article"></a>
    <section class="fiche">
        <div class="fiche-barre">
            <a class="retour" href="index.php?id=<?= $id ?>">✕ Retour</a>
        </div>
        <article class="article">
            <h2><?= htmlspecialchars($console["titre"]) ?></h2>
            <p class="auteur">Par <?= htmlspecialchars($console["auteur"]) ?></p>
            <?php foreach ($console["contenu"] as $bloc): ?>
                <p><?= htmlspecialchars($bloc["texte"]) ?></p>
                <?php if (!empty($bloc["photo"])): ?>
                    <figure>
                        <img src="<?= htmlspecialchars($bloc["photo"]) ?>" alt="<?= htmlspecialchars($bloc["legende"]) ?>">
                        <figcaption><?= htmlspecialchars($bloc["legende"]) ?></figcaption>
                    </figure>
                <?php endif; ?>
            <?php endforeach; ?>
        </article>
    </section>
