<?php
require "consoles.php";
$titrePage = "Consoles de jeux rétro";
require "entete.php";
?>
        <div class="intro">
            <h1>Consoles de jeux rétro</h1>
            <p>Découvrez trois consoles qui ont marqué l'histoire du jeu vidéo : la NES, la Nintendo 64 et la PlayStation 3.</p>
        </div>
        <div class="accueil<?= $resume ? " avec-resume" : "" ?>">
            <div class="colonne-gauche">
                <p class="note">Cliquez sur une console pour lire son article.</p>
                <section class="galerie">
                    <a class="fleche gauche" href="index.php?id=<?= $precedent ?>" data-id="<?= $precedent ?>" aria-label="Console précédente"><img src="img/fleche.svg" alt=""></a>
                    <a class="console" href="index.php?id=<?= $id ?>&amp;resume=1">
                        <img src="<?= $console["image"] ?>" alt="<?= htmlspecialchars($console["nom"]) ?>">
                    </a>
                    <a class="fleche droite" href="index.php?id=<?= $suivant ?>" data-id="<?= $suivant ?>" aria-label="Console suivante"><img src="img/fleche.svg" alt=""></a>
                </section>
                <section class="cadre-video">
                    <video controls preload="metadata" src="video/video.mp4">
                        Votre navigateur ne prend pas en charge la lecture de vidéos.
                    </video>
                </section>
                <section class="cadre-sonore">
                    <audio controls preload="metadata" src="audio/production-sonore.mp3"></audio>
                </section>
            </div>
            <?php foreach ($consoles as $i => $c): ?>
                <aside class="resume" data-id="<?= $i ?>"<?= $i === $id ? "" : " hidden" ?>>
                    <div class="resume-haut">
                        <p class="resume-console"><?= htmlspecialchars($c["nom"]) ?></p>
                        <h2><?= htmlspecialchars($c["titre"]) ?></h2>
                        <p class="auteur">Par <?= htmlspecialchars($c["auteur"]) ?></p>
                        <p class="resume-texte"><?= htmlspecialchars(mb_strimwidth($c["contenu"][0]["texte"], 0, 560, "…")) ?></p>
                        <a class="plus" href="console.php?id=<?= $i ?>">Plus →</a>
                    </div>
                    <p class="resume-credit">© Décembre 2026 · <?= htmlspecialchars($c["auteur"]) ?></p>
                </aside>
            <?php endforeach; ?>
        </div>
<?php require "pied.php"; ?>
    <?php foreach ($consoles as $i => $c): ?>
        <div class="modale" id="article-<?= $i ?>"<?= (!empty($ouvrir) && $i === $id) ? "" : " hidden" ?>>
            <a class="voile" href="index.php?id=<?= $i ?>&amp;resume=1" aria-label="Fermer l'article"></a>
            <section class="fiche">
                <div class="fiche-barre">
                    <a class="retour" href="index.php?id=<?= $i ?>&amp;resume=1">✕ Retour</a>
                </div>
                <article class="article">
                    <h2><?= htmlspecialchars($c["titre"]) ?></h2>
                    <p class="auteur">Par <?= htmlspecialchars($c["auteur"]) ?></p>
                    <?php foreach ($c["contenu"] as $bloc): ?>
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
        </div>
    <?php endforeach; ?>
</body>
</html>
