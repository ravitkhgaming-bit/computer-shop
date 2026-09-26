<?php require __DIR__ . '/includes/header.php'; ?>

<section class="section">
  <div class="container about-grid">
    <div>
      <h2 class="section-title" style="text-align:left;">អំពីយើង</h2>
      <p style="color:var(--text-light); margin-bottom:18px;">
        <?= htmlspecialchars($config['site_name_km']) ?> គឺជាហាងលក់កុំព្យូទ័រ និងគ្រឿងបន្លាស់
        ដែលបានបង្កើតឡើងក្នុងគោលបំណងផ្តល់ជូនអតិថិជននូវផលិតផលបច្ចេកវិទ្យាដែលមានគុណភាព
        ក្នុងតម្លៃសមរម្យ ព្រមទាំងសេវាកម្មទុកចិត្តបាន។
      </p>
      <p style="color:var(--text-light);">
        We are a locally-run computer shop offering laptops, desktops, components, and accessories,
        with honest pricing and after-sales support.
      </p>
    </div>
    <div>
      <ul class="value-list">
        <li>ផលិតផលមានធានា (Warranty on all products)</li>
        <li>តម្លៃប្រកួតប្រជែងបំផុត (Competitive pricing)</li>
        <li>ជួសជុល និងផ្តល់ប្រឹក្សាឥតគិតថ្លៃ (Free consultation & repair advice)</li>
        <li>ដឹកជញ្ជូនដល់ផ្ទះក្នុងក្រុងភ្នំពេញ (Delivery within Phnom Penh)</li>
      </ul>
    </div>
  </div>
</section>

<section class="section" style="background:var(--white);">
  <div class="container">
    <h2 class="section-title">ក្រុមការងាររបស់យើង</h2>
    <p class="section-sub">Our Team</p>
    <div class="cat-grid">
      <div class="cat-card"><div class="icon">🧑‍💻</div><h3>អ្នកលក់ជំនាញ</h3><p>Sales Specialists</p></div>
      <div class="cat-card"><div class="icon">🛠️</div><h3>ជាងជួសជុល</h3><p>Repair Technicians</p></div>
      <div class="cat-card"><div class="icon">🚚</div><h3>ក្រុមដឹកជញ្ជូន</h3><p>Delivery Team</p></div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
