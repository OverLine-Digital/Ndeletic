<?php

require_once "config.php";


// ==============================
// CATÉGORIES
// ==============================



$stmtCategories = $pdo->query("
    SELECT 
        c.id,
        c.nom
    FROM categories c
    WHERE EXISTS (
        SELECT 1
        FROM articles a
        WHERE a.categorie_id = c.id
    )
    ORDER BY c.id ASC
");

$categories = $stmtCategories->fetchAll(PDO::FETCH_ASSOC);
// ==============================
// ARTICLES
// ==============================

$stmtArticles = $pdo->query("
    SELECT 
        a.id,
        a.nom,
        a.categorie_id,
        a.prix,
        a.image_1,
        a.image_2,
        a.image_3,
        a.description,
        a.statut,
        c.nom AS categorie_nom
    FROM articles a
    INNER JOIN categories c 
        ON a.categorie_id = c.id
    ORDER BY a.id DESC
");

$articles = $stmtArticles->fetchAll(PDO::FETCH_ASSOC);



?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>NDELETIC — Official Store</title>
<link rel="icon" type="image/png" href="img/icoo.png">
    <link
        rel="stylesheet"
        href="css/home.css"
    >

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

</head>

<body>


<!-- ==============================
     HEADER
============================== -->

<header class="main-header" id="mainHeader">

    <button
        class="header-button menu-button"
        id="menuButton"
        aria-label="Ouvrir le menu"
    >
        <i data-lucide="align-left"></i>
    </button>


<a href="home.php" class="header-logo" aria-label="NDELETIC, accueil">
    <span class="logo-3d">
        <img class="logo-face logo-front" src="img/logo.png" alt="NDELETIC">
        <img class="logo-face logo-back" src="img/logo.png" alt="" aria-hidden="true">
    </span>
</a>

   
<button
    class="header-button cart-button"
    id="cartButton"
    aria-label="Ouvrir le panier"
>
     <i data-lucide="handbag"></i>
    <span class="cart-count">0</span>
</button>

</header>


<!-- PANIER DRAWER -->
<div class="cart-overlay" id="cartOverlay"></div>

<aside class="cart-drawer" id="cartDrawer">

    <div class="cart-header">
        <h2>PANIER</h2>

        <button
            class="cart-close"
            id="cartClose"
            aria-label="Fermer le panier"
        >
            <i data-lucide="x"></i>
        </button>
    </div>

    <div class="cart-content" id="cartContent">

        <!-- PANIER VIDE -->
        <div class="cart-empty" id="cartEmpty">

            <i data-lucide="shopping-bag"></i>

            <p>Votre panier est vide.</p>

        </div>

        <!-- ARTICLES -->
        <div class="cart-items" id="cartItems"></div>

    </div>

    <div class="cart-footer" id="cartFooter">

        <div class="cart-total">
            <span>TOTAL</span>
            <strong id="cartTotal">0 FCFA</strong>
        </div>

<button class="checkout-button" id="checkoutButton">
    PASSER LA COMMANDE
    <i data-lucide="arrow-right"></i>
</button>

    </div>

</aside>
<div class="checkout-overlay" id="checkoutOverlay"></div>

<section class="checkout-panel" id="checkoutPanel">

    <div class="checkout-top">
        <div>
           
            <h2>FINALISER LA COMMANDE</h2>
        </div>

        <button type="button" id="checkoutClose" class="checkout-close">
            <i data-lucide="x"></i>
        </button>
    </div>


    <form id="checkoutForm">

        <!-- INFORMATIONS CLIENT -->
        <div class="checkout-block">

            <div class="checkout-heading">
                <h3>VOS INFORMATIONS</h3>
            </div>

            <div class="checkout-fields">

                <div class="checkout-field">
                    <label for="checkoutNom">Nom complet</label>
                    <input
                        type="text"
                        id="checkoutNom"
                        name="nom"
                        placeholder="Votre nom"
                        required
                    >
                </div>

                <div class="checkout-field">
                    <label for="checkoutWhatsapp">WhatsApp</label>
                    <input
                        type="tel"
                        id="checkoutWhatsapp"
                        name="whatsapp"
                        placeholder="06 XX XX XX XX"
                        required
                    >
                </div>

                <div class="checkout-field">
                    <label for="checkoutVille">Ville</label>
                    <input
                        type="text"
                        id="checkoutVille"
                        name="ville"
                        placeholder="Brazzaville"
                        required
                    >
                </div>

                <div class="checkout-field checkout-full">
                    <label for="checkoutAdresse">Adresse</label>
                    <textarea
                        id="checkoutAdresse"
                        name="adresse"
                        rows="3"
                        placeholder="Quartier, rue, repère..."
                        required
                    ></textarea>
                </div>

                <div class="checkout-field checkout-full">
                    <label for="checkoutInstruction">
                        Note de livraison
                        <small>facultatif</small>
                    </label>

                    <textarea
                        id="checkoutInstruction"
                        name="instruction_livraison"
                        rows="2"
                        placeholder="Ex : appeler avant d'arriver..."
                    ></textarea>
                </div>

            </div>

        </div>


        <!-- COMMANDE -->
        <div class="checkout-block">

            <div class="checkout-heading">
                
                <h3>VOTRE COMMANDE</h3>
            </div>

            <div id="checkoutSummary"></div>

            <div class="checkout-total">
                <span>TOTAL</span>
                <strong id="checkoutTotal">0 FCFA</strong>
            </div>

        </div>
       
        
        <!-- CODE PROMO 
        <div class="checkout-block">

            <div class="checkout-heading">
                <span>03</span>
                <h3>CODE PROMO</h3>
            </div>

            <div class="promo-box">

                <input
                    type="text"
                    id="checkoutPromo"
                    name="code_promo"
                    placeholder="Votre code promo"
                    autocomplete="off"
                >

                <button type="button" id="applyPromo">
                    APPLIQUER
                </button>

            </div>

            <p id="promoMessage" class="promo-message"></p>

        </div>
-->

        <!-- CONFIRMATION -->
        <button
            type="submit"
            class="checkout-submit"
            id="checkoutSubmit"
        >
            <span>CONFIRMER & ENVOYER SUR WHATSAPP</span>
            <i data-lucide="arrow-up-right"></i>
        </button>


        <p class="checkout-info">
            Votre commande sera enregistrée puis vous serez redirigé
            vers WhatsApp pour la confirmation.
        </p>

    </form>

</section>
<!-- ==============================
     MENU
============================== -->

<div
    class="menu-overlay"
    id="menuOverlay"
>

    <div class="menu-content">

        <button
            class="menu-close"
            id="menuClose"
            aria-label="Fermer le menu"
        >
            <i data-lucide="x"></i>
        </button>


        <nav class="main-menu">

            <a href="home.php">
                SHOP
            </a>

            <a href="notre_univers.php">
                NOTRE UNIVERS
            </a>

            <a href="communaute.php">
                NDELETIC FAM
            </a>

            <a href="home.php#communaute">
                COMMUNAUTE
            </a>

        </nav>




    </div>

</div>



<!-- ==============================
     HERO
============================== -->

<main>

    <section class="hero">

        <div class="hero-image"></div>

        <div class="hero-overlay"></div>


        <div class="hero-content">

            <p class="hero-label">
                NDELETIC
            </p>

            <h3>
                STYLE - IDENTITE - VISION
            </h3>

            <p class="hero-description">
                Collection
            </p>

            <a
                href="#shop"
                class="hero-button"
            >
                DÉCOUVRIR
            </a>

        </div>

    </section>



    <!-- ==============================
         SHOP
    ============================== -->

    <section
        class="shop-section"
        id="shop"
    >

        <div class="section-heading">

            <div>
                <h3>
                    NOS COLLECTIONS
                </h3>

            </div>


        
        </div>


        <div class="category-nav">

    <button class="active" data-category="all">
        ALL
    </button>

    <?php foreach ($categories as $categorie): ?>

        <button data-category="<?= htmlspecialchars($categorie['id']) ?>">
            <?= htmlspecialchars($categorie['nom']) ?>
        </button>

    <?php endforeach; ?>

</div>


        <div class="products-grid">

    <?php foreach ($articles as $article): ?>

        <a
            href="produit.php?id=<?= $article['id'] ?>"
            class="product-card"
            data-category="<?= $article['categorie_id'] ?? '' ?>"
        >

            <div class="product-image">

                <img
                    src="img/<?= htmlspecialchars($article['image_1']) ?>"
                    alt="<?= htmlspecialchars($article['nom']) ?>"
                >

                <?php if ($article['statut'] === 'rupture'): ?>

                    <span class="product-status">
                        RUPTURE
                    </span>

                <?php endif; ?>

            </div>


            <div class="product-info">

                <h3>
                    <?= htmlspecialchars($article['nom']) ?>
                </h3>

                <p>
                    <?= number_format($article['prix'], 0, ',', ' ') ?> FCFA
                </p>

            </div>

        </a>

    <?php endforeach; ?>

</div>

    </section>
    <!-- =========================
     SERVICES SLIDER
========================= -->

<section class="services-slider" aria-label="Nos engagements">

    <div class="services-track" id="servicesTrack">

        <article class="service-item">
            <i data-lucide="truck"></i>
            <h3>Livraison gratuite</h3>
            <p>
                La livraison est offerte pour toutes nos commandes
                dans les quartiers du centre de Brazzaville.
            </p>
        </article>

        <article class="service-item">
            <i data-lucide="message-circle"></i>
            <h3>Service client</h3>
            <p>
                NDELETIC reste connecté avec ses clients, disponible
                pour discuter et échanger avec vous.
            </p>
        </article>

        <article class="service-item">
            <i data-lucide="badge-check"></i>
            <h3>Commande confirmée</h3>
            <p>
                Votre commande est confirmée avec notre équipe
                avant la livraison.
            </p>
        </article>

    </div>

    <div class="services-dots" id="servicesDots">
        <button type="button" class="active" aria-label="Voir l'engagement 1" aria-current="true"></button>
        <button type="button" aria-label="Voir l'engagement 2"></button>
        <button type="button" aria-label="Voir l'engagement 3"></button>
    </div>

</section>

<section class="community-section" id="communaute">

    <p>JOIN THE NDELETIC COMMUNITY</p>

    <h2>Les prochaines pièces commencent ici.</h2>

    <span>
        Accède en avant-première aux drops et événements NDELETIC.
    </span>

    <button type="button" class="community-join-button" id="communityJoinButton">
        REJOINDRE LA COMMUNAUTÉ
        <i data-lucide="arrow-up-right"></i>
    </button>

</section>

<!-- MODAL INSCRIPTION COMMUNAUTÉ -->
<div class="community-modal-overlay" id="communityModalOverlay">

    <section
        class="community-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="communityModalTitle"
    >

        <button
            type="button"
            class="community-modal-close"
            id="communityModalClose"
            aria-label="Fermer le formulaire"
        >
            <i data-lucide="x"></i>
        </button>

        <p class="community-modal-label">NDELETIC COMMUNITY</p>

        <h2 id="communityModalTitle">Entre dans le cercle.</h2>

        <p class="community-modal-description">
            Drops exclusifs, actualités et événements.
            Rejoins la communauté NDELETIC.
        </p>

        <form id="communityForm">

            <div class="community-form-field">
                <label for="communityName">Nom complet</label>
                <input
                    type="text"
                    id="communityName"
                    name="nom"
                    placeholder="Ton nom"
                    maxlength="120"
                    autocomplete="name"
                    required
                >
            </div>

            <div class="community-form-field">
                <label for="communityEmail">Adresse e-mail</label>
                <input
                    type="email"
                    id="communityEmail"
                    name="email"
                    placeholder="toi@exemple.com"
                    maxlength="190"
                    autocomplete="email"
                    required
                >
            </div>

            <div class="community-form-field">
                <label for="communityWhatsapp">
                    WhatsApp <span>(facultatif)</span>
                </label>
                <input
                    type="tel"
                    id="communityWhatsapp"
                    name="whatsapp"
                    placeholder="+242 06 XX XX XX XX"
                    maxlength="30"
                    autocomplete="tel"
                >
            </div>

            <label class="community-consent">
                <input
                    type="checkbox"
                    name="consentement_messages"
                    id="communityConsent"
                    value="1"
                >

                <span>
                    J’accepte de recevoir les actualités, nouveautés,
                    invitations et offres de NDELETIC par e-mail
                    et/ou WhatsApp. Je pourrai retirer mon accord
                    à tout moment.
                </span>
            </label>

            <!-- Champ anti-spam invisible pour le visiteur -->
            <div class="community-honeypot" aria-hidden="true">
                <label for="communityWebsite">Ne pas remplir ce champ</label>
                <input
                    type="text"
                    id="communityWebsite"
                    name="website"
                    tabindex="-1"
                    autocomplete="off"
                >
            </div>

            <button
                type="submit"
                class="community-submit"
                id="communitySubmit"
            >
                <span>REJOINDRE NDELETIC</span>
                <i data-lucide="arrow-right"></i>
            </button>

            <p
                class="community-form-message"
                id="communityFormMessage"
                role="status"
                aria-live="polite"
            ></p>

            <p class="community-privacy">
                Tes informations sont utilisées pour gérer ton inscription
                et, uniquement si tu l’acceptes, t’envoyer nos actualités.
            </p>

        </form>

    </section>

</div>





</main>
<footer class="site-footer">

    <div class="footer-grid">

        


        <div class="footer-links">
            <h4>SHOP</h4>
            <a href="#shop">Collections</a>
            <a href="#shop">Nouveautés</a>
            <a href="#shop">Toutes les pièces</a>
        </div>


        <div class="footer-links">
            <h4>À PROPOS</h4>
            <a href="notre_univers.php">Notre univers</a>
            <a href="home.php#communaute">Communauté</a>
            <a href="communaute.php">Ndeletic FAM</a>
        </div>


        <div class="footer-links">
            <h4>CONTACT</h4>
            <a href="https://www.instagram.com/ndeletic_officiel/" target="_blank" rel="noopener">
                Instagram</a>
            <a href="https://wa.me/24206067006348">WhatsApp</a>
            <a href="mailto:ndeletic.co@gmail.com">
                Email
            </a>
        </div>

    </div>


    <div class="footer-bottom">

        <span>© 2026 NDELETIC</span>

        <span>BRAZZAVILLE, CONGO</span>

        <a href="#">
            RETOUR EN HAUT
            <i data-lucide="arrow-up"></i>
        </a>

    </div>

</footer>

<script>

lucide.createIcons();



/* ==============================
   MENU
============================== */

const menuButton = document.getElementById("menuButton");
const menuClose = document.getElementById("menuClose");
const menuOverlay = document.getElementById("menuOverlay");


menuButton.addEventListener("click", () => {

    menuOverlay.classList.add("open");

});


menuClose.addEventListener("click", () => {

    menuOverlay.classList.remove("open");

});




</script>
<script>
const servicesTrack = document.getElementById("servicesTrack");
const serviceDots = document.querySelectorAll("#servicesDots button");

const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

/* Met à jour le point actif quand on swipe */
function updateServiceDots() {
    const index = Math.round(servicesTrack.scrollLeft / servicesTrack.clientWidth);

    serviceDots.forEach((dot, i) => {
        dot.classList.toggle("active", i === index);

        if (i === index) {
            dot.setAttribute("aria-current", "true");
        } else {
            dot.removeAttribute("aria-current");
        }
    });
}

servicesTrack.addEventListener("scroll", updateServiceDots, { passive: true });

/* Un clic sur un point fait défiler jusqu'à la slide */
serviceDots.forEach((dot, index) => {
    dot.addEventListener("click", () => {
        servicesTrack.scrollTo({
            left: index * servicesTrack.clientWidth,
            behavior: reduceMotion ? "auto" : "smooth"
        });
    });
});
</script>
<script>

const mainHeader =
    document.getElementById("mainHeader");


function updateHeader() {

    if (window.scrollY > 30) {

        mainHeader.classList.add("scrolled");

    } else {

        mainHeader.classList.remove("scrolled");

    }

}


window.addEventListener(
    "scroll",
    updateHeader,
    { passive: true }
);


updateHeader();

</script>
<script>

const categoryButtons = document.querySelectorAll(
    ".category-nav button"
);

const productCards = document.querySelectorAll(
    ".product-card"
);


categoryButtons.forEach(button => {

    button.addEventListener("click", function() {

        // Retirer active de tous les boutons
        categoryButtons.forEach(btn => {
            btn.classList.remove("active");
        });

        // Ajouter active au bouton sélectionné
        this.classList.add("active");


        const selectedCategory = this.dataset.category;


        // Affichage des produits
        productCards.forEach(product => {

            const productCategory = product.dataset.category;


            if (
                selectedCategory === "all" ||
                productCategory === selectedCategory
            ) {

                product.style.display = "";

            } else {

                product.style.display = "none";

            }

        });

    });

});

</script>
<script>

/* =========================================================
   PANIER NDELETIC — HOME
========================================================= */

const cartButton = document.getElementById("cartButton");
const cartDrawer = document.getElementById("cartDrawer");
const cartOverlay = document.getElementById("cartOverlay");
const cartClose = document.getElementById("cartClose");

const cartEmpty = document.getElementById("cartEmpty");
const cartItems = document.getElementById("cartItems");
const cartFooter = document.getElementById("cartFooter");
const cartTotal = document.getElementById("cartTotal");
const cartCount = document.querySelector(".cart-count");


/* =========================================================
   RÉCUPÉRER LE PANIER
========================================================= */

function getCart() {

    try {

        return JSON.parse(
            localStorage.getItem("ndeletic_cart")
        ) || [];

    } catch (error) {

        console.error("Erreur panier :", error);

        return [];

    }

}


/* =========================================================
   SAUVEGARDER LE PANIER
========================================================= */

function saveCart(cart) {

    localStorage.setItem(
        "ndeletic_cart",
        JSON.stringify(cart)
    );

}


/* =========================================================
   FORMAT PRIX
========================================================= */

function formatPrice(price) {

    return new Intl.NumberFormat("fr-FR")
        .format(price);

}


/* =========================================================
   COMPTEUR HEADER
========================================================= */

function updateCartCount() {

    const cart = getCart();

    const totalQuantity = cart.reduce(
        (total, item) => {

            return total + Number(item.quantity);

        },
        0
    );


    if (cartCount) {

        cartCount.textContent = totalQuantity;

        cartCount.style.display =
            totalQuantity > 0
                ? "flex"
                : "none";

    }

}


/* =========================================================
   PROTECTION HTML
========================================================= */

function escapeHtml(value) {

    return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");

}


/* =========================================================
   AFFICHER LE PANIER
========================================================= */

function renderCart() {

    const cart = getCart();


    /* ==============================
       PANIER VIDE
    ============================== */

    if (cart.length === 0) {

        cartItems.innerHTML = "";

        cartEmpty.style.display = "flex";

        cartFooter.style.display = "none";

        updateCartCount();

        return;

    }


    /* ==============================
       PANIER AVEC ARTICLES
    ============================== */

    cartEmpty.style.display = "none";

    cartFooter.style.display = "block";


    let total = 0;


    cartItems.innerHTML = cart.map(
        (item, index) => {

            const price =
                Number(item.price);

            const quantity =
                Number(item.quantity);

            const itemTotal =
                price * quantity;


            total += itemTotal;


            return `

                <div
                    class="cart-item"
                    data-index="${index}"
                >

                    <div class="cart-item-image">

                        <img
                            src="img/${escapeHtml(item.image)}"
                            alt="${escapeHtml(item.name)}"
                        >

                    </div>


                    <div class="cart-item-info">


                        <div class="cart-item-top">

                            <div>

                                <h3>
                                    ${escapeHtml(item.name)}
                                </h3>

                                <span class="cart-item-size">
                                    Taille : ${escapeHtml(item.size)}
                                </span>

                                <span class="cart-item-unit-price">
                                    ${formatPrice(item.price)} FCFA
                                </span>

                            </div>


                            <button
                                type="button"
                                class="cart-remove"
                                data-action="remove"
                                data-index="${index}"
                                aria-label="Supprimer"
                            >

                                <i data-lucide="trash-2"></i>

                            </button>

                        </div>


                        <div class="cart-item-bottom">


                            <div class="cart-quantity">

                                <button
                                    type="button"
                                    data-action="decrease"
                                    data-index="${index}"
                                    aria-label="Diminuer"
                                >

                                    <i data-lucide="minus"></i>

                                </button>


                                <span>
                                    ${quantity}
                                </span>


                                <button
                                    type="button"
                                    data-action="increase"
                                    data-index="${index}"
                                    aria-label="Augmenter"
                                >

                                    <i data-lucide="plus"></i>

                                </button>

                            </div>


                            <strong class="cart-item-price">

                                ${formatPrice(itemTotal)}
                                FCFA

                            </strong>


                        </div>

                    </div>

                </div>

            `;

        }
    ).join("");


    /* ==============================
       TOTAL
    ============================== */

    cartTotal.textContent =
        formatPrice(total) + " FCFA";


    lucide.createIcons();

    updateCartCount();

}


/* =========================================================
   ACTIONS DES ARTICLES
========================================================= */

cartItems.addEventListener(
    "click",
    function(event) {

        const button =
            event.target.closest("[data-action]");


        if (!button) {
            return;
        }


        const index =
            Number(button.dataset.index);

        const action =
            button.dataset.action;


        let cart = getCart();


        if (!cart[index]) {
            return;
        }


        /* PLUS */

        if (action === "increase") {

            cart[index].quantity++;

        }


        /* MOINS */

        if (action === "decrease") {

            cart[index].quantity--;

            if (cart[index].quantity <= 0) {

                cart.splice(index, 1);

            }

        }


        /* SUPPRIMER */

        if (action === "remove") {

            cart.splice(index, 1);

        }


        saveCart(cart);

        renderCart();

    }
);


/* =========================================================
   OUVRIR
========================================================= */

function openCart() {

    renderCart();

    cartDrawer.classList.add("open");

    cartOverlay.classList.add("open");

    document.body.style.overflow = "hidden";

}


/* =========================================================
   FERMER
========================================================= */

function closeCart() {

    cartDrawer.classList.remove("open");

    cartOverlay.classList.remove("open");

    document.body.style.overflow = "";

}


/* =========================================================
   EVENTS
========================================================= */

if (cartButton) {

    cartButton.addEventListener(
        "click",
        openCart
    );

}

if (cartClose) {

    cartClose.addEventListener(
        "click",
        closeCart
    );

}

if (cartOverlay) {

    cartOverlay.addEventListener(
        "click",
        closeCart
    );

}


/* =========================================================
   ESC
========================================================= */

document.addEventListener(
    "keydown",
    function(event) {

        if (event.key === "Escape") {

            closeCart();

        }

    }
);


/* =========================================================
   INITIALISATION
========================================================= */

renderCart();

updateCartCount();

</script>
<script>

/* =====================================================
   CHECKOUT NDELETIC
===================================================== */

const checkoutButton =
    document.getElementById("checkoutButton");

const checkoutPanel =
    document.getElementById("checkoutPanel");

const checkoutOverlay =
    document.getElementById("checkoutOverlay");

const checkoutClose =
    document.getElementById("checkoutClose");

const checkoutForm =
    document.getElementById("checkoutForm");

const checkoutSummary =
    document.getElementById("checkoutSummary");

const checkoutTotal =
    document.getElementById("checkoutTotal");

const checkoutSubmit =
    document.getElementById("checkoutSubmit");

const checkoutPromo =
    document.getElementById("checkoutPromo");

const applyPromo =
    document.getElementById("applyPromo");

const promoMessage =
    document.getElementById("promoMessage");


/* =====================================================
   PANIER
===================================================== */

function getCheckoutCart() {

    try {

        return JSON.parse(
            localStorage.getItem("ndeletic_cart") || "[]"
        );

    } catch (error) {

        console.error(
            "Erreur panier :",
            error
        );

        return [];

    }

}


/* =====================================================
   FORMAT PRIX
===================================================== */

function formatCheckoutPrice(price) {

    return Number(price).toLocaleString("fr-FR")
        + " FCFA";

}


/* =====================================================
   OUVRIR CHECKOUT
===================================================== */

function openCheckout() {

    const cart = getCheckoutCart();

    if (!cart.length) {

        alert("Votre panier est vide.");

        return;
    }

    renderCheckoutSummary();

    checkoutPanel.classList.add("open");

    checkoutOverlay.classList.add("open");

    document.body.style.overflow = "hidden";

    if (typeof lucide !== "undefined") {
        lucide.createIcons();
    }

}


/* =====================================================
   FERMER CHECKOUT
===================================================== */

function closeCheckout() {

    checkoutPanel.classList.remove("open");

    checkoutOverlay.classList.remove("open");

    document.body.style.overflow = "";

}


/* =====================================================
   RÉCAPITULATIF
===================================================== */

function renderCheckoutSummary() {

    const cart = getCheckoutCart();

    checkoutSummary.innerHTML = "";

    let total = 0;


    cart.forEach(item => {

        const price =
            Number(item.price);

        const quantity =
            Number(item.quantity);

        const lineTotal =
            price * quantity;

        total += lineTotal;


        const product =
            document.createElement("div");

        product.className =
            "checkout-product";


        product.innerHTML = `

            <div class="checkout-product-image">

                <img
                    src="img/${item.image}"
                    alt="${item.name}"
                >

            </div>


            <div class="checkout-product-info">

                <strong>
                    ${item.name}
                </strong>

                <span>
                    Taille : ${item.size}
                </span>

                <span>
                    ${quantity} ×
                    ${formatCheckoutPrice(price)}
                </span>

            </div>


            <strong class="checkout-product-total">

                ${formatCheckoutPrice(lineTotal)}

            </strong>

        `;


        checkoutSummary.appendChild(product);

    });


    checkoutTotal.textContent =
        formatCheckoutPrice(total);

}


/* =====================================================
   OUVERTURE
===================================================== */

if (checkoutButton) {

    checkoutButton.addEventListener(
        "click",
        openCheckout
    );

}


/* =====================================================
   FERMETURE
===================================================== */

if (checkoutClose) {

    checkoutClose.addEventListener(
        "click",
        closeCheckout
    );

}

if (checkoutOverlay) {

    checkoutOverlay.addEventListener(
        "click",
        closeCheckout
    );

}


/* =====================================================
   ESCAPE
===================================================== */

document.addEventListener(
    "keydown",
    function(event) {

        if (
            event.key === "Escape" &&
            checkoutPanel.classList.contains("open")
        ) {

            closeCheckout();

        }

    }
);


/* =====================================================
   CODE PROMO
===================================================== */

if (applyPromo) {

    applyPromo.addEventListener(
        "click",
        function() {

            const code =
                checkoutPromo.value.trim();


            if (!code) {

                promoMessage.textContent =
                    "Veuillez entrer un code promo.";

                return;

            }


            /*
             * Le système de codes promo
             * sera connecté à la BDD ensuite.
             */

            promoMessage.textContent =
                "Code promo enregistré.";

        }
    );

}


/* =====================================================
   SOUMISSION COMMANDE
===================================================== */

if (checkoutForm) {

    checkoutForm.addEventListener(
        "submit",
        async function(event) {

            event.preventDefault();


            const cart =
                getCheckoutCart();


            if (!cart.length) {

                alert(
                    "Votre panier est vide."
                );

                return;

            }


            const formData =
                new FormData(checkoutForm);


            const data = {

                nom:
                    formData.get("nom"),

                whatsapp:
                    formData.get("whatsapp"),

                ville:
                    formData.get("ville"),

                adresse:
                    formData.get("adresse"),

                code_promo:
                    formData.get("code_promo"),

                instruction_livraison:
                    formData.get(
                        "instruction_livraison"
                    ),

                panier:
                    cart

            };


            /* -----------------------------------------
               BOUTON LOADING
            ----------------------------------------- */

            checkoutSubmit.disabled = true;

            checkoutSubmit.innerHTML = `
                <span>ENREGISTREMENT...</span>
            `;


            try {


                /* -----------------------------------------
                   ENREGISTREMENT MYSQL
                ----------------------------------------- */

                const response =
                    await fetch(
                        "api/creer_commande.php",
                        {
                            method: "POST",

                            headers: {
                                "Content-Type":
                                    "application/json"
                            },

                            body:
                                JSON.stringify(data)
                        }
                    );


                const result =
                    await response.json();


                if (!result.success) {

                    throw new Error(
                        result.message ||
                        "Impossible d'enregistrer la commande."
                    );

                }


                /* -----------------------------------------
                   MESSAGE WHATSAPP
                ----------------------------------------- */

                let message = "";


                message +=
                    "*NDELETIC — NOUVELLE COMMANDE*\n\n";


                message +=
                    "Commande : *#" +
                    result.numero_commande +
                    "*\n\n";


                /* CLIENT */

                message +=
                    "*CLIENT*\n";

                message +=
                    "Nom : " +
                    data.nom +
                    "\n";

                message +=
                    "WhatsApp : " +
                    data.whatsapp +
                    "\n";

                message +=
                    "Ville : " +
                    data.ville +
                    "\n";

                message +=
                    "Adresse : " +
                    data.adresse +
                    "\n";


                if (
                    data.instruction_livraison
                ) {

                    message +=
                        "Note : " +
                        data.instruction_livraison +
                        "\n";

                }


                /* COMMANDE */

                message +=
                    "\n*COMMANDE*\n";


                cart.forEach(
                    function(item) {

                        const price =
                            Number(item.price);

                        const quantity =
                            Number(item.quantity);

                        const lineTotal =
                            price * quantity;


                        message +=
                            "\n• *" +
                            item.name +
                            "*\n";

                        message +=
                            "Taille : " +
                            item.size +
                            "\n";

                        message +=
                            "Quantité : " +
                            quantity +
                            "\n";

                        message +=
                            "Prix unitaire : " +
                            formatCheckoutPrice(
                                price
                            ) +
                            "\n";

                        message +=
                            "Total : " +
                            formatCheckoutPrice(
                                lineTotal
                            ) +
                            "\n";

                    }
                );


                /* PROMO */

                if (data.code_promo) {

                    message +=
                        "\nCode promo : " +
                        data.code_promo +
                        "\n";

                }


                /* TOTAL */

                message +=
                    "\n*TOTAL : " +
                    formatCheckoutPrice(
                        result.total
                    ) +
                    "*";


                message +=
                    "\n\nMerci pour votre commande.";


                message +=
                    "\n*NDELETIC — The art of living.*";


                /* -----------------------------------------
                   WHATSAPP
                ----------------------------------------- */

                const ndeleticWhatsapp =
                    "242067006348";


                const whatsappURL =
                    "https://wa.me/" +
                    ndeleticWhatsapp +
                    "?text=" +
                    encodeURIComponent(message);


                /* -----------------------------------------
                   VIDER PANIER
                ----------------------------------------- */

                localStorage.removeItem(
                    "ndeletic_cart"
                );


/* -----------------------------------------
   REDIRECTION VERS LA PAGE INTERMÉDIAIRE
----------------------------------------- */

const redirectForm = document.createElement("form");

redirectForm.method = "POST";
redirectForm.action = "envoyer_commande.php";

const messageInput = document.createElement("input");

messageInput.type = "hidden";
messageInput.name = "message";
messageInput.value = message;

redirectForm.appendChild(messageInput);

document.body.appendChild(redirectForm);

redirectForm.submit();


            } catch (error) {

                console.error(
                    "Erreur commande :",
                    error
                );


                alert(
                    error.message
                );


                checkoutSubmit.disabled =
                    false;


                checkoutSubmit.innerHTML = `
                    <span>
                        CONFIRMER & ENVOYER SUR WHATSAPP
                    </span>

                    <i data-lucide="arrow-up-right"></i>
                `;


                if (
                    typeof lucide !== "undefined"
                ) {

                    lucide.createIcons();

                }

            }

        }
    );

}

</script>
<script>
(() => {
    const modal = document.getElementById("communityModalOverlay");
    const openButton = document.getElementById("communityJoinButton");
    const closeButton = document.getElementById("communityModalClose");
    const form = document.getElementById("communityForm");
    const submitButton = document.getElementById("communitySubmit");
    const message = document.getElementById("communityFormMessage");

    if (!modal || !openButton || !closeButton || !form || !submitButton || !message) {
        console.error("Formulaire communauté NDELETIC : élément manquant.");
        return;
    }

    function openCommunityModal() {
        modal.classList.add("open");
        document.body.style.overflow = "hidden";

        if (window.lucide) {
            window.lucide.createIcons();
        }

        document.getElementById("communityName").focus();
    }

    function closeCommunityModal() {
        modal.classList.remove("open");

        // Ne réactive pas le défilement si un autre panneau est ouvert.
        const otherPanelOpen = document.querySelector(
            ".cart-drawer.open, .checkout-panel.open, .menu-overlay.open"
        );

        if (!otherPanelOpen) {
            document.body.style.overflow = "";
        }
    }

    openButton.addEventListener("click", openCommunityModal);
    closeButton.addEventListener("click", closeCommunityModal);

    modal.addEventListener("click", function (event) {
        if (event.target === modal) {
            closeCommunityModal();
        }
    });

    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && modal.classList.contains("open")) {
            closeCommunityModal();
        }
    });

    form.addEventListener("submit", async function (event) {
        event.preventDefault();

        message.textContent = "";
        message.className = "community-form-message";

        submitButton.disabled = true;
        submitButton.querySelector("span").textContent = "INSCRIPTION EN COURS...";

        try {
            const response = await fetch("api/rejoindre_communaute.php", {
                method: "POST",
                body: new FormData(form)
            });

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error(result.message || "Impossible de finaliser l'inscription.");
            }

            message.textContent = result.message;
            message.classList.add("success");

            form.reset();

            // Laisse le visiteur lire la confirmation.
            submitButton.querySelector("span").textContent = "INSCRIPTION CONFIRMÉE";

            setTimeout(() => {
                closeCommunityModal();

                message.textContent = "";
                message.className = "community-form-message";

                submitButton.querySelector("span").textContent = "REJOINDRE NDELETIC";
                submitButton.disabled = false;
            }, 2500);

        } catch (error) {
            message.textContent = error.message || "Une erreur est survenue.";
            message.classList.add("error");

            submitButton.disabled = false;
            submitButton.querySelector("span").textContent = "RÉESSAYER";
        }
    });
})();
</script>
</body>

</html>