<?php
require 'config.php';

try {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Products - Let's Go Hike</title>
    <meta content="width=1024, initial-scale=1.0" name="viewport">
    <link rel="stylesheet" href="style.css">
    <style>
/* Style du bouton panier adapté au thème randonnée */
.cart-btn {
    background: linear-gradient(135deg, #c85a7a, #a84768);
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 25px;
    cursor: pointer;
    font-size: 16px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(200, 90, 122, 0.3);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    float: left;
    margin-left: -10px;
    margin-top: -5px;
}

.cart-btn:hover { 
    background: linear-gradient(135deg, #d66b8a, #b85178);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(200, 90, 122, 0.4);
}

#cart-count {
    background: #e53e3e;
    color: white;
    border-radius: 50%;
    padding: 4px 8px;
    font-size: 12px;
    font-weight: bold;
    margin-left: 8px;
    min-width: 20px;
    text-align: center;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.1); }
    100% { transform: scale(1); }
}

/* Panneau panier coulissant */
.cart {
    position: fixed;
    top: 0;
    right: -420px;
    width: 380px;
    height: 100%;
    background: linear-gradient(180deg, #f7f4f1 0%, #ffffff 100%);
    box-shadow: -5px 0 25px rgba(0, 0, 0, 0.2);
    padding: 0;
    transition: right 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    display: flex;
    flex-direction: column;
    z-index: 9999;
    border-left: 3px solid #c85a7a;
}

.cart.open { 
    right: 0;
}

/* Header du panier */
.cart h2 { 
    margin: 0;
    padding: 25px 20px;
    background: linear-gradient(135deg, #c85a7a, #a84768);
    color: white;
    font-size: 24px;
    font-weight: 700;
    text-align: center;
    text-transform: uppercase;
    letter-spacing: 1px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

/* Contenu du panier */
.cart-content {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
}

/* Items du panier */
.cart-item {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 15px 0;
    border-bottom: 2px solid #f0ebe6;
    transition: all 0.3s ease;
}

.cart-item:hover {
    background: rgba(200, 90, 122, 0.05);
    border-radius: 8px;
    padding-left: 10px;
    padding-right: 10px;
}

.cart-item img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    border: 2px solid #f0ebe6;
}

.cart-item .meta { 
    flex: 1;
    font-family: 'Segoe UI', sans-serif;
}

.cart-item .meta h4 {
    margin: 0 0 5px 0;
    color: #333;
    font-size: 16px;
    font-weight: 600;
}

.cart-item .meta p {
    margin: 0;
    color: #c85a7a;
    font-weight: 700;
    font-size: 15px;
}

.cart-item input[type="number"] {
    width: 70px;
    padding: 8px;
    border: 2px solid #e2d5d0;
    border-radius: 8px;
    text-align: center;
    font-weight: 600;
    background: #faf8f6;
    transition: all 0.3s ease;
}

.cart-item input[type="number"]:focus {
    outline: none;
    border-color: #c85a7a;
    background: white;
    box-shadow: 0 0 0 3px rgba(200, 90, 122, 0.1);
}

/* Bouton fermer */
.close-cart {
    background: none;
    border: none;
    font-size: 28px;
    cursor: pointer;
    position: absolute;
    top: 20px;
    right: 20px;
    color: white;
    transition: all 0.3s ease;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.close-cart:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: rotate(90deg);
}

/* Footer du panier */
.cart-footer {
    padding: 20px;
    background: #faf8f6;
    border-top: 2px solid #e2d5d0;
    margin-top: auto;
}

.cart-total {
    font-size: 20px;
    font-weight: 700;
    color: #333;
    text-align: center;
    margin-bottom: 15px;
    padding: 15px;
    background: white;
    border-radius: 10px;
    border: 2px solid #c85a7a;
}

.checkout-btn {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #8fbc8f, #5a9f5a);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(143, 188, 143, 0.3);
}

.checkout-btn:hover {
    background: linear-gradient(135deg, #a0c9a0, #6ab06a);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(143, 188, 143, 0.4);
}

/* Panier vide */
.empty-cart {
    text-align: center;
    padding: 40px 20px;
    color: #999;
}

.empty-cart i {
    font-size: 48px;
    color: #c85a7a;
    margin-bottom: 15px;
    display: block;
}

/* Overlay pour fermer le panier */
.cart-overlay {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.5);
    z-index: 9998;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
}

.cart-overlay.active {
    opacity: 1;
    visibility: visible;
}

/* Responsive */
@media (max-width: 480px) {
    .cart {
        width: 100%;
        right: -100%;
    }
    
    .cart-btn {
        padding: 10px 16px;
        font-size: 14px;
        margin-left: 10px;
    }
}
    </style>
</head>
<body>
<section class="hero-section">
    <header>
        <div class="logo">
            <img alt="Logo" src="images/logo.png">
        </div>
        <nav>
            <ul>
                <li><a href="acceuil.php">HOME</a></li>
                
                <li><a href="promo.php">PROMO</a></li>
                <li><a href="about.php">ABOUT</a></li>
                <li><a href="contact.php">CONTACT</a></li>
            </ul>
        </nav>
        <button class="cart-btn" onclick="toggleCart(true)">
        🛒 Cart <span id="cart-count">0</span>
    </button>
        <!-- Shopping Cart -->
<div class="cart" id="cart">
    <button class="close-cart" onclick="toggleCart(false)">×</button>
    <h2>Shopping Cart</h2>
    <ul id="cart-items" style="list-style:none; padding:0; margin:0;"></ul>
    <div class="total" id="cart-total" style="margin-top:12px; font-weight:bold;">Total: $0</div>
    <div style="display:flex; gap:8px; margin-top:12px;">
      <button onclick="checkout()">Checkout</button>
      <button onclick="clearCart()" style="background-color: #ff6b6b; border-color: #ff6b6b;">Clear Cart</button>
    </div>
</div>
    </header>
    <div class="hero-content">
        <div class="hero-left">
            <h1>OUR PRODUCTS</h1>
            <p>Discover our premium hiking equipment collection. High-quality gear for your mountain adventures.</p>
            <button onclick="scrollToProducts()">VIEW PRODUCTS</button>
        </div>
    </div>
</section>

<!-- PRODUCTS SECTION -->
<section class="products-section" id="products">
    <h2>HIKING EQUIPMENT</h2>


   

    <div class="products">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="product">
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['NAME']); ?>">
                    <h3><?php echo htmlspecialchars($product['NAME']); ?></h3>
                    <p class="description"><?php echo htmlspecialchars($product['description']); ?></p>
                    <p class="price"><strong>$<?php echo number_format($product['price'], 2); ?></strong></p>
                    <a href="product_details.php?id=<?php echo htmlspecialchars($product['id']); ?>">
                        
                    </a>
                    <!-- On garde ton bouton tel quel, on le branche en JS -->
                    <button class="add-to-cart-btn" data-product-id="<?php echo htmlspecialchars($product['id']); ?>">
                        Add to Cart
                    </button>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
    </div>
</section>



<!-- SUBSCRIBE -->
<section class="subscribe-section">
    <div class="subscribe-bg"></div>
    <h2>SUBSCRIBE</h2>
    <p class="subscribe-desc">
        Get the latest news about our products and exclusive offers directly in your inbox.
    </p>
    <form class="subscribe-form" onsubmit="return false;">
        <input placeholder="Your Email" required type="email">
        <button type="submit">SUBSCRIBE</button>
    </form>
</section>

<!-- FOOTER (inchangé) -->
<footer>
    <div class="footer-container">
        <div class="footer-col">
            <div class="footer-title">Title Here</div>
            <div class="footer-desc">
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aliquam erat sit amet, massa, eu, dictumst
                wisi, eu, dictumst wisi.
            </div>
            <div class="footer-socials">
                <a href="#"><img alt="Facebook" src="images/icon instq.png"></a>
                <a href="#"><img alt="Twitter" src="images/Facebook.png"></a>
                <a href="#"><img alt="Instagram" src="images/Twitter.png"></a>
                <a href="#"><img alt="YouTube" src="images/WhatsApp.png"></a>
            </div>
        </div>
        <div class="footer-col">
            <div class="footer-list-title">About</div>
            <ul>
                <li><a href="#">History</a></li>
                <li><a href="#">Our Team</a></li>
                <li><a href="#">Brand Guidelines</a></li>
                <li><a href="#">Terms &amp; Condition</a></li>
                <li><a href="#">Privacy Policy</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <div class="footer-list-title">Services</div>
            <ul>
                <li><a href="#">How to Order</a></li>
                <li><a href="#">Our Product</a></li>
                <li><a href="#">Order Status</a></li>
                <li><a href="#">Promo</a></li>
                <li><a href="#">Payment Method</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <div class="footer-list-title">Other</div>
            <ul>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">Help</a></li>
                <li><a href="#">Privacy</a></li>
            </ul>
        </div>
    </div>
</footer>

</body>

<!-- === JS : version 100% LocalStorage, sans PHP d’API === -->
<script>
    function scrollToProducts() {
        document.getElementById('products').scrollIntoView({behavior: 'smooth'});
    }

    /* 1) On fabrique un catalogue JS depuis tes produits PHP */
    <?php
      $prodMap = [];
      foreach ($products as $p) {
        $prodMap[$p['id']] = [
          'id'    => (int)$p['id'],
          'name'  => (string)$p['NAME'],
          'price' => (float)$p['price'],
          'image' => (string)$p['image_url'],
        ];
      }
    ?>
    const PRODUCTS = <?php echo json_encode($prodMap, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE); ?>;

    /* 2) Helpers LocalStorage */
    function _getCart() { return JSON.parse(localStorage.getItem('cart') || '[]'); }
    function _setCart(cart) { localStorage.setItem('cart', JSON.stringify(cart)); }

    /* 3) Fonctions Panier (mêmes noms que les tiennes) */
    function addToCart(productId) {
        const prod = PRODUCTS[productId];
        if (!prod) { alert('Produit introuvable'); return; }

        let cart = _getCart();
        const idx = cart.findIndex(it => it.id === productId);
        if (idx >= 0) {
            cart[idx].quantity += 1;
        } else {
            cart.push({ id: prod.id, name: prod.name, price: prod.price, image: prod.image, quantity: 1 });
        }
        _setCart(cart);
        renderCart();
        toggleCart(true);
    }

    function updateCart(productId, quantity) {
        let q = parseInt(quantity, 10);
        if (isNaN(q) || q < 1) q = 1;

        let cart = _getCart();
        cart = cart.map(it => it.id === productId ? { ...it, quantity: q } : it);
        _setCart(cart);
        renderCart();
    }

    function removeFromCart(productId) {
        const cart = _getCart().filter(it => it.id !== productId);
        _setCart(cart);
        renderCart();
    }

    function clearCart() {
        _setCart([]);
        renderCart();
    }

   function checkout() {
    const cart = _getCart();
    if (!cart.length) {
        alert('Your cart is empty');
        return;
    }
    // Redirection vers checkout.php
    window.location.href = "checkout.php";
}


    function renderCart() {
        const list = document.getElementById('cart-items');
        const totalEl = document.getElementById('cart-total');
        const countEl = document.getElementById('cart-count');
        const cart = _getCart();

        list.innerHTML = '';
        let total = 0;
        let count = 0;

        cart.forEach(item => {
            const li = document.createElement('li');
            li.className = 'cart-item';
            li.innerHTML = `
              <img src="${item.image}" alt="${item.name}">
              <div class="meta">
                <div><strong>${item.name}</strong></div>
                <div>$${item.price.toFixed(2)} × 
                  <input type="number" min="1" value="${item.quantity}" 
                         onchange="updateCart(${item.id}, this.value)">
                </div>
              </div>
              <div>$${(item.price * item.quantity).toFixed(2)}</div>
              <button onclick="removeFromCart(${item.id})">✕</button>
            `;
            list.appendChild(li);

            total += item.price * item.quantity;
            count += item.quantity;
        });

        totalEl.textContent = `Total: $${total.toFixed(2)}`;
        if (countEl) countEl.textContent = count;
    }

    function toggleCart(forceOpen) {
        const c = document.getElementById('cart');
        if (!c) return;
        if (forceOpen === true) return c.classList.add('open');
        if (forceOpen === false) return c.classList.remove('open');
        c.classList.toggle('open');
    }

    /* 4) Brancher les boutons existants + init */
    document.addEventListener('DOMContentLoaded', () => {
        // brancher tous les boutons Add to Cart existants sans toucher au HTML
        document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = parseInt(btn.dataset.productId, 10);
                addToCart(id);
            });
        });

        // Subscribe (grâce) — si tu n'as pas d'API, on fait juste un message
        const form = document.querySelector('.subscribe-form');
        if (form) {
            form.addEventListener('submit', (e) => {
                e.preventDefault();
                const email = form.querySelector('input[type="email"]').value;
                if (!email) return;
                alert('Subscribed: ' + email);
                form.reset();
            });
        }

        // afficher le panier si LocalStorage contient déjà des items
        renderCart();
    });function submitOrder(event) {
    event.preventDefault(); // empêcher le rechargement

    const name = document.getElementById('fullname').value;
    const email = document.getElementById('email').value;
    const cart = _getCart();

    // Message de confirmation
    const msg = document.createElement('div');
    msg.style.padding = "20px";
    msg.style.marginTop = "15px";
    msg.style.background = "#d4edda";
    msg.style.color = "#155724";
    msg.style.border = "2px solid #c3e6cb";
    msg.style.borderRadius = "12px";
    msg.style.fontSize = "16px";
    msg.style.fontWeight = "600";
    msg.style.textAlign = "center";
    msg.innerHTML = `
      ✅ Merci <strong>${name}</strong> !<br>
      Votre commande a été <strong>bien effectuée</strong> 🎉<br>
      Une confirmation vous sera envoyée à <strong>${email}</strong>.
      <br><br>⏳ Redirection vers nos produits...
    `;

    // Remplacer le formulaire par le message
    const checkoutForm = document.getElementById('checkout-form');
    checkoutForm.innerHTML = "";
    checkoutForm.appendChild(msg);

    // Vider le panier
    clearCart();

    // Redirection après 3 secondes
    setTimeout(() => {
        window.location.href = "produit.php";
    }, 3000);
}

</script>
</html>
