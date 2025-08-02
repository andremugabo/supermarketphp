<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>SuperMart - Home</title>
  <link rel="stylesheet" href="../../ASSETS/CSS/home.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <div class="nav">
      <div class="logo"><span class="logo-icon">SM</span> SuperMart</div>
      <input type="text" placeholder="Search products..." class="search-box" />
      <div class="nav-icons">
        <span>🛒</span>
        <span>👤</span>
      </div>
    </div>
  </header>

  <section class="hero">
    <div class="hero-banner">
      <h1>Fresh Produce Sale</h1>
      <p>Up to 30% off on all fruits & vegetables</p>
      <button>Shop Now</button>
    </div>
  </section>

  <section class="categories">
    <h2>Shop by Category</h2>
    <div class="category-list">
      <div class="cat">🍏 Fruits & Vegetables<br><small>155 items</small></div>
      <div class="cat">🥛 Dairy & Eggs<br><small>89 items</small></div>
      <div class="cat">🥩 Meat & Seafood<br><small>67 items</small></div>
      <div class="cat">🍞 Bakery<br><small>45 items</small></div>
      <div class="cat">🍿 Snacks<br><small>234 items</small></div>
      <div class="cat">🥤 Beverages<br><small>123 items</small></div>
      <div class="cat">🧽 Household<br><small>118 items</small></div>
      <div class="cat">🧴 Personal Care<br><small>92 items</small></div>
    </div>
  </section>

  <section class="featured">
    <div class="featured-header">
      <h2>Featured Products</h2>
      <button class="view-all">View All</button>
    </div>

    <div class="products">
      <div class="product">
        <div class="badge green">Organic</div>
        <div class="product-img"></div>
        <p>Fresh Organic Bananas</p>
        <div class="price">
          <span>$2.99</span>
          <small class="old-price">$3.49</small>
        </div>
        <div class="rating">⭐⭐⭐⭐☆ (128)</div>
        <div class="cart-actions">
          <input type="number" value="1" min="1"/>
          <button>Add to Cart</button>
        </div>
      </div>

      <div class="product">
        <div class="badge green">Fresh</div>
        <div class="product-img"></div>
        <p>Premium Whole Milk</p>
        <div class="price">$4.29</div>
        <div class="rating">⭐⭐⭐⭐☆ (89)</div>
        <div class="cart-actions">
          <input type="number" value="1" min="1"/>
          <button>Add to Cart</button>
        </div>
      </div>

      <div class="product">
        <div class="badge yellow">Bakery Fresh</div>
        <div class="product-img"></div>
        <p>Artisan Sourdough Bread</p>
        <div class="price">$5.99</div>
        <div class="rating">⭐⭐⭐⭐☆ (156)</div>
        <div class="cart-actions">
          <input type="number" value="1" min="1"/>
          <button>Add to Cart</button>
        </div>
      </div>

      <div class="product">
        <div class="badge green">Sale</div>
        <div class="product-img"></div>
        <p>Free Range Chicken Breast</p>
        <div class="price">
          <span>$12.99</span>
          <small class="old-price">$14.99</small>
        </div>
        <div class="rating">⭐⭐⭐☆☆ (73)</div>
        <div class="cart-actions">
          <input type="number" value="1" min="1"/>
          <button>Add to Cart</button>
        </div>
      </div>
    </div>
  </section>

  <footer>
    <div class="footer-sections">
      <div>
        <strong>SuperMart</strong>
        <p>Your trusted neighborhood supermarket with fresh products and great prices.</p>
      </div>
      <div>
        <strong>Quick Links</strong>
        <ul><li>About Us</li><li>Contact</li><li>Careers</li><li>Blog</li></ul>
      </div>
      <div>
        <strong>Customer Service</strong>
        <ul><li>Help Center</li><li>Returns</li><li>Shipping Info</li><li>Track Order</li></ul>
      </div>
      <div>
        <strong>Legal</strong>
        <ul><li>Privacy Policy</li><li>Terms of Service</li><li>Cookie Policy</li></ul>
      </div>
    </div>
    <p class="copyright">© 2024 SuperMart. All rights reserved.</p>
  </footer>
</body>
</html>
