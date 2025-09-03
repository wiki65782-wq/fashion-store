<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Your Cart</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f2f2f2;
      padding: 30px;
      color: #333;
    }

    h1 {
      text-align: center;
      margin-bottom: 40px;
      font-size: 28px;
      color: #222;
    }

    .cart-container {
      max-width: 1000px;
      margin: auto;
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }

    .cart-item {
      display: flex;
      align-items: center;
      border-bottom: 1px solid #eee;
      padding: 20px 0;
      transition: background 0.3s ease;
    }

    .cart-item:hover {
      background: #fafafa;
    }

    .cart-item img {
      width: 100px;
      border-radius: 8px;
      margin-right: 20px;
      object-fit: cover;
    }

    .cart-details {
      flex: 1;
    }

    .cart-details h3 {
      margin-bottom: 6px;
      font-size: 18px;
      color: #111;
    }

    .cart-details p {
      font-size: 14px;
      margin: 4px 0;
      color: #555;
    }

    .cart-actions {
      text-align: right;
    }

    .remove-btn {
      background: #c00;
      color: #fff;
      border: none;
      padding: 6px 12px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 13px;
      transition: background 0.3s ease;
    }

    .remove-btn:hover {
      background: #a00;
    }

    .total {
      text-align: right;
      font-size: 20px;
      margin-top: 30px;
      font-weight: bold;
      color: #222;
    }

    .checkout-section {
      margin-top: 40px;
    }

    .checkout-section textarea {
      width: 100%;
      padding: 12px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 14px;
      resize: vertical;
    }

    .checkout-section label {
      font-size: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 20px;
      color: #444;
    }

    .checkout-btn {
      background: #28a745;
      color: #fff;
      border: none;
      padding: 14px 24px;
      font-size: 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: background 0.3s ease;
    }

    .checkout-btn:hover {
      background: #218838;
    }
    .note-field {
  position: relative;
  margin-bottom: 20px;
}

.note-field textarea {
  width: 100%;
  padding: 16px 12px 12px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 14px;
  resize: vertical;
  background: #fff;
  transition: border-color 0.3s ease;
}

.note-field textarea:focus {
  border-color: #28a745;
  outline: none;
}

.note-field label {
  position: absolute;
  top: 14px;
  left: 12px;
  font-size: 14px;
  color: #777;
  pointer-events: none;
  transition: all 0.2s ease;
}

.note-field textarea:focus + label,
.note-field textarea:not(:placeholder-shown) + label {
  top: -10px;
  left: 10px;
  font-size: 12px;
  background: #fff;
  padding: 0 4px;
  color: #28a745;
}


    .empty {
      text-align: center;
      font-size: 16px;
      color: #777;
      margin-top: 50px;
    }

    @media (max-width: 768px) {
      .cart-item {
        flex-direction: column;
        align-items: flex-start;
      }

      .cart-actions {
        width: 100%;
        margin-top: 10px;
        text-align: left;
      }

      .total {
        text-align: left;
      }

      .checkout-section {
        text-align: left;
      }
    }
  </style>
</head>
<body>

  <h1>Your Shopping Cart</h1>
  <div class="cart-container" id="cart-container">
    <!-- Cart items will be injected here -->
  </div>

  



  <script>
    function renderCart() {
      const cart = JSON.parse(localStorage.getItem('cart')) || [];
      const container = document.getElementById('cart-container');
      container.innerHTML = '';

      if (cart.length === 0) {
        container.innerHTML = '<p class="empty">Your cart is empty.</p>';
        return;
      }

      let total = 0;

      cart.forEach((item, index) => {
        const subtotal = item.price * item.quantity;
        total += subtotal;

        const div = document.createElement('div');
        div.className = 'cart-item';
        div.innerHTML = `
          <img src="${item.image}" alt="${item.name}">
          <div class="cart-details">
            <h3>${item.name}</h3>
            <p>Size: ${item.size}</p>
            <p>Quantity: ${item.quantity}</p>
            <p>Price: PKR ${item.price.toLocaleString()}</p>
            <p>Subtotal: PKR ${subtotal.toLocaleString()}</p>
          </div>
          <div class="cart-actions">
            <button class="remove-btn" onclick="removeItem(${index})">Remove</button>
          </div>
        `;
        container.appendChild(div);
      });

      const totalDiv = document.createElement('div');
      totalDiv.className = 'total';
      totalDiv.textContent = `Total: PKR ${total.toLocaleString()}`;
      container.appendChild(totalDiv);

      const checkoutDiv = document.createElement('div');
      checkoutDiv.className = 'checkout-section';
      checkoutDiv.innerHTML = `
         <textarea id="order-note" required></textarea>
  <label for="order-note">Add order notes (e.g. delivery instructions)</label>
        <label><input type="checkbox" required /> I agree to the terms and conditions</label>
       <a href="<?php echo e(route('checkout')); ?>">
  <button class="checkout-btn">Proceed to Checkout</button>
</a>

      `;
      container.appendChild(checkoutDiv);
    }

    function removeItem(index) {
      let cart = JSON.parse(localStorage.getItem('cart')) || [];
      cart.splice(index, 1);
      localStorage.setItem('cart', JSON.stringify(cart));
      renderCart();
    }

    function checkout() {
      alert('Checkout process initiated. (This is a placeholder)');
      // You can redirect to a payment page or trigger backend logic here
    }

    document.addEventListener('DOMContentLoaded', renderCart);
  </script>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\best\resources\views/cart.blade.php ENDPATH**/ ?>