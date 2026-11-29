<?php

require_once "config.php";


// ==============================
// RÉCUPÉRATION DE L'ARTICLE
// ==============================

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: home.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("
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
    WHERE a.id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$article = $stmt->fetch(PDO::FETCH_ASSOC);


// Article inexistant
if (!$article) {
    header("Location: home.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
    NDELETIC — <?= htmlspecialchars($article['nom']) ?>
</title>
<link rel="icon" type="image/png" href="img/icoo.png">
    <link
        rel="stylesheet"
        href="css/produit.css"
    >

    <!-- Lucide -->
    <script src="https://unpkg.com/lucide@latest"></script>

</head>

<body class="page-produit">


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
            <span class="checkout-brand">NDELETIC</span>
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
                <span>01</span>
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
                <span>02</span>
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


        <div class="menu-bottom">

            <a href="#">
                Instagram
            </a>

            <a href="#">
                WhatsApp
            </a>

        </div>

    </div>

</div>


<!-- ==============================
     PRODUCT
============================== -->

<main class="product-page">
<div class="product-exit">
    <a href="home.php#shop" aria-label="Retour à la boutique">
        <i data-lucide="arrow-left"></i>
        <span>Retour</span>
    </a>
</div>

    <!-- ==========================
         PRODUCT GALLERY
    =========================== -->

    <section class="product-gallery">

        <div class="gallery-wrapper">

            <div
                class="gallery-track"
                id="galleryTrack"
            >

                <!-- IMAGE 1 -->

                <?php if (!empty($article['image_1'])): ?>

    <div class="gallery-slide">

        <img
            src="img/<?= htmlspecialchars($article['image_1']) ?>"
            alt="<?= htmlspecialchars($article['nom']) ?> — vue 1"
        >

    </div>

<?php endif; ?>


<?php if (!empty($article['image_2'])): ?>

    <div class="gallery-slide">

        <img
            src="img/<?= htmlspecialchars($article['image_2']) ?>"
            alt="<?= htmlspecialchars($article['nom']) ?> — vue 2"
        >

    </div>

<?php endif; ?>


<?php if (!empty($article['image_3'])): ?>

    <div class="gallery-slide">

        <img
            src="img/<?= htmlspecialchars($article['image_3']) ?>"
            alt="<?= htmlspecialchars($article['nom']) ?> — vue 3"
        >

    </div>

<?php endif; ?>
            </div>


            <!-- =====================
                 ARROWS
            ====================== -->

            <button
                class="gallery-arrow gallery-prev"
                id="galleryPrev"
                aria-label="Image précédente"
            >

                <i data-lucide="chevron-left"></i>

            </button>


            <button
                class="gallery-arrow gallery-next"
                id="galleryNext"
                aria-label="Image suivante"
            >

                <i data-lucide="chevron-right"></i>

            </button>


            <!-- =====================
                 COUNTER
            ====================== -->



        </div>


        <!-- =====================
             DOTS
        ====================== -->

        <div
            class="gallery-dots"
            id="galleryDots"
        >

            <button
                class="active"
                aria-label="Image 1"
            ></button>

            <button
                aria-label="Image 2"
            ></button>

            <button
                aria-label="Image 3"
            ></button>

        </div>

    </section>



    <!-- ==============================
         PRODUCT INFORMATION
    ============================== -->

    <section class="product-info-section">


<div class="product-heading">

    <div class="product-title-row">

        <div>

<h1>
    <?= htmlspecialchars($article['nom']) ?>
</h1>

<p class="product-text">
    <?= nl2br(htmlspecialchars($article['description'])) ?>
</p>
        </div>

        <button
            class="share-button"
            id="shareButton"
            aria-label="Partager cet article"
        >
            <i data-lucide="share-2"></i>
        </button>

    </div>

<p class="product-price">
    <?= number_format($article['prix'], 0, ',', ' ') ?> FCFA
</p>

</div>


        <!-- ==========================
             SIZE
        =========================== -->

        <div class="product-option">

    <div class="option-header">
        <span>Taille</span>
    </div>

    <div class="sizes">

        <button
            class="size-button active"
            data-size="M"
        >
            M
        </button>

        <button
            class="size-button"
            data-size="L"
        >
            L
        </button>

        <button
            class="size-button"
            data-size="XL"
        >
            XL
        </button>

        <button
            class="size-button"
            data-size="2XL"
        >
            2XL
        </button>

    </div>

</div>



        <!-- ==========================
             QUANTITY
        =========================== -->

<div class="product-option quantity-option">

    <div class="option-header quantity-header">
        <span>Quantité</span>

        <div class="quantity-selector">

            <button
                id="quantityMinus"
                aria-label="Diminuer"
            >
                <i data-lucide="minus"></i>
            </button>

            <span id="quantity">1</span>

            <button
                id="quantityPlus"
                aria-label="Augmenter"
            >
                <i data-lucide="plus"></i>
            </button>

        </div>
    </div>

</div>



        <!-- ==========================
             ACTIONS
        =========================== -->
<div class="product-actions">

    <?php if ($article['statut'] === 'rupture'): ?>

        <button
            class="add-cart-button disabled"
            type="button"
            disabled
        >
            <span>RUPTURE DE STOCK</span>
            <i data-lucide="package-x"></i>
        </button>

    <?php else: ?>

        <button
            class="add-cart-button"
            id="addCart"
            type="button"
        >
            <span>AJOUTER AU PANIER</span>
            <i data-lucide="shopping-cart"></i>
        </button>

    <?php endif; ?>

</div>



        <!-- ==========================
             PRODUCT DETAILS
        =========================== -->

        <div class="product-details">


            <div class="detail-item">

                <span>
                    LIVRAISON
                </span>

                <p>
                    Livraison disponible partout au Congo, en France et en Italie.
                </p>

            </div>


            <div class="detail-item">

                <span>
                    QUALITÉ
                </span>

                <p>
                    Pièce conçue avec une attention
                    particulière portée aux détails.
                </p>

            </div>




        </div>


    </section>

</main>



<!-- ==============================
     FOOTER
============================== -->

<footer class="product-footer">

    <span>
        © 2026 NDELETIC
    </span>

    <span>
        BRAZZAVILLE, CONGO
    </span>

</footer>


<script>

const productData = {
    id: <?= $article['id'] ?>,
    name: <?= json_encode($article['nom']) ?>,
    price: <?= (float) $article['prix'] ?>,
    image: <?= json_encode($article['image_1']) ?>,
    status: <?= json_encode($article['statut']) ?>
};

</script>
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






/* ==============================
   GALLERY
============================== */

const galleryTrack =
    document.getElementById("galleryTrack");

const gallerySlides =
    document.querySelectorAll(".gallery-slide");

const galleryDots =
    document.querySelectorAll(".gallery-dots button");

const galleryPrev =
    document.getElementById("galleryPrev");

const galleryNext =
    document.getElementById("galleryNext");

const currentImage =
    document.getElementById("currentImage");


let currentSlide = 0;


function showSlide(index) {

    if(index < 0) {

        index = gallerySlides.length - 1;

    }


    if(index >= gallerySlides.length) {

        index = 0;

    }


    currentSlide = index;


    galleryTrack.style.transform =
        `translateX(-${index * 100}%)`;


    galleryDots.forEach((dot, i) => {

        dot.classList.toggle(
            "active",
            i === index
        );

    });


    currentImage.textContent =
        String(index + 1).padStart(2, "0");

}



galleryPrev.addEventListener(
    "click",
    () => {

        showSlide(currentSlide - 1);

    }
);


galleryNext.addEventListener(
    "click",
    () => {

        showSlide(currentSlide + 1);

    }
);


galleryDots.forEach(
    (dot, index) => {

        dot.addEventListener(
            "click",
            () => {

                showSlide(index);

            }
        );

    }
);



/* ==============================
   SWIPE MOBILE
============================== */

let touchStartX = 0;
let touchEndX = 0;


galleryTrack.addEventListener(
    "touchstart",
    (event) => {

        touchStartX =
            event.changedTouches[0].screenX;

    },
    { passive: true }
);


galleryTrack.addEventListener(
    "touchend",
    (event) => {

        touchEndX =
            event.changedTouches[0].screenX;

        const difference =
            touchStartX - touchEndX;


        if(Math.abs(difference) < 50) {

            return;

        }


        if(difference > 0) {

            showSlide(currentSlide + 1);

        } else {

            showSlide(currentSlide - 1);

        }

    },
    { passive: true }
);



/* ==============================
   SIZE
============================== */

const sizeButtons =
    document.querySelectorAll(".size-button");


let selectedSize = "M";


sizeButtons.forEach(
    (button) => {

        button.addEventListener(
            "click",
            () => {

                sizeButtons.forEach(
                    (item) => {

                        item.classList.remove("active");

                    }
                );


                button.classList.add("active");


                selectedSize =
                    button.dataset.size;

            }
        );

    }
);



/* ==============================
   QUANTITY
============================== */

const quantityElement =
    document.getElementById("quantity");

const quantityMinus =
    document.getElementById("quantityMinus");

const quantityPlus =
    document.getElementById("quantityPlus");


let quantity = 1;


quantityMinus.addEventListener(
    "click",
    () => {

        if(quantity > 1) {

            quantity--;

            quantityElement.textContent =
                quantity;

        }

    }
);


quantityPlus.addEventListener(
    "click",
    () => {

        quantity++;

        quantityElement.textContent =
            quantity;

    }
);





</script>
<script>
const shareButton = document.getElementById("shareButton");

if (shareButton) {

    shareButton.addEventListener("click", async () => {

        const shareUrl = window.location.href;

        const shareData = {
            title: productData.name + " — NDELETIC",
            text: "Découvre cette pièce NDELETIC.",
            url: shareUrl
        };

        /* =========================
           PARTAGE NATIF
        ========================= */

        if (
            navigator.share &&
            navigator.canShare &&
            navigator.canShare(shareData)
        ) {

            try {

                await navigator.share(shareData);

                return;

            } catch (error) {

                // L'utilisateur a simplement fermé
                // le menu de partage.

                if (error.name === "AbortError") {
                    return;
                }

            }
        }


        /* =========================
           FALLBACK : COPIER LE LIEN
        ========================= */

        try {

            await navigator.clipboard.writeText(shareUrl);

            shareButton.innerHTML = `
                <i data-lucide="check"></i>
            `;

            lucide.createIcons();

            shareButton.setAttribute(
                "aria-label",
                "Lien copié"
            );

            setTimeout(() => {

                shareButton.innerHTML = `
                    <i data-lucide="share-2"></i>
                `;

                lucide.createIcons();

                shareButton.setAttribute(
                    "aria-label",
                    "Partager cet article"
                );

            }, 1800);


        } catch (error) {

            /* =========================
               DERNIER FALLBACK
            ========================= */

            const temporaryInput =
                document.createElement("input");

            temporaryInput.value = shareUrl;

            document.body.appendChild(temporaryInput);

            temporaryInput.select();
            temporaryInput.setSelectionRange(
                0,
                99999
            );

            document.execCommand("copy");

            temporaryInput.remove();


            shareButton.innerHTML = `
                <i data-lucide="check"></i>
            `;

            lucide.createIcons();

            setTimeout(() => {

                shareButton.innerHTML = `
                    <i data-lucide="share-2"></i>
                `;

                lucide.createIcons();

            }, 1800);

        }

    });

}
</script>
<script>

/* =========================================================
   PANIER NDELETIC
========================================================= */


/* =========================================================
   ELEMENTS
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

const addCartButton = document.getElementById("addCart");


/* =========================================================
   RECUPERER LE PANIER
========================================================= */

function getCart() {

    try {

        return JSON.parse(
            localStorage.getItem("ndeletic_cart")
        ) || [];

    } catch (error) {

        console.error(
            "Erreur panier :",
            error
        );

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
   COMPTEUR PANIER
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

        cartCount.textContent =
            totalQuantity;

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


    /* -----------------------------
       PANIER VIDE
    ----------------------------- */

    if (cart.length === 0) {

        cartItems.innerHTML = "";

        cartEmpty.style.display = "flex";

        cartFooter.style.display = "none";

        updateCartCount();

        return;

    }


    /* -----------------------------
       PANIER NON VIDE
    ----------------------------- */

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


    /* -----------------------------
       TOTAL
    ----------------------------- */

    cartTotal.textContent =
        formatPrice(total) + " FCFA";


    lucide.createIcons();

    updateCartCount();

}


/* =========================================================
   AJOUTER AU PANIER
========================================================= */

if (addCartButton) {

    addCartButton.addEventListener(
        "click",
        function() {


            /* -------------------------
               RECUPERATION
            ------------------------- */

            let cart = getCart();


            /* -------------------------
               NOUVEL ARTICLE
            ------------------------- */

            const product = {

                id: productData.id,

                name: productData.name,

                price: Number(productData.price),

                image: productData.image,

                size: selectedSize,

                quantity: Number(quantity)

            };


            console.log(
                "Produit ajouté :",
                product
            );


            /* -------------------------
               EXISTE DEJA ?
            ------------------------- */

            const existingProduct =
                cart.find(
                    item =>
                        Number(item.id) ===
                            Number(product.id)
                        &&
                        item.size ===
                            product.size
                );


            if (existingProduct) {

                existingProduct.quantity +=
                    product.quantity;

            } else {

                cart.push(product);

            }


            /* -------------------------
               SAUVEGARDE
            ------------------------- */

            saveCart(cart);


            /* -------------------------
               AFFICHER
            ------------------------- */

            renderCart();


            /* -------------------------
               BOUTON
            ------------------------- */

            const originalContent =
                addCartButton.innerHTML;


            addCartButton.innerHTML = `

                <span>
                    AJOUTÉ AU PANIER
                </span>

                <i data-lucide="check"></i>

            `;


            lucide.createIcons();


            setTimeout(
                () => {

                    addCartButton.innerHTML =
                        originalContent;

                    lucide.createIcons();

                },
                1800
            );


        }
    );

}


/* =========================================================
   ACTIONS DU PANIER
========================================================= */

cartItems.addEventListener(
    "click",
    function(event) {


        const button =
            event.target.closest(
                "[data-action]"
            );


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


        /* -------------------------
           PLUS
        ------------------------- */

        if (action === "increase") {

            cart[index].quantity++;

        }


        /* -------------------------
           MOINS
        ------------------------- */

        if (action === "decrease") {

            cart[index].quantity--;

            if (
                cart[index].quantity <= 0
            ) {

                cart.splice(index, 1);

            }

        }


        /* -------------------------
           SUPPRIMER
        ------------------------- */

        if (action === "remove") {

            cart.splice(index, 1);

        }


        saveCart(cart);

        renderCart();

    }
);


/* =========================================================
   OUVRIR PANIER
========================================================= */

function openCart() {

    renderCart();

    cartDrawer.classList.add("open");

    cartOverlay.classList.add("open");

    document.body.style.overflow =
        "hidden";

}


/* =========================================================
   FERMER PANIER
========================================================= */

function closeCart() {

    cartDrawer.classList.remove("open");

    cartOverlay.classList.remove("open");

    document.body.style.overflow =
        "";

}


/* =========================================================
   BOUTON PANIER
========================================================= */

cartButton.addEventListener(
    "click",
    openCart
);


/* =========================================================
   FERMETURE
========================================================= */

cartClose.addEventListener(
    "click",
    closeCart
);


cartOverlay.addEventListener(
    "click",
    closeCart
);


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
</body>

</html>