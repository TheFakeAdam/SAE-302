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
];
require "entete.php";
?>
        <section class="page-galerie">
            <h1>GALERIE</h1>
            <div class="grille-galerie">
                <?php foreach ($photos as $p): ?>
                    <figure class="carte-photo">
                        <img src="<?= htmlspecialchars($p["src"]) ?>" alt="<?= htmlspecialchars($p["alt"]) ?>">
                    </figure>
                <?php endforeach; ?>
            </div>
        </section>
<?php require "pied.php"; ?>
