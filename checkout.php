<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout - Let's Go Hike</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    .checkout-form {
      max-width: 600px;
      margin: 50px auto;
      padding: 30px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    }
    .checkout-form h2 {
      text-align: center;
      margin-bottom: 20px;
      color: #c85a7a;
    }
    .checkout-form label {
      display: block;
      margin-bottom: 6px;
      font-weight: 600;
    }
    .checkout-form input, .checkout-form textarea {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: 2px solid #ddd;
      border-radius: 8px;
    }
    .checkout-form button {
      width: 100%;
      padding: 12px;
      background: linear-gradient(135deg, #8fbc8f, #5a9f5a);
      border: none;
      border-radius: 8px;
      color: white;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
    }
    .checkout-form button:hover {
      background: linear-gradient(135deg, #a0c9a0, #6ab06a);
    }
    .success-message {
      padding: 20px;
      margin: 20px auto;
      background: #d4edda;
      color: #155724;
      border: 2px solid #c3e6cb;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      text-align: center;
    }
  </style>
</head>
<body>
  <form class="checkout-form" id="checkoutForm">
    <h2>Checkout</h2>
    <label for="fullname">Full Name</label>
    <input type="text" id="fullname" name="fullname" required>

    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>

    <label for="address">Address</label>
    <textarea id="address" name="address" rows="3" required></textarea>

    <label for="phone">Phone</label>
    <input type="text" id="phone" name="phone" required>

    <!-- Champ caché pour passer le panier -->
    <input type="hidden" id="cartData" name="cartData">

    <button type="submit">Place Order</button>
  </form>

  <script>
    // Récupérer le panier de LocalStorage
    const cart = localStorage.getItem('cart') || '[]';
    document.getElementById('cartData').value = cart;

    // Gestion de la soumission
    document.getElementById('checkoutForm').addEventListener('submit', function(event) {
      event.preventDefault(); // empêcher rechargement

      const name = document.getElementById('fullname').value;
      const email = document.getElementById('email').value;

      // Créer message de succès
      const msg = document.createElement('div');
      msg.className = 'success-message';
      msg.innerHTML = `
        ✅ Merci <strong>${name}</strong> !<br>
        Votre commande a été <strong>bien effectuée</strong> 🎉<br>
        Une confirmation sera envoyée à <strong>${email}</strong>.<br><br>
        ⏳ Redirection vers nos produits...
      `;

      // Remplacer le formulaire par le message
      const form = document.getElementById('checkoutForm');
      form.parentNode.replaceChild(msg, form);

      // Vider le panier
      localStorage.removeItem('cart');

      // Rediriger après 3 secondes
      setTimeout(() => {
        window.location.href = "produit.php";
      }, 3000);
    });
  </script>
</body>
</html>
