<?php require_once __DIR__ . '/data.php'; require __DIR__ . '/header.php'; ?>
<main>
  <!-- Hero -->
  <section class="hero-section" id="home">
    <div class="hero-photo" role="img" aria-label="Dr. Sophia Chachula in a bright, welcoming room"></div>
    <div class="hero-shade"></div>
    <div class="container hero-container">
      <div class="hero-copy">
        <p class="eyebrow">WOMEN'S HEALTH · NATUROPATHIC CARE</p>
        <h1>Helping women<br>Feel Their Best.</h1>
        <p>PERSONALIZED HEALTHCARE TO UNLEASH YOUR POTENTIAL.</p>
        <a class="btn btn-pink" href="<?= htmlspecialchars($clinic['booking_url']) ?>">Book A Free Discovery Call</a>
      </div>
    </div>
  </section>

  <!-- Meet Dr Sophia -->
  <section class="about-section section-pad" id="about">
    <div class="container"><div class="row align-items-center g-4">
      <div class="col-md-4"><img class="about-photo" src="assets/images/doctor-profile.jpg" alt="Dr. Sophia Chachula seated in a bright room"></div>
      <div class="col-md-8 about-copy">
        <h2>Meet Dr. Sophia Chachula, ND</h2>
        <p class="about-kicker">IT'S TIME TO UNLEASH YOUR POTENTIAL.</p>
        <p>Dr. Sophia Chachula, ND is passionate about helping women optimize their own health and wellness to become their best selves. Dr. Chachula’s, ND clinical practice focuses on women’s health and wellness, with a special interest in optimizing fertility, pregnancy and newborn care, as well as addressing hormonal dysfunctions, including: PCOS, acne, thyroid conditions, and digestive disorders.</p>
        <img class="affiliations" src="assets/images/affiliations.jpg" alt="Professional association and education affiliation logos">
        <a class="btn btn-pink btn-small" href="https://www.drsophiachachula.com/about/">Learn More</a>
      </div>
    </div></div>
  </section>

  <!-- Clinical Focus -->
  <section class="focus-section section-pad" id="clinical-focus">
    <div class="container">
      <div class="section-heading text-center"><p class="eyebrow">CLINICAL FOCUS</p><h2>Start Your Wellness Journey.</h2></div>
      <div class="row g-2 g-md-3 focus-row">
        <?php foreach ($clinicalFocus as $focus): ?>
          <div class="col-6 col-lg-3"><article class="focus-card">
            <a class="focus-image" href="<?= htmlspecialchars($focus['url']) ?>"><img src="<?= htmlspecialchars($focus['image']) ?>" alt="<?= htmlspecialchars($focus['title']) ?>"></a>
            <div class="focus-card-body"><h3><?= htmlspecialchars($focus['title']) ?></h3><p><?= htmlspecialchars($focus['description']) ?></p><a class="btn btn-pink btn-tiny" href="<?= htmlspecialchars($focus['url']) ?>">Click Here</a></div>
          </article></div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- CTA banner -->
  <section class="connect-banner">
    <div class="container"><div class="connect-copy"><p class="eyebrow">LET'S CONNECT TO EXPLORE HOW</p><h2>We Can Work Together.</h2><a class="btn btn-light-pink" href="<?= htmlspecialchars($clinic['booking_url']) ?>">Book A Free Discovery Session</a></div></div>
  </section>

  <!-- Services carousel -->
  <section class="services-section section-pad" id="services">
    <div class="container">
      <div class="section-heading text-center"><p class="eyebrow">SERVICES</p><h2>Healing Your Body. Inside. Out.</h2></div>
      <div id="servicesCarousel" class="carousel slide service-carousel" data-bs-ride="false">
        <div class="carousel-inner">
          <?php foreach ($services as $serviceIndex => $service): ?>
            <div class="carousel-item <?= $serviceIndex === 0 ? 'active' : '' ?>">
              <article class="service-card">
                <img src="<?= htmlspecialchars($service['image']) ?>" alt="<?= htmlspecialchars($service['title']) ?>">
                <h3><?= htmlspecialchars($service['title']) ?></h3>
                <p><?= htmlspecialchars($service['description']) ?></p>
                <a class="btn btn-pink btn-small" href="#contact">Learn More</a>
              </article>
            </div>
          <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#servicesCarousel" data-bs-slide="prev" aria-label="Previous service"><span aria-hidden="true">‹</span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#servicesCarousel" data-bs-slide="next" aria-label="Next service"><span aria-hidden="true">›</span></button>
        
<div class="carousel-indicators">
    <?php foreach ($services as $index => $service): ?>
        <button
            type="button"
            data-bs-target="#servicesCarousel"
            data-bs-slide-to="<?= $index ?>"
            class="<?= $index === 0 ? 'active' : '' ?>"
            <?= $index === 0 ? 'aria-current="true"' : '' ?>
            aria-label="Slide <?= $index + 1 ?>">
        </button>
    <?php endforeach; ?>
</div>

      </div>
    </div>
  </section>

  <!-- Naturopathic medicine -->
  <section class="naturopathic-section section-pad">
    <div class="container text-center"><p class="eyebrow">NATUROPATHIC CARE</p><h2>What Is Naturopathic Medicine?</h2>
      <p>Naturopathic medicine is a distinctive healthcare profession that combines natural and holistic treatments with modern scientific research. Naturopathic medicine supports the body by using natural therapies to promote healing and assist in disease treatment. Naturopathic doctors focus on treating the body as a whole and getting to the root cause of symptoms.</p>
      <p>A naturopathic doctor is a licensed healthcare professional that has completed accreditation by the Government of Ontario. Naturopathic doctors in Ontario are regulated by the College of Naturopaths of Ontario. The term “naturopathic doctor” as well as “ND” and “naturopath” are all regulated and protected titles in Ontario, meaning that only a person who has completed appropriate designation can qualify to use these terms.</p>
    </div>
  </section>

  <!-- Conditions -->
  <section class="conditions-section section-pad" id="conditions">
    <div class="container"><div class="section-heading text-center"><p class="eyebrow">PERSONALIZED CARE</p><h2>Some Of The Conditions Treated</h2></div>
      <div class="row justify-content-center g-0 conditions-layout">
        <div class="col-md-4"><div class="condition-tabs nav flex-column" role="tablist" aria-label="Conditions treated">
          <?php foreach ($conditions as $index => $condition): ?>
            <button class="condition-tab <?= $index === 0 ? 'active' : '' ?>" id="condition-tab-<?= $index ?>" data-bs-toggle="pill" data-bs-target="#condition-panel-<?= $index ?>" type="button" role="tab" aria-controls="condition-panel-<?= $index ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"><?= htmlspecialchars($condition['title']) ?></button>
          <?php endforeach; ?>
        </div></div>
        <div class="col-md-8"><div class="tab-content condition-content">
          <?php foreach ($conditions as $index => $condition): ?>
            <article class="tab-pane fade <?= $index === 0 ? 'show active' : '' ?>" id="condition-panel-<?= $index ?>" role="tabpanel" aria-labelledby="condition-tab-<?= $index ?>" tabindex="0">
              <img src="<?= htmlspecialchars($condition['image']) ?>" alt="" class="condition-icon">
              <h3><?= htmlspecialchars($condition['title']) ?></h3><p><?= htmlspecialchars($condition['description']) ?></p>
            </article>
          <?php endforeach; ?>
        </div></div>
      </div>
    </div>
  </section>

  <!-- FAQs -->
  <section class="faq-section section-pad" id="faqs">
    <div class="container"><div class="section-heading text-center"><p class="eyebrow">FAQ'S</p><h2>Frequently Ask Questions</h2></div>
      <div class="accordion custom-accordion" id="faqAccordion">
        <?php $faqIndex = 0; while ($faqIndex < count($faqs)): $faq = $faqs[$faqIndex]; ?>
          <div class="accordion-item"><h3 class="accordion-header" id="faq-heading-<?= $faqIndex ?>"><button class="accordion-button <?= $faqIndex === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq-collapse-<?= $faqIndex ?>" aria-expanded="<?= $faqIndex === 0 ? 'true' : 'false' ?>" aria-controls="faq-collapse-<?= $faqIndex ?>"><?= htmlspecialchars($faq['question']) ?></button></h3>
            <div id="faq-collapse-<?= $faqIndex ?>" class="accordion-collapse collapse <?= $faqIndex === 0 ? 'show' : '' ?>" aria-labelledby="faq-heading-<?= $faqIndex ?>" data-bs-parent="#faqAccordion"><div class="accordion-body"><?= htmlspecialchars($faq['answer']) ?></div></div>
          </div>
        <?php $faqIndex++; endwhile; ?>
      </div>
      <div class="text-center mt-4"><a class="btn btn-pink" href="https://www.drsophiachachula.com/faqs/">View More FAQ's</a></div>
    </div>
  </section>

  <!-- Recent blog -->
  <section class="blog-section section-pad" id="blog">
    <div class="container"><div class="section-heading d-flex justify-content-between align-items-end"><div><p class="eyebrow">BLOGS</p><h2>Recent Blog</h2></div><a class="btn btn-pink btn-small" href="https://www.drsophiachachula.com/blog/">See All Blogs</a></div>
      <div class="row g-3">
        <?php foreach ($blogs as $blog): ?><div class="col-md-4"><article class="blog-card"><a class="blog-image" href="<?= htmlspecialchars($blog['url']) ?>"><img src="<?= htmlspecialchars($blog['image']) ?>" alt=""></a><div class="blog-content"><h3><a href="<?= htmlspecialchars($blog['url']) ?>"><?= htmlspecialchars($blog['title']) ?></a></h3><p class="blog-date"><?= htmlspecialchars($blog['date']) ?></p><a class="btn btn-pink btn-tiny" href="<?= htmlspecialchars($blog['url']) ?>">Read More</a></div></article></div><?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Instagram -->
  <section class="instagram-section section-pad"><div class="container"><div class="instagram-heading"><h2>Follow Me On Instagram!</h2><a href="<?= htmlspecialchars($clinic['instagram']) ?>">– DR.SOPHIA.ND</a></div>
    <div class="instagram-grid"><?php for ($instagramIndex = 1; $instagramIndex <= 6; $instagramIndex++): ?><a href="<?= htmlspecialchars($clinic['instagram']) ?>"><img src="assets/images/instagram-<?= $instagramIndex ?>.jpg" alt="Dr. Sophia Chachula Instagram post"></a><?php endfor; ?></div>
  </div></section>
</main>
<?php require __DIR__ . '/footer.php'; ?>
