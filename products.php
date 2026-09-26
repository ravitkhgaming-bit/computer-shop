<?php
require __DIR__ . '/includes/header.php';
$products = require __DIR__ . '/data/products.php';

$categories = [
    'all'       => 'ទាំងអស់',
    'laptop'    => 'កុំព្យូទ័រយួរដៃ',
    'desktop'   => 'កុំព្យូទ័រលើតុ',
    'component' => 'គ្រឿងផ្សំ',
    'accessory' => 'គ្រឿងបន្លាស់',
];

$selected = isset($_GET['cat']) && array_key_exists($_GET['cat'], $categories) ? $_GET['cat'] : 'all';

$filtered = $selected === 'all'
    ? $products
    : array_filter($products, fn($p) => $p['category'] === $selected);
?>

<section class="section">
  <div class="container">
    <h2 class="section-title">ទំនិញរបស់យើង</h2>
    <p class="section-sub">Our Products</p>

    <div class="filter-bar">
      <?php foreach ($categories as $key => $label): ?>
        <a href="products.php?cat=<?= $key ?>" class="<?= $selected === $key ? 'active' : '' ?>">
          <?= htmlspecialchars($label) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <?php if (empty($filtered)): ?>
      <p style="text-align:center; color:var(--text-light);">មិនមានទំនិញនៅក្នុងប្រភេទនេះទេ។</p>
    <?php else: ?>
      <div class="product-grid">
        <?php foreach ($filtered as $p): ?>
          <div class="product-card">
            <div class="product-thumb">
              <?= $p['category'] === 'laptop' ? '💻' : ($p['category'] === 'desktop' ? '🖥️' : ($p['category'] === 'component' ? '🔧' : '🖱️')) ?>
            </div>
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
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
