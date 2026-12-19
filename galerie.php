<?php
require "consoles.php";
$pageGalerie = true;
$titrePage = "Galerie - Consoles de jeux rétro";
$photos = [
    ["src" => "img/galerie/photo-1.jpg", "alt" => "Nintendo 64 branchée sur un téléviseur cathodique"],
    ["src" => "img/galerie/photo-2.jpg", "alt" => "Console Pong rétro connectée à un téléviseur cathodique"],
    ["src" => "img/galerie/photo-3.jpg", "alt" => "Cartouche Super 64 pour Nintendo 64"],
    ["src" => "img/galerie/photo-4.jpg", "alt" => "Cartouche NES CTWC Paris 2025"],
    ["src" => "img/galerie/photo-5.jpg", "alt" => "Partie de Zelda sur écran avec manette Nintendo 64"],
    ["src" => "img/galerie/photo-6.jpg", "alt" => "Score sur Tetris NES niveau 30"],
    ["src" => "img/galerie/photo-7.jpg", "alt" => "Boîte du jeu Tetris Worlds sur PlayStation 2"],
    ["src" => "img/galerie/photo-8.jpg", "alt" => "Boîte du jeu Super Mario 64 DS sur Nintendo DS"],
    ["src" => "img/galerie/photo-9.jpg", "alt" => "Boîte originale de la console Nintendo DS"],
    ["src" => "img/galerie/photo-10.jpg", "alt" => "Tableau du tournoi CTWC Paris 2025 projeté sur écran"],
    ["src" => "img/galerie/photo-11.jpg", "alt" => "Écran Windows 7 sur un poste de jeu rétro"],
    ["src" => "img/galerie/photo-12.jpg", "alt" => "Nintendo DS blanche fermée"],
    ["src" => "img/galerie/photo-13.jpg", "alt" => "Bureau Windows XP et son fond d'écran Colline"],
    ["src" => "img/galerie/photo-14.jpg", "alt" => "Partie de Démineur sous Windows"],
    ["src" => "img/galerie/photo-15.jpg", "alt" => "Ordinateurs portables rétro allumés côte à côte"],
    ["src" => "img/galerie/photo-16.jpg", "alt" => "Écran de sélection de circuit d'un jeu de course"],
    ["src" => "img/galerie/photo-17.jpg", "alt" => "Plusieurs ordinateurs portables en réseau pour une partie"],
    ["src" => "img/galerie/photo-18.jpg", "alt" => "Joueur assis par terre devant une console portable"],
    ["src" => "img/galerie/photo-19.jpg", "alt" => "Écran cathodique de PC des années 1990"],
    ["src" => "img/galerie/photo-20.jpg", "alt" => "Écran de sauvegarde de Pokémon sur Game Boy"],
];
require "entete.php";
?>
        <section class="page-galerie">
            <h1>GALERIE</h1>
            <div class="grille-galerie">
                <?php foreach ($photos as $p): ?>
                    <a class="carte-photo" href="<?= $p["src"] ?>">
                        <img src="<?= $p["src"] ?>" alt="<?= htmlspecialchars($p["alt"]) ?>" loading="lazy">
                    </a>
                <?php endforeach; ?>
            </div>
        </section>
<?php require "pied.php"; ?>
    <div class="modale" id="visionneuse" hidden>
        <a class="voile" href="galerie.php" aria-label="Fermer la photo"></a>
        <figure class="photo-agrandie">
            <a class="retour" href="galerie.php">✕ Retour</a>
            <img src="" alt="">
            <figcaption></figcaption>
        </figure>
    </div>
</body>
</html>
