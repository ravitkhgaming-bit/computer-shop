<?php
require __DIR__ . '/includes/header.php';

$success = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $errors[] = 'សូមបញ្ចូលឈ្មោះ';
    if ($phone === '') $errors[] = 'សូមបញ្ចូលលេខទូរស័ព្ទ';
    if ($message === '') $errors[] = 'សូមបញ្ចូលសារ';

    if (empty($errors)) {
        // នៅទីនេះអាចភ្ជាប់ជាមួយប្រព័ន្ធផ្ញើអ៊ីមែល ឬរក្សាទុកទៅមូលដ្ឋានទិន្នន័យ
        // (Hook this up to an email or database system as needed)
        $success = true;
    }
}
?>

<section class="section">
  <div class="container">
    <h2 class="section-title">ទំនាក់ទំនងយើង</h2>
    <p class="section-sub">Contact Us</p>

    <div class="contact-grid">
      <div class="contact-info">
        <div class="item"><span class="ico">📍</span><div><strong>អាសយដ្ឋាន</strong><br><?= htmlspecialchars($config['address_km']) ?></div></div>
        <div class="item"><span class="ico">📞</span><div><strong>ទូរស័ព្ទ</strong><br><?= htmlspecialchars($config['phone']) ?></div></div>
        <div class="item"><span class="ico">✉️</span><div><strong>អ៊ីមែល</strong><br><?= htmlspecialchars($config['email']) ?></div></div>
        <div class="item"><span class="ico">🕒</span><div><strong>ម៉ោងបើកទ្វារ</strong><br><?= htmlspecialchars($config['hours_km']) ?></div></div>

        <div class="map-embed">
          <iframe src="https://www.google.com/maps?q=Phnom%20Penh&output=embed" width="100%" height="220" style="border:0;" loading="lazy"></iframe>
        </div>
      </div>

      <div class="contact-form">
        <?php if ($success): ?>
          <p class="form-success">✔ សូមអរគុណ! សារបស់អ្នកត្រូវបានផ្ញើដោយជោគជ័យ។ យើងនឹងទាក់ទងអ្នកឆាប់ៗនេះ។</p>
        <?php else: ?>
          <?php if (!empty($errors)): ?>
            <div style="background:#fde9e9; color:#d64545; padding:10px 14px; border-radius:8px; font-size:13px;">
              <?= implode('<br>', array_map('htmlspecialchars', $errors)) ?>
            </div>
          <?php endif; ?>
          <form method="POST" action="contact.php">
            <div>
              <label>ឈ្មោះ (Name)</label>
              <input type="text" name="name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>
            <div>
              <label>លេខទូរស័ព្ទ (Phone)</label>
              <input type="text" name="phone" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>
            <div>
              <label>សារ (Message)</label>
              <textarea name="message"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary">ផ្ញើសារ</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
