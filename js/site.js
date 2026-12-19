const accueil = document.querySelector(".accueil");

function ouvrir(modale) {
    modale.hidden = false;
    document.body.classList.add("modale-ouverte");
}

function fermer() {
    document.querySelectorAll(".modale").forEach(m => m.hidden = true);
    document.body.classList.remove("modale-ouverte");
}

if (document.querySelector(".modale:not([hidden])")) {
    document.body.classList.add("modale-ouverte");
}

document.querySelectorAll(".voile, .retour").forEach(lien => {
    lien.addEventListener("click", e => {
        e.preventDefault();
        fermer();
    });
});

document.addEventListener("keydown", e => {
    if (e.key === "Escape") fermer();
});

if (accueil) {
    const total = document.querySelectorAll(".resume").length;
    let actuel = Number(new URLSearchParams(location.search).get("id") || 0);
    const image = document.querySelector(".console img");
    const lienConsole = document.querySelector(".console");
    const images = [...document.querySelectorAll(".btn-console img")].map(i => ({ src: i.getAttribute("src"), alt: i.alt }));

    function choisir(id) {
        actuel = (id + total) % total;
        image.src = images[actuel].src;
        image.alt = images[actuel].alt;
        lienConsole.href = "console.php?id=" + actuel;
        document.querySelector(".fleche.gauche").dataset.id = (actuel + total - 1) % total;
        document.querySelector(".fleche.droite").dataset.id = (actuel + 1) % total;
        document.querySelectorAll(".resume").forEach(r => r.hidden = Number(r.dataset.id) !== actuel);
        document.querySelectorAll(".btn-console").forEach(b => b.classList.toggle("actif", Number(b.dataset.id) === actuel));
        document.querySelector(".nav-lien").classList.remove("actif");
        accueil.classList.add("avec-resume");
        history.replaceState(null, "", "index.php?id=" + actuel);
    }

    document.querySelectorAll(".btn-console, .fleche").forEach(lien => {
        lien.addEventListener("click", e => {
            e.preventDefault();
            choisir(Number(lien.dataset.id));
        });
    });

    document.querySelectorAll(".console, .plus").forEach(lien => {
        lien.addEventListener("click", e => {
            e.preventDefault();
            ouvrir(document.getElementById("article-" + actuel));
        });
    });
}

const visionneuse = document.getElementById("visionneuse");
if (visionneuse) {
    const grande = visionneuse.querySelector("img");
    const legende = visionneuse.querySelector("figcaption");
    document.querySelectorAll(".carte-photo").forEach(carte => {
        carte.addEventListener("click", e => {
            e.preventDefault();
            const img = carte.querySelector("img");
            grande.src = img.src;
            grande.alt = img.alt;
            legende.textContent = img.alt;
            ouvrir(visionneuse);
        });
    });
}
