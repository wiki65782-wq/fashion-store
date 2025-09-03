<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kross Kulture Clone</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    /* Reset */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Arial', sans-serif;
      background-color: #fff;
      color: #333;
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
    }

    .logo {
      font-size: 24px;
      font-weight: bold;
      font-family: 'Georgia', serif;
    }

    .search-bar input {
      width: 300px;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    .header-icons a {
      margin-left: 20px;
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

    /* Responsive */
    @media (max-width: 768px) {
      .main-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .search-bar input {
        width: 100%;
        margin-top: 10px;
      }

      .nav-menu ul {
        flex-wrap: wrap;
        justify-content: flex-start;
        padding-left: 20px;
      }

      .nav-menu li {
        margin: 5px 10px;
      }
    }
    .sale-section {
  display: flex;
  align-items: center;
  padding: 40px 20px;
  background-color: #fff;
  flex-wrap: wrap;
}

.sale-label {
  font-size: 48px;
  font-weight: bold;
  color: #c00;
  margin-right: 40px;
  font-family: 'Georgia', serif;
}

.category-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 30px;
}

.category {
  display: flex;
  flex-direction: column;
  align-items: center;
  width: 120px;
  text-align: center;
}

.category img {
  width: 100px;
  height: 100px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #eee;
  transition: transform 0.3s ease;
}

.category img:hover {
  transform: scale(1.05);
}

.category span {
  margin-top: 10px;
  font-size: 14px;
  font-weight: 500;
  color: #333;
}
.product-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 30px;
  padding: 40px 20px;
  background-color: #fff;
}

.product-card {
  position: relative;
  border: 1px solid #eee;
  padding: 15px;
  text-align: center;
  background-color: #fafafa;
  transition: box-shadow 0.3s ease;
}

.product-card:hover {
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.product-card img {
  width: 100%;
  height: auto;
  object-fit: cover;
  margin-bottom: 15px;
}

.product-card h3 {
  font-size: 16px;
  font-weight: 600;
  margin-bottom: 8px;
  color: #333;
}

.product-card .price {
  font-size: 15px;
  color: #c00;
  font-weight: bold;
}

.discount-tag {
  position: absolute;
  top: 10px;
  left: 10px;
  background-color: #c00;
  color: #fff;
  font-size: 12px;
  font-weight: bold;
  padding: 5px 8px;
  border-radius: 4px;
  
}
.site-footer {
  background-color: #f8f8f8;
  padding: 3rem 2rem;
  font-family: 'Arial', sans-serif;
  color: #333;
}

.footer-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 2rem;
}

.footer-column h4 {
  font-size: 1.1rem;
  margin-bottom: 1rem;
  font-weight: 600;
}

.footer-column p,
.footer-column a {
  font-size: 0.9rem;
  color: #555;
  text-decoration: none;
}

.footer-column ul {
  list-style: none;
  padding: 0;
}

.footer-column ul li {
  margin-bottom: 0.5rem;
}

.social-icons a {
  margin-right: 10px;
  font-size: 1.2rem;
  color: #333;
}

.newsletter form {
  display: flex;
  align-items: center;
  margin-top: 1rem;
}

.newsletter input[type="email"] {
  flex: 1;
  padding: 8px;
  border: 1px solid #ccc;
  border-radius: 4px 0 0 4px;
}

.newsletter button {
  padding: 8px 12px;
  background-color: #333;
  color: #fff;
  border: none;
  border-radius: 0 4px 4px 0;
  cursor: pointer;
}



  </style>
</head>
<body>

  <!-- Top Banner -->
  <div class="top-banner">
    FREE SHIPPING ON ALL ORDERS ABOVE ₨3500
  </div>

  <!-- Header -->
  <header class="main-header">
    <div class="logo">KROSS KULTURE</div>
    <div class="search-bar">
      <input type="text" placeholder="Search for products">
    </div>
    <div class="header-icons">
      <a href="#"><i class="fa fa-user"></i></a>
      <a href="<?php echo e(route('cart')); ?>" class="cart-icon">
  <i class="fa fa-shopping-cart"></i>
  <span id="cart-count">0</span>
</a>

    </div>
  </header>

  <!-- Navigation Menu -->
  <nav class="nav-menu">
    <ul>
      <li><a href="<?php echo e(url('/sale')); ?>">SALE</a></li>
      <li><a href="#">NEW-IN</a></li>
      <li><a href="#">VASL PRE-WINTER'23</a></li>
      <li><a href="#">KS STUDIO</a></li>
      <li><a href="#">LUXURY PRET</a></li>
      <li><a href="#">ROZANAAR RTW</a></li>
      <li><a href="#">KIDS</a></li>
      <li><a href="#">ACCESSORIES</a></li>
    </ul>
  </nav>
  <section class="sale-section">
  <div class="sale-label">SALE</div>
  <div class="category-grid">
    <div class="category">
      <img src="<?php echo e(asset('pictures/14.avif')); ?>" alt="Afsana">
      <span>Afsana</span>
    </div>
    <div class="category">
      <img src="<?php echo e(asset('pictures/15.avif')); ?>" alt="Kaftan">
      <span>Kaftan</span>
    </div>
    <div class="category">
      <img src="<?php echo e(asset('pictures/16.avif')); ?>" alt="Riwayat Luxury Pret">
      <span>Riwayat Luxury Pret</span>
    </div>
    <div class="category">
      <img src="<?php echo e(asset('pictures/17.avif')); ?>" alt="Kahani">
      <span>Kahani</span>
    </div>
    <div class="category">
      <img src="<?php echo e(asset('pictures/18.avif')); ?>" alt="Royal Silk">
      <span>Royal Silk</span>
    </div>
    <div class="category">
      <img src="<?php echo e(asset('pictures/19.avif')); ?>" alt="Luxury Pret">
      <span>Luxury Pret</span>
    </div>
  </div>
</section>
<!-- resources/views/sale.blade.php -->
<!-- Product Grid Section -->
<section class="product-grid">
  <a href="<?php echo e(route('product.viscose')); ?>">
    <div class="product-card">
      <div class="discount-tag">40% OFF</div>
      <img src="<?php echo e(asset('pictures/20.webp')); ?>" alt="Viscose Suit">
      <h3>3PC - Embroidered Viscose Suit With Farshi Shalwar</h3>
      <p class="price"><strong>PKR 9,247</strong></p>
    </div>
  </a>

  <a href="<?php echo e(route('product.sequin')); ?>">
  <div class="product-card">
    <div class="discount-tag">40% OFF</div>
    <img src="<?php echo e(asset('pictures/21.webp')); ?>" alt="Sequin Net Suit">
    <h3>3PC - Luxe Sequin Net Suit</h3>
    <p class="price">PKR 9,897</p>
  </div>
</a>

  <div class="product-card">
    <div class="discount-tag">40% OFF</div>
    <img src="<?php echo e(asset('pictures/22.webp')); ?>" alt="Cambric Suit">
    <h3>3PC - Embroidered Cambric Suit</h3>
    <p class="price">PKR 8,757</p>
  </div>

  <div class="product-card">
    <div class="discount-tag">40% OFF</div>
    <img src="<?php echo e(asset('pictures/23.webp')); ?>" alt="Silk Lawn Suit">
    <h3>3PC - Embroidered Silk Lawn Suit</h3>
    <p class="price">PKR 8,997</p>
  </div>
</section>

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
<footer class="site-footer">
  <div class="footer-grid">
    <div class="footer-column">
      <h4>CONTACT US</h4>
      <p>Email: <a href="mailto:info@krosskulture.com">info@krosskulture.com</a></p>
      <p>Phone: <a href="tel:+923018675756">+92 301 8675756</a></p>
      <div class="social-icons">
        <a href="#"><i class="fab fa-facebook-f"></i></a>
        <a href="#"><i class="fab fa-instagram"></i></a>
        <a href="#"><i class="fab fa-youtube"></i></a>
      </div>
    </div>

    <div class="footer-column">
      <h4>CUSTOMER CARE</h4>
      <ul>
        <li><a href="#">Shipping and Exchange Policy</a></li>
        <li><a href="#">Privacy Policy</a></li>
        <li><a href="#">Store Locator</a></li>
      </ul>
    </div>

    <div class="footer-column">
      <h4>INFORMATION</h4>
      <ul>
        <li><a href="#">Contact Us</a></li>
        <li><a href="#">About Us</a></li>
      </ul>
    </div>

    <div class="footer-column newsletter">
      <h4>NEWSLETTER SIGNUP</h4>
      <p>Subscribe to stay updated on news and special events.</p>
      <form action="#" method="POST">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button type="submit"><i class="fas fa-paper-plane"></i></button>
      </form>
    </div>
  </div>
</footer>

</html><?php /**PATH C:\xampp\htdocs\best\resources\views/sale.blade.php ENDPATH**/ ?>