<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Découvre l'univers NDELETIC : culture urbaine, élégance intemporelle et art de vivre.">
<title>NDELETIC — Notre univers</title>
<link rel="icon" type="image/png" href="img/icoo.png">
<link rel="stylesheet" href="css/home.css">
<link rel="stylesheet" href="css/notre_univers.css">
<script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

<!-- HEADER PRINCIPAL : STRUCTURE CONSERVÉE -->
<header class="main-header" id="mainHeader">
    <button class="header-button menu-button" id="menuButton" aria-label="Ouvrir le menu">
        <i data-lucide="align-left"></i>
    </button>
    <a href="home.php" class="header-logo" aria-label="NDELETIC, accueil">
        <span class="logo-3d">
            <img class="logo-face logo-front" src="img/logo.png" alt="NDELETIC">
            <img class="logo-face logo-back" src="img/logo.png" alt="" aria-hidden="true">
        </span>
    </a>
    <button class="header-button cart-button" id="cartButton" aria-label="Ouvrir le panier">
        <i data-lucide="handbag"></i>
        <span class="cart-count">0</span>
    </button>
</header>

<!-- PANIER DRAWER -->
<div class="cart-overlay" id="cartOverlay"></div>

<aside class="cart-drawer" id="cartDrawer">
    <div class="cart-header">
        <h2>PANIER</h2>
        <button class="cart-close" id="cartClose" aria-label="Fermer le panier">
            <i data-lucide="x"></i>
        </button>
    </div>

    <div class="cart-content" id="cartContent">
        <div class="cart-empty" id="cartEmpty">
            <i data-lucide="shopping-bag"></i>
            <p>Votre panier est vide.</p>
        </div>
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

<!-- CHECKOUT -->
<div class="checkout-overlay" id="checkoutOverlay"></div>

<section class="checkout-panel" id="checkoutPanel">
    <div class="checkout-top">
        <div><h2>FINALISER LA COMMANDE</h2></div>
        <button type="button" id="checkoutClose" class="checkout-close">
            <i data-lucide="x"></i>
        </button>
    </div>

    <form id="checkoutForm">
        <div class="checkout-block">
            <div class="checkout-heading"><h3>VOS INFORMATIONS</h3></div>
            <div class="checkout-fields">
                <div class="checkout-field">
                    <label for="checkoutNom">Nom complet</label>
                    <input type="text" id="checkoutNom" name="nom" placeholder="Votre nom" required>
                </div>
                <div class="checkout-field">
                    <label for="checkoutWhatsapp">WhatsApp</label>
                    <input type="tel" id="checkoutWhatsapp" name="whatsapp" placeholder="06 XX XX XX XX" required>
                </div>
                <div class="checkout-field">
                    <label for="checkoutVille">Ville</label>
                    <input type="text" id="checkoutVille" name="ville" placeholder="Brazzaville" required>
                </div>
                <div class="checkout-field checkout-full">
                    <label for="checkoutAdresse">Adresse</label>
                    <textarea id="checkoutAdresse" name="adresse" rows="3" placeholder="Quartier, rue, repère..." required></textarea>
                </div>
                <div class="checkout-field checkout-full">
                    <label for="checkoutInstruction">Note de livraison <small>facultatif</small></label>
                    <textarea id="checkoutInstruction" name="instruction_livraison" rows="2" placeholder="Ex : appeler avant d'arriver..."></textarea>
                </div>
            </div>
        </div>

        <div class="checkout-block">
            <div class="checkout-heading"><h3>VOTRE COMMANDE</h3></div>
            <div id="checkoutSummary"></div>
            <div class="checkout-total">
                <span>TOTAL</span>
                <strong id="checkoutTotal">0 FCFA</strong>
            </div>
        </div>

        <button type="submit" class="checkout-submit" id="checkoutSubmit">
            <span>CONFIRMER & ENVOYER SUR WHATSAPP</span>
            <i data-lucide="arrow-up-right"></i>
        </button>

        <p class="checkout-info">
            Votre commande sera enregistrée puis vous serez redirigé
            vers WhatsApp pour la confirmation.
        </p>
    </form>
</section>
<!-- MENU PRINCIPAL -->
<div class="menu-overlay" id="menuOverlay">
    <div class="menu-content">
        <button class="menu-close" id="menuClose" aria-label="Fermer le menu"><i data-lucide="x"></i></button>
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

<main class="universe-page universe-page-compact">
    <section class="universe-hero">
        <div class="universe-hero-grain" aria-hidden="true"></div>
      
        <div class="universe-hero-content">
            <h1 style="font-size:35px" >Notre Univers</h1> <br>
            <p >Chez NDELETIC, nous ne créons pas seulement des vêtements. Nous bâtissons une vision : celle d’une jeunesse ambitieuse, créative et connectée.</p>
            <p>Inspirée de la mode urbaine, notre marque fusionne élégance, culture locale, énergie diasporique et esthétique streetwear. Chaque pièce porte un récit, une attitude, une appartenance.</p>
            <p class="universe-hero-copy">Une vision. Une identité. Une manière de vivre.</p>
           
        </div>

    </section>



    <section class="universe-code" id="pourquoi-ndeletic">

        <div class="universe-code-copy">
            <h2 style="font-size:20px" >Pourquoi Ndeletic ?</h2>
            <h2><span>Une manière d’être.</span></h2>
            <p>« NDELETIC vient du mot “ndele”, une expression populaire de chez nous, qui traduit une manière d’être, une allure, un confort et une elegance propre à notre génération. »</p>
            <p>C’est une signature culturelle que nous transformons en art à porter.</p>
            
        </div>
    </section>


</main>

<footer class="site-footer">
    <div class="footer-grid">
        
        <div class="footer-links"><h4>SHOP</h4><a href="home.php#shop">Collections</a><a href="home.php#shop">Nouveautés</a><a href="home.php#shop">Toutes les pièces</a></div>
        <div class="footer-links"><h4>À PROPOS</h4>            <a href="notre_univers.php">Notre univers</a>
            <a href="home.php#communaute">Communauté</a>
            <a href="communaute.php">Ndeletic FAM</a></div>
        <div class="footer-links" id="contact"><h4>CONTACT</h4><a href="https://www.instagram.com/ndeletic_officiel/" target="_blank" rel="noopener noreferrer">Instagram</a><a href="https://wa.me/24206067006348" target="_blank" rel="noopener noreferrer">WhatsApp</a><a href="mailto:ndeletic.co@gmail.com">Email</a></div>
    </div>
    <div class="footer-bottom"><span>© 2026 NDELETIC</span><span>BRAZZAVILLE, CONGO</span><a href="#" id="backToTop">RETOUR EN HAUT <i data-lucide="arrow-up"></i></a></div>
</footer>

<script>
lucide.createIcons();

/* ============ MENU ============ */
const menuButton = document.getElementById("menuButton");
const menuClose = document.getElementById("menuClose");
const menuOverlay = document.getElementById("menuOverlay");
const mainHeader = document.getElementById("mainHeader");

function closeMenu() {
    menuOverlay.classList.remove("open");
    document.body.style.overflow = "";
}
menuButton?.addEventListener("click", () => {
    menuOverlay.classList.add("open");
    document.body.style.overflow = "hidden";
});
menuClose?.addEventListener("click", closeMenu);
menuOverlay?.addEventListener("click", e => { if (e.target === menuOverlay) closeMenu(); });
menuOverlay?.querySelectorAll("a").forEach(a => a.addEventListener("click", closeMenu));

/* ============ HEADER ============ */
function updateHeader() {
    mainHeader?.classList.toggle("scrolled", window.scrollY > 30);
}
window.addEventListener("scroll", updateHeader, { passive: true });
updateHeader();

document.getElementById("backToTop")?.addEventListener("click", e => {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: "smooth" });
});

/* ============ PANIER ============ */
const cartButton  = document.getElementById("cartButton");
const cartDrawer  = document.getElementById("cartDrawer");
const cartOverlay = document.getElementById("cartOverlay");
const cartClose   = document.getElementById("cartClose");
const cartEmpty   = document.getElementById("cartEmpty");
const cartItems   = document.getElementById("cartItems");
const cartFooter  = document.getElementById("cartFooter");
const cartTotal   = document.getElementById("cartTotal");
const cartCount   = document.querySelector(".cart-count");

function getCart() {
    try {
        const value = JSON.parse(localStorage.getItem("ndeletic_cart")) || [];
        return Array.isArray(value) ? value : [];
    } catch (error) {
        console.error("Erreur panier :", error);
        return [];
    }
}

function saveCart(cart) {
    localStorage.setItem("ndeletic_cart", JSON.stringify(cart));
}

function formatPrice(price) {
    return new Intl.NumberFormat("fr-FR").format(price);
}

function escapeHtml(value) {
    return String(value ?? "")
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function updateCartCount() {
    const totalQuantity = getCart().reduce((t, item) => t + Number(item.quantity), 0);
    if (cartCount) {
        cartCount.textContent = totalQuantity;
        cartCount.style.display = totalQuantity > 0 ? "flex" : "none";
    }
}

function renderCart() {
    const cart = getCart();

    if (cart.length === 0) {
        cartItems.innerHTML = "";
        cartEmpty.style.display = "flex";
        cartFooter.style.display = "none";
        updateCartCount();
        return;
    }

    cartEmpty.style.display = "none";
    cartFooter.style.display = "block";

    let total = 0;

    cartItems.innerHTML = cart.map((item, index) => {
        const price = Number(item.price);
        const quantity = Number(item.quantity);
        const itemTotal = price * quantity;
        total += itemTotal;

        return `
            <div class="cart-item" data-index="${index}">
                <div class="cart-item-image">
                    <img src="img/${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}">
                </div>
                <div class="cart-item-info">
                    <div class="cart-item-top">
                        <div>
                            <h3>${escapeHtml(item.name)}</h3>
                            <span class="cart-item-size">Taille : ${escapeHtml(item.size)}</span>
                            <span class="cart-item-unit-price">${formatPrice(item.price)} FCFA</span>
                        </div>
                        <button type="button" class="cart-remove" data-action="remove" data-index="${index}" aria-label="Supprimer">
                            <i data-lucide="trash-2"></i>
                        </button>
                    </div>
                    <div class="cart-item-bottom">
                        <div class="cart-quantity">
                            <button type="button" data-action="decrease" data-index="${index}" aria-label="Diminuer">
                                <i data-lucide="minus"></i>
                            </button>
                            <span>${quantity}</span>
                            <button type="button" data-action="increase" data-index="${index}" aria-label="Augmenter">
                                <i data-lucide="plus"></i>
                            </button>
                        </div>
                        <strong class="cart-item-price">${formatPrice(itemTotal)} FCFA</strong>
                    </div>
                </div>
            </div>`;
    }).join("");

    cartTotal.textContent = formatPrice(total) + " FCFA";
    lucide.createIcons();
    updateCartCount();
}

cartItems.addEventListener("click", function (event) {
    const button = event.target.closest("[data-action]");
    if (!button) return;

    const index = Number(button.dataset.index);
    const action = button.dataset.action;
    const cart = getCart();

    if (!cart[index]) return;

    if (action === "increase") cart[index].quantity++;

    if (action === "decrease") {
        cart[index].quantity--;
        if (cart[index].quantity <= 0) cart.splice(index, 1);
    }

    if (action === "remove") cart.splice(index, 1);

    saveCart(cart);
    renderCart();
});

function openCart() {
    renderCart();
    cartDrawer.classList.add("open");
    cartOverlay.classList.add("open");
    document.body.style.overflow = "hidden";
}

function closeCart() {
    cartDrawer?.classList.remove("open");
    cartOverlay?.classList.remove("open");
    if (!menuOverlay.classList.contains("open")) document.body.style.overflow = "";
}

cartButton?.addEventListener("click", openCart);
cartClose?.addEventListener("click", closeCart);
cartOverlay?.addEventListener("click", closeCart);

/* Synchronisation si le panier change dans un autre onglet */
window.addEventListener("storage", renderCart);

renderCart();

/* ============ CHECKOUT ============ */
const checkoutButton  = document.getElementById("checkoutButton");
const checkoutPanel   = document.getElementById("checkoutPanel");
const checkoutOverlay = document.getElementById("checkoutOverlay");
const checkoutClose   = document.getElementById("checkoutClose");
const checkoutForm    = document.getElementById("checkoutForm");
const checkoutSummary = document.getElementById("checkoutSummary");
const checkoutTotal   = document.getElementById("checkoutTotal");
const checkoutSubmit  = document.getElementById("checkoutSubmit");

function formatCheckoutPrice(price) {
    return Number(price).toLocaleString("fr-FR") + " FCFA";
}

function renderCheckoutSummary() {
    const cart = getCart();
    checkoutSummary.innerHTML = "";
    let total = 0;

    cart.forEach(item => {
        const price = Number(item.price);
        const quantity = Number(item.quantity);
        const lineTotal = price * quantity;
        total += lineTotal;

        const product = document.createElement("div");
        product.className = "checkout-product";
        product.innerHTML = `
            <div class="checkout-product-image">
                <img src="img/${escapeHtml(item.image)}" alt="${escapeHtml(item.name)}">
            </div>
            <div class="checkout-product-info">
                <strong>${escapeHtml(item.name)}</strong>
                <span>Taille : ${escapeHtml(item.size)}</span>
                <span>${quantity} × ${formatCheckoutPrice(price)}</span>
            </div>
            <strong class="checkout-product-total">${formatCheckoutPrice(lineTotal)}</strong>`;
        checkoutSummary.appendChild(product);
    });

    checkoutTotal.textContent = formatCheckoutPrice(total);
}

function openCheckout() {
    if (!getCart().length) {
        alert("Votre panier est vide.");
        return;
    }
    renderCheckoutSummary();
    checkoutPanel.classList.add("open");
    checkoutOverlay.classList.add("open");
    document.body.style.overflow = "hidden";
    lucide.createIcons();
}

function closeCheckout() {
    checkoutPanel.classList.remove("open");
    checkoutOverlay.classList.remove("open");
    // le panier reste ouvert en dessous : on garde le scroll bloqué
    if (!cartDrawer.classList.contains("open")) document.body.style.overflow = "";
}

checkoutButton?.addEventListener("click", openCheckout);
checkoutClose?.addEventListener("click", closeCheckout);
checkoutOverlay?.addEventListener("click", closeCheckout);

checkoutForm?.addEventListener("submit", async function (event) {
    event.preventDefault();

    const cart = getCart();
    if (!cart.length) {
        alert("Votre panier est vide.");
        return;
    }

    const formData = new FormData(checkoutForm);
    const data = {
        nom: formData.get("nom"),
        whatsapp: formData.get("whatsapp"),
        ville: formData.get("ville"),
        adresse: formData.get("adresse"),
        code_promo: formData.get("code_promo"),
        instruction_livraison: formData.get("instruction_livraison"),
        panier: cart
    };

    checkoutSubmit.disabled = true;
    checkoutSubmit.innerHTML = `<span>ENREGISTREMENT...</span>`;

    try {
        const response = await fetch("api/creer_commande.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!result.success) {
            throw new Error(result.message || "Impossible d'enregistrer la commande.");
        }

        let message = "*NDELETIC — NOUVELLE COMMANDE*\n\n";
        message += "Commande : *#" + result.numero_commande + "*\n\n";

        message += "*CLIENT*\n";
        message += "Nom : " + data.nom + "\n";
        message += "WhatsApp : " + data.whatsapp + "\n";
        message += "Ville : " + data.ville + "\n";
        message += "Adresse : " + data.adresse + "\n";

        if (data.instruction_livraison) {
            message += "Note : " + data.instruction_livraison + "\n";
        }

        message += "\n*COMMANDE*\n";

        cart.forEach(function (item) {
            const price = Number(item.price);
            const quantity = Number(item.quantity);

            message += "\n• *" + item.name + "*\n";
            message += "Taille : " + item.size + "\n";
            message += "Quantité : " + quantity + "\n";
            message += "Prix unitaire : " + formatCheckoutPrice(price) + "\n";
            message += "Total : " + formatCheckoutPrice(price * quantity) + "\n";
        });

        if (data.code_promo) {
            message += "\nCode promo : " + data.code_promo + "\n";
        }

        message += "\n*TOTAL : " + formatCheckoutPrice(result.total) + "*";
        message += "\n\nMerci pour votre commande.";
        message += "\n*NDELETIC — The art of living.*";

        const whatsappURL = "https://wa.me/242067006348?text=" + encodeURIComponent(message);

        localStorage.removeItem("ndeletic_cart");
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
        console.error("Erreur commande :", error);
        alert(error.message);

        checkoutSubmit.disabled = false;
        checkoutSubmit.innerHTML = `
            <span>CONFIRMER & ENVOYER SUR WHATSAPP</span>
            <i data-lucide="arrow-up-right"></i>`;
        lucide.createIcons();
    }
});

/* ============ ÉCHAP ============ */
document.addEventListener("keydown", e => {
    if (e.key !== "Escape") return;

    if (checkoutPanel.classList.contains("open")) {
        closeCheckout();
    } else if (cartDrawer.classList.contains("open")) {
        closeCart();
    } else {
        closeMenu();
    }
});
</script>
</body>
</html>
