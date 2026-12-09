
<footer class="site-footer" id="contact">
  <div class="container">
    <div class="row gy-4">

      <!-- Footer Brand -->
      <div class="col-md-4 footer-brand-col">
        <a class="brand footer-brand" href="#home">
          Dr. Sophia Chachula, ND
        </a>

        <address>
          219 Lakeshore Road East<br>
          Mississauga, ON, L5G 1G5
        </address>

        <p>
          <a href="tel:<?= htmlspecialchars($clinic['phone_link']) ?>">
            <?= htmlspecialchars($clinic['phone']) ?>
          </a>
          <br>
          <a href="<?= htmlspecialchars($clinic['email_url']) ?>">
            Email Dr. Chachula
          </a>
        </p>
      </div>

      <!-- Footer Link Groups -->
      <?php
      $footerGroups = [
        [
          'title' => 'CLINICAL FOCUS',
          'links' => [
            'Hormones',
            'Fertility',
            'Pregnancy & Newborn',
            'Digestion',
            'Skin'
          ]
        ],
        [
          'title' => 'SERVICES',
          'links' => [
            'Nutritional Counselling',
            'Acupuncture & Traditional Chinese Medicine',
            'Botanical Medicine',
            'Lifestyle Counselling',
            'Laboratory & Clinical Testing'
          ]
        ],
        [
          'title' => 'QUICK LINKS',
          'links' => [
            'Home',
            'About',
            'FAQs',
            'Blog',
            'Contact'
          ]
        ]
      ];

      foreach ($footerGroups as $group):
      ?>

        <div class="col-6 col-md-2">
          <h3><?= htmlspecialchars($group['title']) ?></h3>

          <ul class="footer-list">
            <?php foreach ($group['links'] as $link): ?>
              <li>
                <a href="#<?= strtolower(str_replace(' ', '-', $link)) ?>">
                  <?= htmlspecialchars($link) ?>
                </a>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

      <?php endforeach; ?>

    </div>

    <!-- Copyright -->
    <div class="footer-bottom">
      © Dr. Sophia Chachula, ND. <?= date('Y') ?> |
      All rights reserved |
      Designed &amp; Developed by HealthBuddha.ca
    </div>

  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Main JavaScript -->
<script src="assets/js/main.js"></script>

<!-- Services Carousel Auto-Slide + Clickable Indicators -->
<script>
document.addEventListener("DOMContentLoaded", function () {

    const element = document.getElementById("servicesCarousel");

    if (!element || typeof bootstrap === "undefined") {
        return;
    }

    // Initialize carousel
    const carousel = bootstrap.Carousel.getOrCreateInstance(element, {
        interval: 4500,
        pause: false,
        wrap: true,
        touch: true,
        ride: false
    });

    // Start automatic sliding
    carousel.cycle();

});
</script>

</body>
</html>
