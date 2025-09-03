<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>3PC - Luxe Sequin Net Suit</title>
  <!-- Add Font Awesome for icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f8f8f8;
      color: #333;
    }
    
    .cart-icon {
      position: relative;
    }

    #cart-count {
      position: absolute;
      top: -8px;
      right: -10px;
      background: #c00;
      color: #fff;
      font-size: 12px;
      padding: 2px 6px;
      border-radius: 50%;
    }

    /* Top Banner */
    .top-banner {
      background-color: #000;
      color: #fff;
      text-align: center;
      padding: 8px;
      font-size: 14px;
    }

    /* Header */
    .main-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 30px;
      background-color: #fff;
      border-bottom: 1px solid #eee;
      flex-wrap: wrap;
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
      font-family: 'Georgia', serif;
    }

    .search-bar {
      position: relative;
      flex: 1;
      max-width: 400px;
      margin: 10px 20px;
    }

    .search-bar input {
      width: 100%;
      padding: 8px 35px 8px 10px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .search-bar i {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      color: #888;
    }

    .header-icons {
      display: flex;
      gap: 20px;
    }

    .header-icons a {
      font-size: 18px;
      color: #333;
      text-decoration: none;
    }

    /* Navigation Menu */
    .nav-menu {
      background-color: #f8f8f8;
      border-bottom: 1px solid #ddd;
    }

    .nav-menu ul {
      display: flex;
      justify-content: center;
      list-style: none;
      padding: 10px 0;
      flex-wrap: wrap;
    }

    .nav-menu li {
      margin: 0 15px;
    }

    .nav-menu a {
      text-decoration: none;
      color: #333;
      font-weight: 500;
      transition: color 0.3s ease;
    }

    .nav-menu a:hover {
      color: #c00;
    }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f8f8f8;
      margin: 0;
      padding: 30px;
    }

    .breadcrumb {
      font-size: 14px;
      margin-bottom: 20px;
      color: #555;
    }

    .product-container {
      display: flex;
      gap: 40px;
      max-width: 1200px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .product-gallery {
      flex: 1;
    }

    .image-row {
      display: flex;
      gap: 20px;
      margin-bottom: 20px;
    }

    .image-row.single {
      justify-content: center;
    }

    .product-image {
      position: relative;
      overflow: hidden;
      border-radius: 8px;
      flex: 1;
    }

    .product-image img {
      width: 100%;
      height: auto;
      display: block;
      transition: transform 0.4s ease;
      border-radius: 8px;
    }

    .product-image:hover img {
      transform: scale(1.1);
    }

    .discount-tag {
      position: absolute;
      top: 10px;
      right: 10px;
      background: #c00;
      color: #fff;
      padding: 6px 12px;
      font-weight: bold;
      font-size: 14px;
      border-radius: 4px;
    }

    .product-details {
      flex: 1;
    }

    .product-details h1 {
      font-size: 24px;
      margin-bottom: 10px;
      color: #333;
    }

    .price {
      font-size: 20px;
      color: #c00;
      font-weight: bold;
    }

    .old-price {
      text-decoration: line-through;
      color: #777;
      margin-right: 10px;
    }

    .installment {
      font-size: 14px;
      color: #555;
      margin-top: 5px;
    }

    .sku {
      font-size: 14px;
      margin-top: 10px;
      color: #666;
    }

    .size-selector,
    .quantity-selector {
      margin-top: 20px;
    }

    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }

    select,
    input[type="number"] {
      padding: 8px;
      font-size: 14px;
      width: 100px;
      margin-bottom: 10px;
    }

    .add-to-cart {
      margin-top: 20px;
      padding: 12px 20px;
      background: #c00;
      color: #fff;
      border: none;
      font-size: 16px;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .add-to-cart:hover {
      background: #a00;
    }

    .description {
      margin-top: 30px;
      font-size: 15px;
      line-height: 1.6;
      color: #444;
    }

    .description h3 {
      margin-bottom: 10px;
      font-size: 18px;
      color: #333;
    }

    .disclaimer {
      font-size: 13px;
      color: #888;
      margin-top: 10px;
    }

    /* Toast notification */
    .toast {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: #333;
      color: #fff;
      padding: 12px 20px;
      border-radius: 4px;
      opacity: 0;
      transition: opacity 0.3s;
      z-index: 1000;
    }

    .toast.show {
      opacity: 1;
    }
  </style>
</head>

<body>
  <!-- Toast notification -->
  <div class="toast" id="toast"></div>

  <!-- Header Section -->
  <div class="top-banner">FREE SHIPPING ON ALL ORDERS ABOVE ₨3000</div>

  <header class="main-header">
    <div class="logo">KROSS KULTURE</div>
    <div class="search-bar">
      <input type="text" placeholder="Search for products" />
      <i class="fas fa-search"></i>
    </div>
    <div class="header-icons">
      <a href="#"><i class="fas fa-user"></i></a>
      <a href="<?php echo e(route('cart')); ?>" class="cart-icon">
        <i class="fas fa-shopping-cart"></i>
        <span id="cart-count">0</span>
      </a>
    </div>
  </header>

  <nav class="nav-menu">
    <ul>
      <li><a href="<?php echo e(url('/sale')); ?>">SALE</a></li>
      <li><a href="#">NEW IN</a></li>
      <li><a href="#">VASL PRE-WINTER'23</a></li>
      <li><a href="#">KS STUDIO</a></li>
      <li><a href="#">LUXURY PRET</a></li>
      <li><a href="#">ROZANA RTW</a></li>
      <li><a href="#">KIDS</a></li>
      <li><a href="#">ACCESSORIES</a></li>
    </ul>
  </nav>
  
  <div class="breadcrumb">Home > SALE > 3PC - Luxe Sequin Net Suit</div>

  <div class="product-container">
    <div class="product-gallery">
      <div class="image-row">
        <div class="product-image">
          <div class="discount-tag">40% OFF</div>
          <img src="/pictures/40.webp" alt="Viscose Suit Front">
        </div>
        <div class="product-image">
          <img src="/pictures/41.webp" alt="Viscose Suit Side">
        </div>
      </div>
      <div class="image-row single">
        <div class="product-image" style="max-width: 500px;">
          <img src="/pictures/42.webp" alt="Viscose Suit Back">
        </div>
      </div>
    </div>

    <div class="product-details">
      <h1>3PC - Luxe Sequin Net Suit</h1>
      <p><span class="old-price">PKR 15,695</span> <span class="price">PKR 9,417</span></p>
      <p class="installment">or 3 x Rs. 3,609 via <strong>baadmay</strong></p>
      <p class="sku">SKU: 0001623-SML-MAR</p>

      <div class="size-selector">
        <label for="size">Size:</label>
        <select id="size">
          <option>S</option>
          <option>M</option>
          <option>L</option>
          <option>XL</option>
        </select>
      </div>

      <div class="quantity-selector">
        <label for="quantity">Quantity:</label>
        <input type="number" id="quantity" value="1" min="1">
      </div>

      <button class="add-to-cart"
        data-id="0001623"
        data-name="3PC - Luxe Sequin Net Suit"
        data-price="9417"
        data-image="/pictures/40.webp">
        ADD TO CART
      </button>

      <div class="description">
        <h3>Description</h3>
        <p><strong>Package Includes:</strong> 3 PC - Straight Shirt + Farshi Shalwar + Dupatta</p>
        <p><strong>Shirt:</strong> Viscose</p>
        <p><strong>Trouser:</strong> Viscose</p>
        <p><strong>Dupatta:</strong> Monark</p>
        <p><strong>Color:</strong> Red</p>
        <p><strong>Work Technique:</strong> Embroidered</p>
        <p>
          Make a statement in this striking 3-piece sequin ensemble in a stylish black hue. The front shirt is beautifully refined with an all-over heavy embroidery that adds an artistic and contemporary flair, while the deep embroidered Farshi Shalwar provides a transformed and modern silhouette. Its deep maroon embroidery on the dupatta adds a touch of luxury. This outfit effortlessly blends traditional craftsmanship with luxury — perfect for elevating your style on any special occasion.
        </p>
        <p><strong>Model Height:</strong> 5 feet, 6 inches</p>
        <p class="disclaimer">Disclaimer: Actual product color may vary slightly from the image.</p>
      </div>
    </div>
  </div>

  <script>
    // Function to update cart count
    function updateCartCount() {
      const cart = JSON.parse(localStorage.getItem('cart')) || [];
      const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
      document.getElementById('cart-count').textContent = totalItems;
    }

    // Function to show toast notification
    function showToast(message) {
      const toast = document.getElementById('toast');
      toast.textContent = message;
      toast.classList.add('show');
      
      setTimeout(() => {
        toast.classList.remove('show');
      }, 3000);
    }

    // Load cart count on page load
    document.addEventListener('DOMContentLoaded', updateCartCount);

    // Add to cart handler
    document.querySelector('.add-to-cart').addEventListener('click', function() {
      const productId = this.dataset.id;
      const productName = this.dataset.name;
      const productPrice = parseInt(this.dataset.price);
      const productImage = this.dataset.image;
      const selectedSize = document.getElementById('size').value;
      const quantity = parseInt(document.getElementById('quantity').value);
      
      // Validate quantity
      if (quantity < 1) {
        showToast('Please select a valid quantity');
        return;
      }
      
      // Create product object
      const product = {
        id: productId,
        name: productName,
        price: productPrice,
        image: productImage,
        size: selectedSize,
        quantity: quantity
      };
      
      // Get existing cart or create empty array
      let cart = JSON.parse(localStorage.getItem('cart')) || [];
      
      // Check if product with same ID and size already exists in cart
      const existingIndex = cart.findIndex(item => 
        item.id === product.id && item.size === product.size
      );
      
      if (existingIndex !== -1) {
        // Update quantity if product already exists
        cart[existingIndex].quantity += product.quantity;
        showToast('Product quantity updated in cart');
      } else {
        // Add new product to cart
        cart.push(product);
        showToast('Product added to cart');
      }
      
      // Save updated cart to localStorage
      localStorage.setItem('cart', JSON.stringify(cart));
      
      // Update cart count display
      updateCartCount();
    });
  </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\best\resources\views/sequin-detail.blade.php ENDPATH**/ ?>