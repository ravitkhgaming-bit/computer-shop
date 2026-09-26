<?php
require __DIR__ . '/includes/header.php';
$products = require __DIR__ . '/data/products.php';
$featured = array_slice($products, 0, 4);
?>

<section class="hero">
  <div class="container hero-inner">
    <div class="hero-text">
      <h1>ហាងកុំព្យូទ័រ <span><?= htmlspecialchars($config['site_name_km']) ?></span></h1>
      <p><?= htmlspecialchars($config['tagline_km']) ?>។ លក់កុំព្យូទ័រយួរដៃ លើតុ គ្រឿងផ្សំ និងគ្រឿងបន្លាស់ គ្រប់មុខ តម្លៃប្រកួតប្រជែង។</p>
      <div class="hero-badges">
        <a href="products.php" class="btn btn-primary">មើលទំនិញទាំងអស់</a>
        <a href="contact.php" class="btn btn-outline">ទំនាក់ទំនងយើង</a>
      </div>
    </div>
    <div class="hero-visual">🖥️</div>
  </div>
</section>

<section class="section">
  <div class="container">
    <h2 class="section-title">ប្រភេទទំនិញ</h2>
    <p class="section-sub">ជ្រើសរើសប្រភេទដែលអ្នកចង់បាន</p>
    <div class="cat-grid">
      <a href="products.php?cat=laptop" class="cat-card">
    
        <div class="icon">💻</div>
        
        <h3>កុំព្យូទ័រយួរដៃ</h3>
        <p>Laptop</p>
      </a>
      <a href="products.php?cat=desktop" class="cat-card">
        <div class="icon">🖥️</div>
        <h3>កុំព្យូទ័រលើតុ</h3>
        <p>Desktop</p>
      </a>
      <a href="products.php?cat=component" class="cat-card">
        <div class="icon">🔧</div>
        <h3>គ្រឿងផ្សំ</h3>
        <p>Components</p>
      </a>
      <a href="products.php?cat=accessory" class="cat-card">
        <div class="icon">🖱️</div>
        <h3>គ្រឿងបន្លាស់</h3>
        <p>Accessories</p>
      </a>
    </div>
  </div>
</section>

<section class="section" style="background:var(--white);">
  <div class="container">
    <h2 class="section-title">ទំនិញលក់ដាច់</h2>
    <p class="section-sub">Featured Products</p>
    <div class="product-grid">
      <?php foreach ($featured as $p): ?>
        <div class="product-card">
          <div class="product-thumb">💻</div>
          <div class="product-body">
            <span class="product-cat"><?= htmlspecialchars($p['category_km']) ?></span>
            <span class="product-name"><?= htmlspecialchars($p['name']) ?></span>
            <span class="product-specs"><?= htmlspecialchars($p['specs_km']) ?></span>
            <div class="product-footer">
              <span class="product-price">$<?= number_format($p['price']) ?></span>
              <span class="stock-badge <?= $p['stock'] ? 'stock-in' : 'stock-out' ?>">
                <?= $p['stock'] ? 'នៅមាន' : 'អស់ស្តុក' ?>
              </span>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div style="text-align:center; margin-top:30px;">
      <a href="products.php" class="btn btn-primary">មើលទំនិញទាំងអស់</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
