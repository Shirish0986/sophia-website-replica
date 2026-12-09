<?php require_once __DIR__ . '/data.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Personalized naturopathic healthcare with Dr. Sophia Chachula, ND.">
  <title>Dr. Sophia Chachula, ND | Naturopathic Doctor</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="topbar">
  <div class="container d-flex align-items-center justify-content-between">
    <div class="topbar-links">
      <a href="<?= htmlspecialchars($clinic['booking_url']) ?>">Accepting New Patients</a>
      <a href="<?= htmlspecialchars($clinic['booking_url']) ?>">Returning Patients Or Follow Up – Click Here</a>
    </div>
    <div class="topbar-contact" aria-label="Contact and social links">
      <a href="<?= htmlspecialchars($clinic['email_url']) ?>" aria-label="Email">✉</a>
      <a href="tel:<?= htmlspecialchars($clinic['phone_link']) ?>" aria-label="Phone">☎</a>
      <a href="<?= htmlspecialchars($clinic['instagram']) ?>" aria-label="Instagram">◎</a>
      <a href="<?= htmlspecialchars($clinic['linkedin']) ?>" aria-label="LinkedIn">in</a>
    </div>
  </div>
</div>
<header class="site-header">
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <button class="navbar-toggler order-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"></span></button>
      <a class="navbar-brand brand" href="#home">Dr. Sophia Chachula, ND</a>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center">
          <?php foreach ($navigation as $item): ?>
            <?php if (in_array($item['label'], ['Home', 'FAQs', 'Blog', 'Contact'], true)) { continue; } ?>
            <li class="nav-item <?= !empty($item['children']) ? 'dropdown' : '' ?>">
              <?php if (!empty($item['children'])): ?>
                <a class="nav-link dropdown-toggle" href="<?= htmlspecialchars($item['url']) ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?= htmlspecialchars($item['label']) ?></a>
                <ul class="dropdown-menu">
                  <?php foreach ($item['children'] as $child): ?><li><a class="dropdown-item" href="<?= htmlspecialchars($child['url']) ?>"><?= htmlspecialchars($child['label']) ?></a></li><?php endforeach; ?>
                </ul>
              <?php else: ?>
                <a class="nav-link" href="<?= htmlspecialchars($item['url']) ?>"><?= htmlspecialchars($item['label']) ?></a>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
          <li class="nav-item ms-lg-2"><a class="btn btn-pink nav-cta" href="<?= htmlspecialchars($clinic['booking_url']) ?>">Book A Free Discovery Call</a></li>
        </ul>
      </div>
    </div>
  </nav>
</header>
