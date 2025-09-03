<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Checkout - Kross Kulture</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>
    :root {
      --primary: #3a86ff;
      --primary-dark: #2563eb;
      --success: #10b981;
      --warning: #f59e0b;
      --danger: #ef4444;
      --light-bg: #f8fafc;
      --border: #e2e8f0;
      --text: #334155;
      --text-light: #64748b;
      --radius: 8px;
      --shadow: 0 4px 12px rgba(0,0,0,0.08);
    }
    
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }
    
    body {
      font-family: 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
      background: var(--light-bg);
      padding: 20px;
      color: var(--text);
      line-height: 1.5;
    }
    
    .container {
      max-width: 1000px;
      margin: 0 auto;
    }
    
    .checkout-header {
      text-align: center;
      margin-bottom: 30px;
    }
    
    .checkout-header h1 {
      font-size: 28px;
      color: #1e293b;
      margin-bottom: 8px;
    }
    
    .checkout-header p {
      color: var(--text-light);
    }
    
    .progress-bar {
      display: flex;
      justify-content: space-between;
      margin-bottom: 40px;
      position: relative;
      max-width: 600px;
      margin-left: auto;
      margin-right: auto;
    }
    
    .progress-bar::before {
      content: '';
      position: absolute;
      top: 15px;
      left: 0;
      right: 0;
      height: 4px;
      background: var(--border);
      z-index: 1;
    }
    
    .progress-bar::after {
      content: '';
      position: absolute;
      top: 15px;
      left: 0;
      width: 66%;
      height: 4px;
      background: var(--primary);
      z-index: 2;
      transition: width 0.3s ease;
    }
    
    .progress-step {
      position: relative;
      z-index: 3;
      text-align: center;
      width: 34px;
    }
    
    .progress-step .step-icon {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: white;
      border: 2px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 8px;
      font-size: 14px;
      font-weight: bold;
      color: var(--text-light);
    }
    
    .progress-step.active .step-icon {
      background: var(--primary);
      border-color: var(--primary);
      color: white;
    }
    
    .progress-step.completed .step-icon {
      background: var(--success);
      border-color: var(--success);
      color: white;
    }
    
    .step-label {
      font-size: 12px;
      color: var(--text-light);
      display: none;
    }
    
    .progress-step.active .step-label,
    .progress-step.completed .step-label {
      color: var(--text);
      font-weight: 500;
    }
    
    .checkout-wrapper {
      display: grid;
      grid-template-columns: 1fr 320px;
      gap: 30px;
    }
    
    @media (max-width: 768px) {
      .checkout-wrapper {
        grid-template-columns: 1fr;
      }
    }
    
    .checkout-main {
      background: #fff;
      padding: 30px;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
    }
    
    .checkout-sidebar {
      background: #fff;
      padding: 25px;
      border-radius: var(--radius);
      box-shadow: var(--shadow);
      align-self: start;
    }
    
    .section {
      margin-bottom: 35px;
      padding-bottom: 25px;
      border-bottom: 1px solid var(--border);
    }
    
    .section:last-child {
      border-bottom: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }
    
    h2 {
      font-size: 18px;
      margin-bottom: 20px;
      color: #1e293b;
      display: flex;
      align-items: center;
    }
    
    h2 i {
      margin-right: 10px;
      color: var(--primary);
    }
    
    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
    }
    
    @media (max-width: 576px) {
      .form-grid {
        grid-template-columns: 1fr;
      }
    }
    
    .form-group {
      margin-bottom: 18px;
    }
    
    .form-group.full-width {
      grid-column: 1 / -1;
    }
    
    .form-group label {
      display: block;
      font-size: 14px;
      margin-bottom: 6px;
      color: var(--text);
      font-weight: 500;
    }
    
    .form-group input,
    .form-group select {
      width: 100%;
      padding: 12px 15px;
      font-size: 15px;
      border: 1px solid var(--border);
      border-radius: var(--radius);
      transition: all 0.2s;
    }
    
    .form-group input:focus,
    .form-group select:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }
    
    .checkbox-group {
      display: flex;
      align-items: center;
      margin-top: 15px;
      font-size: 14px;
      color: var(--text);
    }
    
    .checkbox-group input {
      width: auto;
      margin-right: 10px;
    }
    
    .payment-options {
      display: grid;
      grid-template-columns: 1fr;
      gap: 12px;
    }
    
    .payment-option {
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 18px;
      background: #fff;
      cursor: pointer;
      transition: all 0.2s;
    }
    
    .payment-option:hover {
      border-color: var(--primary);
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
    }
    
    .payment-option.selected {
      border-color: var(--primary);
      background-color: rgba(59, 130, 246, 0.05);
    }
    
    .payment-option h4 {
      margin: 0 0 8px;
      font-size: 16px;
      display: flex;
      align-items: center;
    }
    
    .payment-option h4 i {
      margin-right: 10px;
      color: var(--primary);
    }
    
    .payment-option p {
      font-size: 14px;
      color: var(--text-light);
      margin: 0;
    }
    
    .billing-toggle {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    
    .billing-toggle label {
      display: flex;
      align-items: center;
      font-size: 15px;
    }
    
    .billing-toggle input {
      width: auto;
      margin-right: 10px;
    }
    
    .order-summary h3 {
      font-size: 18px;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 1px solid var(--border);
    }
    
    .order-items {
      margin-bottom: 20px;
    }
    
    .order-item {
      display: flex;
      margin-bottom: 15px;
    }
    
    .order-item img {
      width: 70px;
      height: 70px;
      object-fit: cover;
      border-radius: 6px;
      margin-right: 15px;
    }
    
    .order-item-details {
      flex: 1;
    }
    
    .order-item-name {
      font-weight: 500;
      margin-bottom: 5px;
    }
    
    .order-item-variant {
      font-size: 13px;
      color: var(--text-light);
      margin-bottom: 5px;
    }
    
    .order-item-price {
      font-weight: 500;
    }
    
    .summary-line {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      font-size: 15px;
    }
    
    .summary-total {
      display: flex;
      justify-content: space-between;
      margin-top: 15px;
      padding-top: 15px;
      border-top: 1px solid var(--border);
      font-size: 17px;
      font-weight: 600;
    }
    
    .checkout-btn {
      margin-top: 25px;
      width: 100%;
      padding: 16px;
      background: var(--success);
      color: #fff;
      font-size: 16px;
      font-weight: 600;
      border: none;
      border-radius: var(--radius);
      cursor: pointer;
      transition: background 0.2s;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .checkout-btn:hover {
      background: #0da271;
    }
    
    .secure-notice {
      display: flex;
      align-items: center;
      justify-content: center;
      margin-top: 15px;
      font-size: 13px;
      color: var(--text-light);
    }
    
    .secure-notice i {
      margin-right: 6px;
      color: var(--success);
    }
    
    @media (min-width: 769px) {
      .step-label {
        display: block;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="checkout-header">
      <h1>Complete Your Order</h1>
      <p>Review your items and enter your information</p>
    </div>
    
    <div class="progress-bar">
      <div class="progress-step completed">
        <div class="step-icon"><i class="fas fa-shopping-cart"></i></div>
        <div class="step-label">Cart</div>
      </div>
      <div class="progress-step completed">
        <div class="step-icon"><i class="fas fa-truck"></i></div>
        <div class="step-label">Shipping</div>
      </div>
      <div class="progress-step active">
        <div class="step-icon">3</div>
        <div class="step-label">Payment</div>
      </div>
    </div>
    
    <div class="checkout-wrapper">
      <div class="checkout-main">
        <!-- Contact Section -->
        <div class="section">
          <h2><i class="fas fa-envelope"></i> Contact Information</h2>
          <p>Already have an account? <a href="#" style="color: var(--primary); text-decoration: none;">Log in</a> for faster checkout</p>
          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" placeholder="you@example.com" />
          </div>
          <div class="checkbox-group">
            <input type="checkbox" id="newsletter" checked />
            <label for="newsletter">Email me with news and offers</label>
          </div>
        </div>

        <!-- Delivery Section -->
        <div class="section">
          <h2><i class="fas fa-map-marker-alt"></i> Delivery Address</h2>
          <div class="form-grid">
            <div class="form-group">
              <label for="country">Country/Region</label>
              <select id="country">
                <option selected>Pakistan</option>
                <option>UAE</option>
                <option>UK</option>
              </select>
            </div>
            <div class="form-group">
              <label for="fname">First Name</label>
              <input type="text" id="fname" />
            </div>
            <div class="form-group">
              <label for="lname">Last Name</label>
              <input type="text" id="lname" />
            </div>
            <div class="form-group full-width">
              <label for="address">Street Address</label>
              <input type="text" id="address" />
            </div>
            <div class="form-group full-width">
              <label for="apartment">Apartment, suite, etc. (optional)</label>
              <input type="text" id="apartment" />
            </div>
            <div class="form-group">
              <label for="city">City</label>
              <input type="text" id="city" />
            </div>
            <div class="form-group">
              <label for="postal">Postal Code (optional)</label>
              <input type="text" id="postal" />
            </div>
            <div class="form-group full-width">
              <label for="phone">Phone Number</label>
              <input type="tel" id="phone" />
            </div>
          </div>
          <div class="checkbox-group">
            <input type="checkbox" id="save-info" />
            <label for="save-info">Save this information for next time</label>
          </div>
          <div class="checkbox-group">
            <input type="checkbox" id="text-offers" />
            <label for="text-offers">Text me with news and offers</label>
          </div>
        </div>

        <!-- Shipping Method -->
        <div class="section">
          <h2><i class="fas fa-shipping-fast"></i> Shipping Method</h2>
          <div class="form-group">
            <label for="shipping">Choose a shipping method</label>
            <select id="shipping">
              <option selected>Standard — Free</option>
              <option>Express — PKR 500</option>
            </select>
          </div>
        </div>

        <!-- Payment Section -->
        <div class="section">
          <h2><i class="fas fa-credit-card"></i> Payment Method</h2>
          <p>All transactions are secure and encrypted.</p>
          
          <div class="payment-options">
            <div class="payment-option selected">
              <h4><i class="far fa-credit-card"></i> Debit / Credit Card</h4>
              <p>After clicking "Pay now", you will be redirected to complete your purchase securely.</p>
            </div>

            <div class="payment-option">
              <h4><i class="fas fa-money-bill-wave"></i> BaadMay | Buy Now. Pay Later</h4>
              <p>Split your payment into 3 easy installments. Visa/Master supported.</p>
            </div>

            <div class="payment-option">
              <h4><i class="fas fa-money-bill-alt"></i> Cash on Delivery (COD)</h4>
              <p>Pay when your order arrives at your doorstep.</p>
            </div>
          </div>
        </div>

        <!-- Billing Address -->
        <div class="section">
          <h2><i class="fas fa-file-invoice-dollar"></i> Billing Address</h2>
          <div class="billing-toggle">
            <label>
              <input type="radio" name="billing" checked /> 
              Same as shipping address
            </label>
            <label>
              <input type="radio" name="billing" /> 
              Use a different billing address
            </label>
          </div>
        </div>
      </div>
      
      <div class="checkout-sidebar">
  <div class="order-summary">
    <h3>Order Summary</h3>

    <div class="order-items" id="order-items"></div>

    <div class="summary-line" id="summary-subtotal"></div>
    <div class="summary-line" id="summary-shipping"></div>
    <div class="summary-line" id="summary-tax"></div>

    <div class="summary-total" id="summary-total"></div>
  </div>
</div>

        <button class="checkout-btn" onclick="completeCheckout()">
          Complete Order
        </button>
        
        <div class="secure-notice">
          <i class="fas fa-lock"></i>
          <span>Secure checkout</span>
        </div>
      </div>
    </div>
  </div>

  <script>
    function completeCheckout() {
      // Show a confirmation modal or process the payment
      alert("Order placed successfully! (This is a placeholder)");
      // In a real implementation, this would process the payment and redirect
    }
    
    // Add interactivity to payment options
    document.querySelectorAll('.payment-option').forEach(option => {
      option.addEventListener('click', function() {
        document.querySelectorAll('.payment-option').forEach(opt => {
          opt.classList.remove('selected');
        });
        this.classList.add('selected');
      });
    });
  document.addEventListener('DOMContentLoaded', () => {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const orderItemsContainer = document.getElementById('order-items');
    const subtotalEl = document.getElementById('summary-subtotal');
    const shippingEl = document.getElementById('summary-shipping');
    const taxEl = document.getElementById('summary-tax');
    const totalEl = document.getElementById('summary-total');

    let subtotal = 0;

    cart.forEach(item => {
      const itemTotal = item.price * item.quantity;
      subtotal += itemTotal;

      const itemHTML = `
        <div class="order-item">
          <img src="${item.image || 'https://via.placeholder.com/70x70/f1f5f9/64748b?text=Product'}" alt="${item.name}">
          <div class="order-item-details">
            <div class="order-item-name">${item.name}</div>
            <div class="order-item-variant">Size: ${item.size}${item.color ? `, Color: ${item.color}` : ''}</div>
            <div class="order-item-variant">Quantity: ${item.quantity}</div>
            <div class="order-item-price">PKR ${itemTotal.toLocaleString()}</div>
          </div>
        </div>
      `;
      orderItemsContainer.insertAdjacentHTML('beforeend', itemHTML);
    });

    const tax = Math.round(subtotal * 0.1); // 10% tax
    const shipping = 0;
    const total = subtotal + tax + shipping;

    subtotalEl.innerHTML = `<span>Subtotal</span><span>PKR ${subtotal.toLocaleString()}</span>`;
    shippingEl.innerHTML = `<span>Shipping</span><span>Free</span>`;
    taxEl.innerHTML = `<span>Tax</span><span>PKR ${tax.toLocaleString()}</span>`;
    totalEl.innerHTML = `<span>Total</span><span>PKR ${total.toLocaleString()}</span>`;
  });

  </script>

</body>
</html><?php /**PATH C:\xampp\htdocs\best\resources\views/checkout.blade.php ENDPATH**/ ?>